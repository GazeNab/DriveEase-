@extends('layouts.app')

@section('title', 'Reports')

@section('content')
        <div class="page-head">
          <div>
            <h1>Reports</h1>
            <p>Revenue, fleet utilization and rental summaries</p>
          </div>
          <button class="btn btn-primary" onclick="window.print()">Export / Print PDF</button>
        </div>

        <section class="split">
          <div class="card stack">
            <h2>Monthly Revenue (₱ thousands)</h2>
            <div class="chart">
              @foreach ($monthly as $m)
                <div class="bar {{ $m['current'] ? 'current' : '' }}">
                  <b>{{ number_format($m['value'] / 1000, 0) }}</b>
                  <i @style(['height: '.max(4, round($m['value'] / $maxMonthly * 200)).'px'])></i>
                  <span>{{ $m['label'] }}</span>
                </div>
              @endforeach
            </div>
          </div>

          <div class="card stack">
            <h2>Top Rented Vehicles</h2>
            <ul class="rank">
              @forelse ($topVehicles as $vehicle)
                <li>
                  <span>{{ $loop->iteration }}. {{ $vehicle->model }}</span>
                  <span>{{ $vehicle->rentals_count }} rentals</span>
                </li>
              @empty
                <li><span>No rentals yet.</span></li>
              @endforelse
            </ul>
          </div>
        </section>

        <div class="card flush">
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Vehicle Type</th>
                  <th>Vehicles</th>
                  <th>Rentals</th>
                  <th>Days Rented</th>
                  <th>Revenue</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($byType as $row)
                  <tr>
                    <td>{{ $row->type }}</td>
                    <td>{{ $row->vehicles }}</td>
                    <td>{{ $row->rentals }}</td>
                    <td>{{ $row->days }}</td>
                    <td>₱{{ number_format($row->revenue, 2) }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
@endsection