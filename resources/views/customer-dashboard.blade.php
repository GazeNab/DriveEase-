@extends('layouts.customer')

@section('title', 'Customer Dashboard')

@section('content')
        @php
            $hour = now()->hour;
            $greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
            $firstName = explode(' ', auth()->user()->name)[0];
        @endphp

        <header class="customer-greeting">
          <h1>{{ $greeting }}, {{ $firstName }} 👋</h1>
          <span class="profile-name">{{ auth()->user()->name }}</span>
        </header>

        <section class="promo-card" aria-labelledby="next-trip-title">
          <div>
            <h2 id="next-trip-title">Your next trip starts here</h2>
            <p>Find a vehicle that fits your plans and book in just a few clicks.</p>
          </div>
          <a class="btn btn-primary" href="{{ route('customer.vehicles') }}">Browse vehicles →</a>
        </section>

        <section class="stats customer-stats" aria-label="Account overview">
          <article class="card stat">
            <span class="label">Upcoming reservations</span>
            <span class="value">{{ $upcoming->count() }}</span>
            <span class="note">Pending or confirmed</span>
          </article>
          <article class="card stat">
            <span class="label">Active rentals</span>
            <span class="value">{{ $activeRentals }}</span>
            <span class="note">Currently with you</span>
          </article>
          <article class="card stat">
            <span class="label">Total paid</span>
            <span class="value">₱{{ number_format($totalPaid, 2) }}</span>
            <span class="note">All paid payments</span>
          </article>
        </section>

        <section class="card customer-table-card" aria-labelledby="upcoming-title">
          <h2 id="upcoming-title">Upcoming reservations</h2>
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Booking</th>
                  <th>Vehicle</th>
                  <th>Pick-up</th>
                  <th>Return</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($upcoming as $reservation)
                  <tr>
                    <td>B-{{ str_pad($reservation->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $reservation->vehicle->model }}</td>
                    <td>{{ \Illuminate\Support\Carbon::parse($reservation->pickup_at)->format('M d, Y · g:i A') }}</td>
                    <td>{{ \Illuminate\Support\Carbon::parse($reservation->return_at)->format('M d, Y · g:i A') }}</td>
                    <td>
                      <span class="badge {{ $reservation->status === 'Confirmed' ? 'green' : 'amber' }}">{{ $reservation->status }}</span>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="5">No upcoming reservations.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </section>
@endsection