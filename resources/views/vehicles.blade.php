@extends('layouts.app')

@section('title', 'Vehicles')

@section('content')
        @php
            $badges = ['Available' => 'green', 'Rented' => 'blue', 'Maintenance' => 'amber'];
            $currentStatus = request('status');
        @endphp

        <div class="page-head">
          <div>
            <h1>Vehicles</h1>
            <p>Manage your fleet, rates and availability.</p>
          </div>
          <a class="btn btn-primary" href="{{ route('vehicles.create') }}">＋ Add Vehicle</a>
        </div>

        @if (session('success'))
          <div class="card" style="border-left:4px solid #27ae60;margin-bottom:16px">
            {{ session('success') }}
          </div>
        @endif

        <div class="section-heading">
          <h2>Fleet inventory</h2>
          <span class="note">{{ $vehicles->total() }} vehicles total</span>
        </div>

        <form class="toolbar" method="GET" action="{{ route('vehicles.index') }}">
          <input class="search" type="search" name="search" value="{{ request('search') }}"
                 placeholder="Search vehicle, plate number or model...">
          @if ($currentStatus)
            <input type="hidden" name="status" value="{{ $currentStatus }}">
          @endif
        </form>

        <div class="filter-bar" aria-label="Filter vehicles by status">
          <a class="chip {{ $currentStatus ? '' : 'active' }}"
             href="{{ route('vehicles.index', array_filter(['search' => request('search')])) }}">All</a>
          @foreach (['Available', 'Rented', 'Maintenance'] as $status)
            <a class="chip {{ $currentStatus === $status ? 'active' : '' }}"
               href="{{ route('vehicles.index', array_filter(['search' => request('search'), 'status' => $status])) }}">{{ $status }}</a>
          @endforeach
        </div>

        <div class="card flush">
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Vehicle ID</th>
                  <th>Make &amp; Model</th>
                  <th>Type</th>
                  <th>Plate No.</th>
                  <th>Rate / Day</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($vehicles as $vehicle)
                  <tr>
                    <td>V-{{ str_pad($vehicle->id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td>
                        @if ($vehicle->photo_path)
                            <img src="{{ asset('storage/' . $vehicle->photo_path) }}" alt="" style="width:56px;height:40px;object-fit:cover;border-radius:6px;vertical-align:middle;margin-right:8px">
                                @endif
                        {{ $vehicle->model }}
                    </td>
                    <td>{{ $vehicle->type }}</td>
                    <td>{{ $vehicle->plate_number }}</td>
                    <td>₱{{ number_format($vehicle->rate_per_day, 0) }}</td>
                    <td>
                      <span class="badge {{ $badges[$vehicle->status] ?? 'green' }}">{{ $vehicle->status }}</span>
                    </td>
                    <td>
                      <span class="actions">
                        <a href="{{ route('vehicles.edit', $vehicle) }}">Edit</a>
                        <form method="POST" action="{{ route('vehicles.destroy', $vehicle) }}"
                              style="display:inline"
                              onsubmit="return confirm('Delete {{ $vehicle->plate_number }}? This cannot be undone.')">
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
                    <td colspan="7">No vehicles found.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>

        <div style="margin-top:16px">
          {{ $vehicles->links() }}
        </div>
@endsection