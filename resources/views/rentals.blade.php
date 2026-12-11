@extends('layouts.app')

@section('title', 'Rentals')

@section('content')
        @php
            $currentStatus = request('status');
            $badges = ['Active' => 'green', 'Returned' => 'blue'];
        @endphp

        <div class="page-head">
          <div>
            <h1>Rental Transactions</h1>
            <p>Track check-outs, due dates and vehicle returns.</p>
          </div>
        </div>

        @if (session('success'))
          <div class="card" style="border-left:4px solid #27ae60;margin-bottom:16px">
            {{ session('success') }}
          </div>
        @endif

        <form class="toolbar" method="GET" action="{{ route('rentals.index') }}">
          <input class="search" type="search" name="search" value="{{ request('search') }}"
                 placeholder="Search customer or vehicle...">
          @if ($currentStatus)
            <input type="hidden" name="status" value="{{ $currentStatus }}">
          @endif
        </form>

        <div class="filter-bar" aria-label="Filter rentals by status">
          <a class="chip {{ $currentStatus ? '' : 'active' }}"
             href="{{ route('rentals.index', array_filter(['search' => request('search')])) }}">All Rentals</a>
          @foreach (['Active', 'Returned'] as $status)
            <a class="chip {{ $currentStatus === $status ? 'active' : '' }}"
               href="{{ route('rentals.index', array_filter(['search' => request('search'), 'status' => $status])) }}">{{ $status }}</a>
          @endforeach
        </div>

        <div class="card flush">
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Rental ID</th>
                  <th>Customer</th>
                  <th>Vehicle</th>
                  <th>Start</th>
                  <th>Due</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($rentals as $rental)
                  <tr>
                    <td>R-{{ str_pad($rental->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $rental->customer->name }}</td>
                    <td>{{ $rental->vehicle->model }}</td>
                    <td>{{ \Illuminate\Support\Carbon::parse($rental->picked_up_at)->format('M d, Y') }}</td>
                    <td>
                      {{ $rental->reservation ? \Illuminate\Support\Carbon::parse($rental->reservation->return_at)->format('M d, Y') : '—' }}
                    </td>
                    <td>
                      <span class="badge {{ $badges[$rental->status] ?? 'green' }}">{{ $rental->status }}</span>
                    </td>
                    <td>
                      @if ($rental->status === 'Active')
                        <form method="POST" action="{{ route('rentals.return', $rental) }}" style="display:inline">
                          @csrf
                          @method('PATCH')
                          <button type="submit"
                                  style="background:none;border:0;padding:0;color:#2563eb;cursor:pointer;font:inherit">Mark returned</button>
                        </form>
                      @else
                        <span class="muted">Returned {{ \Illuminate\Support\Carbon::parse($rental->returned_at)->format('M d, Y') }}</span>
                      @endif
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="7">No rentals found.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>

        <div style="margin-top:16px">
          {{ $rentals->links() }}
        </div>
@endsection