<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $vehicles = Vehicle::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = $request->search;
                $query->where(function ($q) use ($term) {
                    $q->where('plate_number', 'like', "%{$term}%")
                      ->orWhere('model', 'like', "%{$term}%");
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('vehicles', compact('vehicles'));
    }

    public function create()
    {
        return view('vehicle-form');
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        $data['photo_path'] = $this->storePhoto($request);

        Vehicle::create($data);

        return redirect()->route('vehicles.index')->with('success', 'Vehicle added.');
    }

    public function edit(Vehicle $vehicle)
    {
        return view('vehicle-form', compact('vehicle'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $data = $this->validatedData($request, $vehicle);

        if ($photo = $this->storePhoto($request)) {
            $data['photo_path'] = $photo;
        }

        $vehicle->update($data);

        return redirect()->route('vehicles.index')->with('success', 'Vehicle updated.');
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();

        return redirect()->route('vehicles.index')->with('success', 'Vehicle deleted.');
    }

    private function validatedData(Request $request, ?Vehicle $vehicle = null): array
    {
        return $request->validate([
            'plate_number' => [
                'required', 'string', 'max:20',
                Rule::unique('vehicles', 'plate_number')->ignore($vehicle?->id),
            ],
            'model' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:Sedan,SUV,MPV,Van,Motorcycle'],
            'year' => ['required', 'integer', 'between:1990,2100'],
            'color' => ['nullable', 'string', 'max:30'],
            'seats' => ['nullable', 'integer', 'min:1', 'max:60'],
            'rate_per_day' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:Available,Rented,Maintenance'],
        ]);
    }

    private function storePhoto(Request $request): ?string
    {
        if (! $request->hasFile('photo')) {
            return null;
        }

        $request->validate([
            'photo' => ['image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        return $request->file('photo')->store('vehicles', 'public');
    }
}