@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
        @php
            $fleetColors = ['Available' => 'green', 'Rented' => 'blue', 'Maintenance' => 'amber'];
        @endphp

        <div class="page-head">
          <div>
            <h1>Dashboard</h1>
            <p>Your rental business at a glance — {{ now()->format('l, F j, Y') }}</p>
          </div>
          <a class="btn btn-primary" href="{{ route('reservations.create') }}">＋ New Reservation</a>
        </div>

        <section class="stats">
          <div class="card stat">
            <span class="label">TOTAL VEHICLES</span>
            <span class="value">{{ $totalVehicles }}</span>
            <span class="note good">+{{ $vehiclesAddedThisMonth }} added this month</span>
          </div>
          <div class="card stat">
            <span class="label">ACTIVE RENTALS</span>
            <span class="value">{{ $activeRentals }}</span>
            <span class="note warn">{{ $dueToday }} due for return today</span>
          </div>
          <div class="card stat">
            <span class="label">RESERVATIONS TODAY</span>
            <span class="value">{{ $reservationsToday }}</span>
            <span class="note info">{{ $awaitingConfirmation }} awaiting confirmation</span>
          </div>
          <div class="card stat">
            <span class="label">REVENUE (THIS MONTH)</span>
            <span class="value">₱{{ number_format($revenueThisMonth, 2) }}</span>
            <span class="note good">Paid payments this month</span>
          </div>
        </section>

        <section class="split">
          <div class="card flush">
            <div class="card-head" style="padding:19px 19px 0">
              <h2>Recent Rentals</h2>
              <a href="{{ route('rentals.index') }}">View all →</a>
            </div>
            <div class="table-wrap">
              <table>
                <thead>
                  <tr>
                    <th>Rental</th>
                    <th>Customer</th>
                    <th>Vehicle</th>
                    <th>Due</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse ($recentRentals as $row)
                    <tr>
                      <td>R-{{ str_pad($row->id, 4, '0', STR_PAD_LEFT) }}</td>
                      <td>{{ $row->customer }}</td>
                      <td>{{ $row->vehicle }}</td>
                      <td>{{ $row->due ? $row->due->format('M d') : '—' }}</td>
                      <td><span class="badge {{ $row->color }}">{{ $row->label }}</span></td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="5">No rentals yet.</td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>

          <div class="card stack">
            <h2>Fleet Status</h2>
            @foreach ($fleet as $label => $count)
              @php $percent = $fleetTotal ? round($count / $fleetTotal * 100) : 0; @endphp
              <div class="stack">
                <div class="kv"><span>{{ $label }}</span><b>{{ $count }}</b></div>
                <div class="track">
                  <span class="fill {{ $fleetColors[$label] }}" @style(['width: '.$percent.'%'])></span>
                </div>
              </div>
            @endforeach
            <p class="note">Total fleet: {{ $fleetTotal }} vehicles</p>
          </div>
        </section>
@endsection