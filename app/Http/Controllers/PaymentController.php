<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Rental;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $payments = Payment::query()
            ->with(['rental.customer', 'rental.vehicle'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = $request->search;
                $query->whereHas('rental.customer', fn ($c) => $c->where('name', 'like', "%{$term}%"));
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('payments', compact('payments'));
    }

    public function create()
    {
        return view('payment-form', $this->formData());
    }

    public function store(Request $request)
    {
        Payment::create($this->validatedData($request));

        return redirect()->route('payments.index')->with('success', 'Payment recorded.');
    }

    public function edit(Payment $payment)
    {
        return view('payment-form', array_merge($this->formData(), compact('payment')));
    }

    public function update(Request $request, Payment $payment)
    {
        $payment->update($this->validatedData($request));

        return redirect()->route('payments.index')->with('success', 'Payment updated.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()->route('payments.index')->with('success', 'Payment deleted.');
    }

    private function formData(): array
    {
        return [
            'rentals' => Rental::with(['customer', 'vehicle'])->latest()->get(),
        ];
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'rental_id' => ['required', 'exists:rentals,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'method' => ['required', 'in:Cash,GCash,Maya,Card'],
            'paid_on' => ['required', 'date'],
            'status' => ['required', 'in:Paid,Pending,Refunded'],
        ]);
    }
}