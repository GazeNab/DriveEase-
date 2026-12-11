<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Reservation;
use Illuminate\Http\Request;

class RentalController extends Controller
{
    public function index(Request $request)
    {
        $rentals = Rental::query()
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

        return view('rentals', compact('rentals'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'reservation_id' => ['required', 'exists:reservations,id'],
        ]);

        $reservation = Reservation::with('vehicle')->findOrFail($data['reservation_id']);

        if ($reservation->rental()->exists()) {
            return back()->withErrors(['reservation_id' => 'This reservation already has a rental.']);
        }

        Rental::create([
            'reservation_id' => $reservation->id,
            'customer_id' => $reservation->customer_id,
            'vehicle_id' => $reservation->vehicle_id,
            'picked_up_at' => now(),
            'status' => 'Active',
        ]);

        $reservation->vehicle->update(['status' => 'Rented']);

        return redirect()->route('rentals.index')->with('success', 'Rental started.');
    }

    public function returned(Rental $rental)
    {
        $rental->update([
            'returned_at' => now(),
            'status' => 'Returned',
        ]);

        $rental->vehicle->update(['status' => 'Available']);

        return redirect()->route('rentals.index')->with('success', 'Vehicle returned.');
    }
}