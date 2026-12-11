@extends('layouts.app')

@section('title', ($reservation ?? null) ? 'Edit Reservation' : 'New Reservation')

@section('content')
        @php
            $reservation = $reservation ?? null;
            $pickupValue = old('pickup_at', $reservation ? \Illuminate\Support\Carbon::parse($reservation->pickup_at)->format('Y-m-d\TH:i') : '');
            $returnValue = old('return_at', $reservation ? \Illuminate\Support\Carbon::parse($reservation->return_at)->format('Y-m-d\TH:i') : '');
            $locations = ['DriveEase - Makati Branch', 'DriveEase - Quezon City Branch', 'Customer delivery'];
            $drivers = ['Self-drive', 'With driver'];
            $statuses = ['Pending', 'Confirmed', 'Cancelled'];
        @endphp

        <div class="page-head">
          <div>
            <h1>{{ $reservation ? 'Edit Reservation' : 'New Reservation' }}</h1>
            <p>Create a vehicle booking for a customer.</p>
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
              action="{{ $reservation ? route('reservations.update', $reservation) : route('reservations.store') }}">
          @csrf
          @if ($reservation)
            @method('PUT')
          @endif

          <div class="card form">
            <h2>Details</h2>
            <div class="form-row">
              <div class="field">
                <label for="customer_id">Customer *</label>
                <select id="customer_id" name="customer_id" required>
                  <option value="">Select customer</option>
                  @foreach ($customers as $c)
                    <option value="{{ $c->id }}" @selected(old('customer_id', $reservation->customer_id ?? '') == $c->id)>{{ $c->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="field">
                <label for="vehicle_id">Vehicle *</label>
                <select id="vehicle_id" name="vehicle_id" required>
                  <option value="">Select vehicle</option>
                  @foreach ($vehicles as $v)
                    <option value="{{ $v->id }}" @selected(old('vehicle_id', $reservation->vehicle_id ?? '') == $v->id)>{{ $v->model }} · {{ $v->plate_number }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="form-row">
              <div class="field">
                <label for="pickup_at">Pick-up Date &amp; Time *</label>
                <input id="pickup_at" name="pickup_at" type="datetime-local" value="{{ $pickupValue }}" required>
              </div>
              <div class="field">
                <label for="return_at">Return Date &amp; Time *</label>
                <input id="return_at" name="return_at" type="datetime-local" value="{{ $returnValue }}" required>
              </div>
            </div>
            <div class="form-row">
              <div class="field">
                <label for="pickup_location">Pick-up Location</label>
                <select id="pickup_location" name="pickup_location">
                  <option value="">Select location</option>
                  @foreach ($locations as $loc)
                    <option value="{{ $loc }}" @selected(old('pickup_location', $reservation->pickup_location ?? '') === $loc)>{{ $loc }}</option>
                  @endforeach
                </select>
              </div>
              <div class="field">
                <label for="driver_option">Driver Option</label>
                <select id="driver_option" name="driver_option">
                  <option value="">Not specified</option>
                  @foreach ($drivers as $d)
                    <option value="{{ $d }}" @selected(old('driver_option', $reservation->driver_option ?? '') === $d)>{{ $d }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="form-row">
              <div class="field">
                <label for="status">Status *</label>
                <select id="status" name="status" required>
                  @foreach ($statuses as $s)
                    <option value="{{ $s }}" @selected(old('status', $reservation->status ?? 'Pending') === $s)>{{ $s }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="field">
              <label for="notes">Notes</label>
              <textarea id="notes" name="notes" placeholder="Additional requests or notes">{{ old('notes', $reservation->notes ?? '') }}</textarea>
            </div>
            <div class="form-actions">
              <a class="btn btn-outline" href="{{ route('reservations.index') }}">Cancel</a>
              <button class="btn btn-primary" type="submit">{{ $reservation ? 'Update Reservation' : 'Create Reservation' }}</button>
            </div>
          </div>

          <div class="card stack">
            <h2>Helpful Note</h2>
            <p style="color:var(--muted);line-height:1.7">
              Check the pick-up and return times before saving. The return time must be the same as or later than the pick-up time.
            </p>
          </div>
        </form>
@endsection