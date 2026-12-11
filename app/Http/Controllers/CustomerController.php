<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $customers = Customer::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = $request->search;
                $query->where(function ($q) use ($term) {
                    $q->where('name', 'like', "%{$term}%")
                      ->orWhere('email', 'like', "%{$term}%")
                      ->orWhere('license_number', 'like', "%{$term}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('customers', compact('customers'));
    }

    public function create()
    {
        return view('customer-form');
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        $data['license_image_path'] = $this->storeLicenseImage($request);

        Customer::create($data);

        return redirect()->route('customers.index')->with('success', 'Customer added.');
    }

    public function edit(Customer $customer)
    {
        return view('customer-form', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $this->validatedData($request, $customer);

        if ($path = $this->storeLicenseImage($request)) {
            $data['license_image_path'] = $path;
        }

        $customer->update($data);

        return redirect()->route('customers.index')->with('success', 'Customer updated.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Customer deleted.');
    }

    private function validatedData(Request $request, ?Customer $customer = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('customers', 'email')->ignore($customer?->id),
            ],
            'phone' => ['required', 'string', 'max:20'],
            'birthdate' => ['required', 'date', 'before:today'],
            'address' => ['required', 'string', 'max:255'],
            'license_number' => [
                'required', 'string', 'max:50',
                Rule::unique('customers', 'license_number')->ignore($customer?->id),
            ],
            'license_expiry' => ['required', 'date'],
        ]);
    }

    private function storeLicenseImage(Request $request): ?string
    {
        if (! $request->hasFile('license_image')) {
            return null;
        }

        $request->validate([
            'license_image' => ['image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        return $request->file('license_image')->store('licenses', 'public');
    }
}