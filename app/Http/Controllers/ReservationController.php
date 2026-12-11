<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Reservation;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $reservations = Reservation::query()
            ->with(['customer', 'vehicle'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = $request->search;
                $query->where(function ($q) use ($term) {
                    $q->whereHas('customer', fn ($c) => $c->where('name', 'like', "%{$term}%"))
                      ->orWhereHas('vehicle', fn ($v) => $v->where('plate_number', 'like', "%{$term}%"));
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('reservations', compact('reservations'));
    }

    public function create()
    {
        return view('reservation-form', $this->formData());
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        $this->ensureNoOverlap($data);

        Reservation::create($data);

        return redirect()->route('reservations.index')->with('success', 'Reservation created.');
    }

    public function edit(Reservation $reservation)
    {
        return view('reservation-form', array_merge($this->formData(), compact('reservation')));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $data = $this->validatedData($request);
        $this->ensureNoOverlap($data, $reservation->id);

        $reservation->update($data);

        return redirect()->route('reservations.index')->with('success', 'Reservation updated.');
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();

        return redirect()->route('reservations.index')->with('success', 'Reservation deleted.');
    }

    private function formData(): array
    {
        return [
            'customers' => Customer::orderBy('name')->get(),
            'vehicles' => Vehicle::orderBy('model')->get(),
        ];
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'pickup_at' => ['required', 'date'],
            'return_at' => ['required', 'date', 'after_or_equal:pickup_at'],
            'pickup_location' => ['nullable', 'string', 'max:255'],
            'driver_option' => ['nullable', 'in:Self-drive,With driver'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'in:Pending,Confirmed,Cancelled'],
        ]);
    }

    private function ensureNoOverlap(array $data, ?int $ignoreId = null): void
    {
        $overlap = Reservation::where('vehicle_id', $data['vehicle_id'])
            ->whereIn('status', ['Pending', 'Confirmed'])
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->where('pickup_at', '<', $data['return_at'])
            ->where('return_at', '>', $data['pickup_at'])
            ->exists();

        if ($overlap) {
            throw ValidationException::withMessages([
                'pickup_at' => 'This vehicle is already booked for those dates.',
            ]);
        }
    }
}