<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerPortalController extends Controller
{
    private function customer(): ?Customer
    {
        return Customer::where('email', Auth::user()->email)->first();
    }

    private function paymentsQuery(?Customer $customer)
    {
        if (! $customer) {
            return Payment::query()->whereRaw('1 = 0');
        }

        return Payment::query()->whereIn('rental_id', $customer->rentals()->select('id'));
    }

    public function dashboard()
    {
        $customer = $this->customer();

        $upcoming = $customer
            ? $customer->reservations()
                ->with('vehicle')
                ->whereIn('status', ['Pending', 'Confirmed'])
                ->where('return_at', '>=', now())
                ->orderBy('pickup_at')
                ->get()
            : collect();

        $activeRentals = $customer ? $customer->rentals()->where('status', 'Active')->count() : 0;

        $totalPaid = $this->paymentsQuery($customer)->where('status', 'Paid')->sum('amount');

        return view('customer-dashboard', compact('upcoming', 'activeRentals', 'totalPaid'));
    }

    public function browse(Request $request)
    {
        $vehicles = Vehicle::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = $request->search;
                $query->where(function ($q) use ($term) {
                    $q->where('model', 'like', "%{$term}%")
                      ->orWhere('plate_number', 'like', "%{$term}%");
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->orderBy('model')
            ->get();

        return view('customer-vehicles', compact('vehicles'));
    }

    public function bookForm(Vehicle $vehicle)
    {
        abort_if($vehicle->status === 'Maintenance', 403);

        return view('customer-booking', compact('vehicle'));
    }

    public function book(Request $request)
    {
        $customer = $this->customer();

        if (! $customer) {
            return back()->withInput()->withErrors([
                'vehicle_id' => 'Your account has no customer record yet. Please visit the DriveEase office.',
            ]);
        }

        $data = $request->validate([
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'pickup_at' => ['required', 'date', 'after_or_equal:now'],
            'return_at' => ['required', 'date', 'after:pickup_at'],
            'pickup_location' => ['nullable', 'in:DriveEase - Makati Branch,DriveEase - Quezon City Branch,Customer delivery'],
            'driver_option' => ['nullable', 'in:Self-drive,With driver'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $vehicle = Vehicle::findOrFail($data['vehicle_id']);

        if ($vehicle->status === 'Maintenance') {
            return back()->withInput()->withErrors(['vehicle_id' => 'This vehicle is under maintenance.']);
        }

        $overlap = Reservation::where('vehicle_id', $vehicle->id)
            ->whereIn('status', ['Pending', 'Confirmed'])
            ->where('pickup_at', '<', $data['return_at'])
            ->where('return_at', '>', $data['pickup_at'])
            ->exists();

        if ($overlap) {
            return back()->withInput()->withErrors([
                'pickup_at' => 'This vehicle is already booked for those dates. Please choose other dates.',
            ]);
        }

        Reservation::create([
            'customer_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'pickup_at' => $data['pickup_at'],
            'return_at' => $data['return_at'],
            'pickup_location' => $data['pickup_location'] ?? null,
            'driver_option' => $data['driver_option'] ?? null,
            'notes' => $data['notes'] ?? null,
            'status' => 'Pending',
        ]);

        return redirect()->route('customer.reservations')
            ->with('success', 'Reservation request sent. DriveEase will confirm it shortly.');
    }

    public function reservations()
    {
        $customer = $this->customer();

        $reservations = $customer
            ? $customer->reservations()->with('vehicle')->latest()->get()
            : collect();

        return view('customer-reservations', compact('reservations'));
    }

    public function rentals()
    {
        $customer = $this->customer();

        $rentals = $customer
            ? $customer->rentals()->with(['vehicle', 'reservation'])->latest()->get()
            : collect();

        return view('customer-rentals', compact('rentals'));
    }

    public function payments()
    {
        $customer = $this->customer();
        $query = $this->paymentsQuery($customer);

        $payments = (clone $query)->with('rental.vehicle')->latest()->get();
        $totalPaid = (clone $query)->where('status', 'Paid')->sum('amount');
        $pendingBalance = (clone $query)->where('status', 'Pending')->sum('amount');
        $refunds = (clone $query)->where('status', 'Refunded')->sum('amount');

        return view('customer-payments', compact('payments', 'totalPaid', 'pendingBalance', 'refunds'));
    }

    public function profile()
    {
        $customer = $this->customer();

        return view('customer-profile', compact('customer'));
    }
}