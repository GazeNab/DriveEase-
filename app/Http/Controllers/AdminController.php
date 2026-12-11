<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Rental;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalVehicles = Vehicle::count();
        $vehiclesAddedThisMonth = Vehicle::where('created_at', '>=', now()->startOfMonth())->count();

        $activeRentals = Rental::where('status', 'Active')->count();
        $dueToday = Rental::where('status', 'Active')
            ->whereHas('reservation', fn ($q) => $q->whereDate('return_at', today()))
            ->count();

        $reservationsToday = Reservation::whereDate('pickup_at', today())->count();
        $awaitingConfirmation = Reservation::where('status', 'Pending')->count();

        $revenueThisMonth = Payment::where('status', 'Paid')
            ->whereBetween('paid_on', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('amount');

        $fleet = [
            'Available' => Vehicle::where('status', 'Available')->count(),
            'Rented' => Vehicle::where('status', 'Rented')->count(),
            'Maintenance' => Vehicle::where('status', 'Maintenance')->count(),
        ];
        $fleetTotal = array_sum($fleet);

        $recentRentals = Rental::with(['customer', 'vehicle', 'reservation'])
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($rental) {
                $due = $rental->reservation?->return_at
                    ? Carbon::parse($rental->reservation->return_at)
                    : null;

                if ($rental->status === 'Returned') {
                    [$label, $color] = ['Returned', 'blue'];
                } elseif ($due && $due->isPast()) {
                    [$label, $color] = ['Overdue', 'red'];
                } elseif ($due && $due->isToday()) {
                    [$label, $color] = ['Due Today', 'amber'];
                } else {
                    [$label, $color] = ['Active', 'green'];
                }

                return (object) [
                    'id' => $rental->id,
                    'customer' => $rental->customer->name,
                    'vehicle' => $rental->vehicle->model,
                    'due' => $due,
                    'label' => $label,
                    'color' => $color,
                ];
            });

        return view('dashboard', compact(
            'totalVehicles', 'vehiclesAddedThisMonth', 'activeRentals', 'dueToday',
            'reservationsToday', 'awaitingConfirmation', 'revenueThisMonth',
            'fleet', 'fleetTotal', 'recentRentals'
        ));
    }

    public function reports()
    {
        $monthly = collect(range(5, 0))->map(function ($monthsAgo) {
            $start = now()->subMonths($monthsAgo)->startOfMonth();

            return [
                'label' => $start->format('M'),
                'value' => (float) Payment::where('status', 'Paid')
                    ->whereBetween('paid_on', [$start, $start->copy()->endOfMonth()])
                    ->sum('amount'),
                'current' => $start->isSameMonth(now()),
            ];
        });
        $maxMonthly = max(1, $monthly->max('value'));

        $topVehicles = Vehicle::withCount('rentals')
            ->orderByDesc('rentals_count')
            ->take(5)
            ->get();

        $byType = collect(['Sedan', 'SUV', 'MPV', 'Van', 'Motorcycle'])->map(function ($type) {
            $rentals = Rental::whereHas('vehicle', fn ($q) => $q->where('type', $type));
            $rentalList = (clone $rentals)->get();

            $days = $rentalList->sum(function ($rental) {
                $end = $rental->returned_at ? Carbon::parse($rental->returned_at) : now();

                return max(1, (int) Carbon::parse($rental->picked_up_at)->diffInDays($end));
            });

            return (object) [
                'type' => $type,
                'vehicles' => Vehicle::where('type', $type)->count(),
                'rentals' => $rentalList->count(),
                'days' => $days,
                'revenue' => Payment::whereIn('rental_id', (clone $rentals)->select('id'))
                    ->where('status', 'Paid')
                    ->sum('amount'),
            ];
        });

        return view('reports', compact('monthly', 'maxMonthly', 'topVehicles', 'byType'));
    }

    public function users(Request $request)
    {
        $users = User::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = $request->search;
                $query->where(function ($q) use ($term) {
                    $q->where('name', 'like', "%{$term}%")
                      ->orWhere('email', 'like', "%{$term}%");
                });
            })
            ->when($request->filled('role'), fn ($query) => $query->where('role', $request->role))
            ->orderBy('name')
            ->get();

        return view('users', compact('users'));
    }
}