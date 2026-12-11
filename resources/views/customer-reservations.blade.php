@extends('layouts.customer')

@section('title', 'My Reservations')

@section('content')
        <div class="page-head">
          <div>
            <h1>My Reservations</h1>
            <p>All of your bookings with DriveEase.</p>
          </div>
        </div>

        <div class="card flush">
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Booking</th>
                  <th>Vehicle</th>
                  <th>Pick-up</th>
                  <th>Return</th>
                  <th>Location</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($reservations as $reservation)
                  <tr>
                    <td>B-{{ str_pad($reservation->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $reservation->vehicle->model }}</td>
                    <td>{{ \Illuminate\Support\Carbon::parse($reservation->pickup_at)->format('M d, Y · g:i A') }}</td>
                    <td>{{ \Illuminate\Support\Carbon::parse($reservation->return_at)->format('M d, Y · g:i A') }}</td>
                    <td>{{ $reservation->pickup_location ?? '—' }}</td>
                    <td>
                      <span class="badge {{ $reservation->status === 'Confirmed' ? 'green' : ($reservation->status === 'Pending' ? 'amber' : 'blue') }}">{{ $reservation->status }}</span>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="6">No reservations yet.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
@endsection