@extends('layouts.app')

@section('title', ($payment ?? null) ? 'Edit Payment' : 'Record Payment')

@section('content')
        @php
            $payment = $payment ?? null;
            $methods = ['Cash', 'GCash', 'Maya', 'Card'];
            $statuses = ['Paid', 'Pending', 'Refunded'];
        @endphp

        <div class="page-head">
          <div>
            <h1>{{ $payment ? 'Edit Payment' : 'Record Payment' }}</h1>
            <p>Record a payment, deposit or refund.</p>
          </div>
        </div>

        @if ($errors->any())
          <div class="card" style="border-left:4px solid #c0392b;margin-bottom:16px">
            <strong>Please fix the following:</strong>
            <ul>
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form class="split wide-left" method="POST"
              action="{{ $payment ? route('payments.update', $payment) : route('payments.store') }}">
          @csrf
          @if ($payment)
            @method('PUT')
          @endif

          <div class="card form">
            <h2>Details</h2>
            <div class="field">
              <label for="rental_id">Rental *</label>
              <select id="rental_id" name="rental_id" required>
                <option value="">Select rental</option>
                @foreach ($rentals as $r)
                  <option value="{{ $r->id }}" @selected(old('rental_id', $payment->rental_id ?? '') == $r->id)>
                    R-{{ str_pad($r->id, 4, '0', STR_PAD_LEFT) }} · {{ $r->customer->name }} · {{ $r->vehicle->model }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="form-row">
              <div class="field">
                <label for="amount">Amount (₱) *</label>
                <input id="amount" name="amount" type="number" step="0.01" min="0.01" placeholder="5400"
                       value="{{ old('amount', $payment->amount ?? '') }}" required>
              </div>
              <div class="field">
                <label for="method">Payment Method *</label>
                <select id="method" name="method" required>
                  <option value="">Select method</option>
                  @foreach ($methods as $m)
                    <option value="{{ $m }}" @selected(old('method', $payment->method ?? '') === $m)>{{ $m }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="form-row">
              <div class="field">
                <label for="paid_on">Payment Date *</label>
                <input id="paid_on" name="paid_on" type="date"
                       value="{{ old('paid_on', $payment->paid_on ?? '') }}" required>
              </div>
              <div class="field">
                <label for="status">Status *</label>
                <select id="status" name="status" required>
                  @foreach ($statuses as $s)
                    <option value="{{ $s }}" @selected(old('status', $payment->status ?? 'Paid') === $s)>{{ $s }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="form-actions">
              <a class="btn btn-outline" href="{{ route('payments.index') }}">Cancel</a>
              <button class="btn btn-primary" type="submit">{{ $payment ? 'Update Payment' : 'Save Payment' }}</button>
            </div>
          </div>

          <div class="card stack">
            <h2>Helpful Note</h2>
            <p style="color:var(--muted);line-height:1.7">
              Pick the rental first. The customer and vehicle are filled in from that rental.
            </p>
          </div>
        </form>
@endsection