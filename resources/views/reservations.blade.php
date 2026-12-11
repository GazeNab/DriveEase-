@extends('layouts.app')

@section('title', 'Reservations')

@section('content')
        @php
            $badges = ['Pending' => 'amber', 'Confirmed' => 'green', 'Cancelled' => 'blue'];
            $currentStatus = request('status');
        @endphp

        <div class="page-head">
          <div>
            <h1>Reservations</h1>
            <p>Create bookings and track upcoming pick-ups.</p>
          </div>
          <a class="btn btn-primary" href="{{ route('reservations.create') }}">＋ New Reservation</a>
        </div>

        @if (session('success'))
          <div class="card" style="border-left:4px solid #27ae60;margin-bottom:16px">
            {{ session('success') }}
          </div>
        @endif

        <form class="toolbar" method="GET" action="{{ route('reservations.index') }}">
          <input class="search" type="search" name="search" value="{{ request('search') }}"
                 placeholder="Search booking or customer...">
          @if ($currentStatus)
            <input type="hidden" name="status" value="{{ $currentStatus }}">
          @endif
        </form>

        <div class="filter-bar" aria-label="Filter reservations by status">
          <a class="chip {{ $currentStatus ? '' : 'active' }}"
             href="{{ route('reservations.index', array_filter(['search' => request('search')])) }}">All</a>
          @foreach (['Pending', 'Confirmed', 'Cancelled'] as $status)
            <a class="chip {{ $currentStatus === $status ? 'active' : '' }}"
               href="{{ route('reservations.index', array_filter(['search' => request('search'), 'status' => $status])) }}">{{ $status }}</a>
          @endforeach
        </div>

        <div class="card flush">
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Booking ID</th>
                  <th>Customer</th>
                  <th>Vehicle</th>
                  <th>Pick-up</th>
                  <th>Return</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($reservations as $reservation)
                  <tr>
                    <td>B-{{ str_pad($reservation->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $reservation->customer->name }}</td>
                    <td>{{ $reservation->vehicle->model }}</td>
                    <td>{{ \Illuminate\Support\Carbon::parse($reservation->pickup_at)->format('M d, Y · g:i A') }}</td>
                    <td>{{ \Illuminate\Support\Carbon::parse($reservation->return_at)->format('M d, Y · g:i A') }}</td>
                    <td>
                      <span class="badge {{ $badges[$reservation->status] ?? 'green' }}">{{ $reservation->status }}</span>
                    </td>
                    <td>
                      <span class="actions">
                        <a href="{{ route('reservations.edit', $reservation) }}">Edit</a>
                        @if ($reservation->status === 'Confirmed' && ! $reservation->rental)
                          <form method="POST" action="{{ route('rentals.store') }}" style="display:inline">
                            @csrf
                            <input type="hidden" name="reservation_id" value="{{ $reservation->id }}">
                            <button type="submit" style="background:none;border:0;padding:0;color:#2563eb;cursor:pointer;font:inherit">Start Rental</button>
                          </form>
                        @endif
                        <form method="POST" action="{{ route('reservations.destroy', $reservation) }}"
                              style="display:inline"
                              onsubmit="return confirm('Delete this booking? This cannot be undone.')">
                          @csrf
                          @method('DELETE')
                          <button type="submit"
                                  style="background:none;border:0;padding:0;color:#dc2626;cursor:pointer;font:inherit">Delete</button>
                        </form>
                      </span>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="7">No reservations found.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>

        <div style="margin-top:16px">
          {{ $reservations->links() }}
        </div>
@endsection