@extends('layouts.customer')

@section('title', 'My Rentals')

@section('content')
        <div class="page-head">
          <div>
            <h1>My Rentals</h1>
            <p>Vehicles you have picked up from DriveEase.</p>
          </div>
        </div>

        <div class="card flush">
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Rental</th>
                  <th>Vehicle</th>
                  <th>Picked up</th>
                  <th>Due</th>
                  <th>Returned</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($rentals as $rental)
                  <tr>
                    <td>R-{{ str_pad($rental->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $rental->vehicle->model }}</td>
                    <td>{{ \Illuminate\Support\Carbon::parse($rental->picked_up_at)->format('M d, Y') }}</td>
                    <td>{{ $rental->reservation ? \Illuminate\Support\Carbon::parse($rental->reservation->return_at)->format('M d, Y') : '—' }}</td>
                    <td>{{ $rental->returned_at ? \Illuminate\Support\Carbon::parse($rental->returned_at)->format('M d, Y') : '—' }}</td>
                    <td>
                      <span class="badge {{ $rental->status === 'Active' ? 'green' : 'blue' }}">{{ $rental->status }}</span>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="6">No rentals yet.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
@endsection