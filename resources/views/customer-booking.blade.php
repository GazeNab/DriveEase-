@extends('layouts.customer')

@section('title', 'Reserve ' . $vehicle->model)

@section('content')
    <div class="page-head">
      <div>
        <h1>Reserve {{ $vehicle->model }}</h1>
        <p>Choose your pick-up and return times, then send your request.</p>
      </div>
    </div>

    @if ($errors->any())
      <div class="booking-errors">
        <b>Please check the following:</b>
        <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="booking-wrap">
      <section class="booking-card booking-vehicle">
        <h2>Vehicle details</h2>

        <div class="booking-photo">
          @if ($vehicle->photo_path)
            <img src="{{ asset('storage/' . $vehicle->photo_path) }}" alt="{{ $vehicle->model }}">
          @else
            <span>No photo yet</span>
          @endif
        </div>

        <dl class="booking-specs">
          <div><dt>Model</dt><dd>{{ $vehicle->model }}</dd></div>
          <div><dt>Type</dt><dd>{{ $vehicle->type }}</dd></div>
          <div><dt>Plate number</dt><dd>{{ $vehicle->plate_number }}</dd></div>
          <div><dt>Seats</dt><dd>{{ $vehicle->seats ?? '—' }}</dd></div>
          <div><dt>Rate per day</dt><dd>₱{{ number_format($vehicle->rate_per_day, 2) }}</dd></div>
          <div><dt>Status</dt><dd>{{ $vehicle->status }}</dd></div>
        </dl>
      </section>

      <section class="booking-card">
        <h2>Reservation details</h2>

        <form method="POST" action="{{ route('customer.reserve.store') }}" class="booking-form">
          @csrf
          <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">

          <div class="booking-row">
            <label class="booking-field">
              <span>Pick-up date and time <em>*</em></span>
              <input type="datetime-local" name="pickup_at" value="{{ old('pickup_at') }}"
                     min="{{ now()->format('Y-m-d\TH:i') }}" required>
            </label>

            <label class="booking-field">
              <span>Return date and time <em>*</em></span>
              <input type="datetime-local" name="return_at" value="{{ old('return_at') }}"
                     min="{{ now()->format('Y-m-d\TH:i') }}" required>
            </label>
          </div>

          <div class="booking-row">
            <label class="booking-field">
              <span>Pick-up location</span>
              <select name="pickup_location">
                <option value="">Select location</option>
                <option value="DriveEase - Makati Branch" @selected(old('pickup_location') === 'DriveEase - Makati Branch')>DriveEase - Makati Branch</option>
                <option value="DriveEase - Quezon City Branch" @selected(old('pickup_location') === 'DriveEase - Quezon City Branch')>DriveEase - Quezon City Branch</option><option value="Customer delivery" @selected(old('pickup_location') === 'Customer delivery')>Customer delivery</option>
              </select>
            </label>

            <label class="booking-field">
              <span>Driver option</span>
              <select name="driver_option">
                <option value="">Not specified</option>
                <option value="Self-drive" @selected(old('driver_option') === 'Self-drive')>Self-drive</option>
                <option value="With driver" @selected(old('driver_option') === 'With driver')>With driver</option>
              </select>
            </label>
          </div>

          <label class="booking-field">
            <span>Notes</span>
            <textarea name="notes" rows="5" placeholder="Additional requests or notes">{{ old('notes') }}</textarea>
          </label>

          <div class="booking-actions">
            <a class="btn" href="{{ route('customer.vehicles') }}">Cancel</a>
            <button class="btn btn-primary" type="submit">Send Reservation Request</button>
          </div>
        </form>
      </section>
    </div>

    <style>
      .booking-errors { margin-top: 16px; padding: 14px 18px; border: 1px solid #fecaca; background: #fef2f2; border-radius: 10px; color: #991b1b; font-size: 14px; }
      .booking-errors ul { margin: 6px 0 0 18px; padding: 0; }
      .booking-wrap { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.2fr); gap: 24px; margin-top: 20px; align-items: start; }
      .booking-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 28px; }
      .booking-card h2 { margin: 0 0 20px; font-size: 18px; font-weight: 700; color: #0f172a; }
      .booking-photo { aspect-ratio: 16 / 10; border-radius: 12px; overflow: hidden; background: #e2e8f0; display: flex; align-items: center; justify-content: center; color: #64748b; font-size: 14px; margin-bottom: 22px; }
      .booking-photo img { width: 100%; height: 100%; object-fit: cover; display: block; }
      .booking-specs { margin: 0; display: grid; grid-template-columns: 1fr 1fr; gap: 0 24px; }
      .booking-specs > div { padding: 14px 0; border-bottom: 1px solid #f1f5f9; }
      .booking-specs dt { font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; color: #64748b; margin-bottom: 4px; }
      .booking-specs dd { margin: 0; font-size: 17px; font-weight: 600; color: #0f172a; }
      .booking-form { display: grid; gap: 20px; }
      .booking-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
      .booking-field { display: grid; gap: 8px; }
      .booking-field span { font-size: 14px; font-weight: 600; color: #334155; }
      .booking-field em { font-style: normal; color: #dc2626; }
      .booking-field input, .booking-field select, .booking-field textarea { width: 100%; box-sizing: border-box; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 15px; font-family: inherit; background: #fff; color: #0f172a; }
      .booking-field textarea { resize: vertical; }
      .booking-actions { display: flex; justify-content: flex-end; gap: 12px; margin-top: 8px; }
      .booking-actions .btn { padding: 12px 20px; font-size: 15px; }
      @media (max-width: 900px) {
        .booking-wrap, .booking-row, .booking-specs { grid-template-columns: 1fr; }
      }
    </style>
@endsection