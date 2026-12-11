@extends('layouts.customer')

@section('title', 'Browse Vehicles')

@section('content')
    @php
        $statusColors = ['Available' => 'green', 'Rented' => 'blue', 'Maintenance' => 'amber'];
        $current = request('status');
    @endphp

    <div class="page-head">
      <div>
        <h1>Browse Vehicles</h1>
        <p>Find a vehicle for your next trip.</p>
      </div>
    </div>

    <form class="toolbar" method="GET" action="{{ route('customer.vehicles') }}">
      <input class="search" type="search" name="search" value="{{ request('search') }}"
             placeholder="Search model or plate number...">
      @if ($current)
        <input type="hidden" name="status" value="{{ $current }}">
      @endif
    </form>

    <div class="filter-bar">
      <a class="chip {{ $current ? '' : 'active' }}"
         href="{{ route('customer.vehicles', array_filter(['search' => request('search')])) }}">All</a>
      @foreach (['Available', 'Rented', 'Maintenance'] as $status)
        <a class="chip {{ $current === $status ? 'active' : '' }}"
           href="{{ route('customer.vehicles', array_filter(['search' => request('search'), 'status' => $status])) }}">{{ $status }}</a>
      @endforeach
    </div>

    <div class="vehicle-grid">
      @forelse ($vehicles as $vehicle)
        <article class="vehicle-card">
          <div class="vehicle-photo">
            @if ($vehicle->photo_path)
              <img src="{{ asset('storage/' . $vehicle->photo_path) }}" alt="{{ $vehicle->model }}">
            @else
              <span>No photo yet</span>
            @endif
          </div>

          <div class="vehicle-body">
            <div class="vehicle-top">
              <h2>{{ $vehicle->model }}</h2>
              <span class="badge {{ $statusColors[$vehicle->status] ?? 'green' }}">{{ $vehicle->status }}</span>
            </div>
            <p class="vehicle-meta">{{ $vehicle->type }} · {{ $vehicle->plate_number }}</p>

            <div class="vehicle-foot">
              <b>₱{{ number_format($vehicle->rate_per_day, 0) }}<small> / day</small></b>
              @if ($vehicle->status === 'Maintenance')
                <span class="vehicle-meta">Unavailable</span>
              @else
                <a class="btn btn-primary" href="{{ route('customer.reserve', $vehicle) }}">Reserve</a>
              @endif
            </div>
          </div>
        </article>
      @empty
        <p class="vehicle-empty">No vehicles match your search.</p>
      @endforelse
    </div>

    <style>
      .vehicle-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 18px; margin-top: 18px; }
      .vehicle-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 14px; overflow: hidden; display: flex; flex-direction: column; }
      .vehicle-photo { aspect-ratio: 16 / 10; background: #e2e8f0; display: flex; align-items: center; justify-content: center; color: #64748b; font-size: 13px; }
      .vehicle-photo img { width: 100%; height: 100%; object-fit: cover; display: block; }
      .vehicle-body { padding: 16px 18px 18px; display: flex; flex-direction: column; gap: 8px; flex: 1; }
      .vehicle-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; }
      .vehicle-top h2 { margin: 0; font-size: 16px; font-weight: 700; color: #0f172a; }
      .vehicle-meta { margin: 0; font-size: 13px; color: #64748b; }
      .vehicle-foot { margin-top: auto; padding-top: 12px; display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f1f5f9; }
      .vehicle-foot b { font-size: 18px; color: #0f172a; }
      .vehicle-foot small { font-size: 12px; font-weight: 500; color: #64748b; }
      .vehicle-empty { grid-column: 1 / -1; color: #64748b; }
    </style>
@endsection