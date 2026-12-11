@extends('layouts.app')

@section('title', ($vehicle ?? null) ? 'Edit Vehicle' : 'Add Vehicle')

@section('content')
        @php
            $vehicle = $vehicle ?? null;
            $types = ['Sedan', 'SUV', 'MPV', 'Van', 'Motorcycle'];
            $statuses = ['Available', 'Rented', 'Maintenance'];
        @endphp

        <div class="page-head">
          <div>
            <h1>{{ $vehicle ? 'Edit Vehicle' : 'Add Vehicle' }}</h1>
            <p>{{ isset($vehicle) ? "Update this vehicle's details." : "Add a vehicle to your rental fleet." }}</p>
          </div>
        </div>

        @if ($errors->any())
          <div class="card" style="border-left:4px solid #c0392b;margin-bottom:16px">
            <strong>Please fix the following:</strong>
            <ul>
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form class="form-layout" method="POST"
              action="{{ $vehicle ? route('vehicles.update', $vehicle) : route('vehicles.store') }}"
              enctype="multipart/form-data">
          @csrf
          @if ($vehicle)
            @method('PUT')
          @endif

          <div class="card form form-card">
            <h2>Details</h2>
            <div class="form-row">
              <div class="field">
                <label for="plate_number">Plate Number *</label>
                <input id="plate_number" name="plate_number" type="text" placeholder="e.g. ABC 1234"
                       value="{{ old('plate_number', $vehicle->plate_number ?? '') }}" required>
              </div>
              <div class="field">
                <label for="model">Make &amp; Model *</label>
                <input id="model" name="model" type="text" placeholder="Toyota Vios 1.3 XLE"
                       value="{{ old('model', $vehicle->model ?? '') }}" required>
              </div>
            </div>
            <div class="form-row">
              <div class="field">
                <label for="type">Vehicle Type *</label>
                <select id="type" name="type" required>
                  <option value="">Select vehicle type</option>
                  @foreach ($types as $t)
                    <option value="{{ $t }}" @selected(old('type', $vehicle->type ?? '') === $t)>{{ $t }}</option>
                  @endforeach
                </select>
              </div>
              <div class="field">
                <label for="year">Year *</label>
                <input id="year" name="year" type="number" placeholder="2024"
                       value="{{ old('year', $vehicle->year ?? '') }}" required>
              </div>
            </div>
            <div class="form-row">
              <div class="field">
                <label for="color">Color</label>
                <input id="color" name="color" type="text" placeholder="Pearl White"
                       value="{{ old('color', $vehicle->color ?? '') }}">
              </div>
              <div class="field">
                <label for="seats">Seats</label>
                <input id="seats" name="seats" type="number" placeholder="5"
                       value="{{ old('seats', $vehicle->seats ?? '') }}">
              </div>
            </div>
            <div class="form-row">
              <div class="field">
                <label for="rate_per_day">Rate per Day (₱) *</label>
                <input id="rate_per_day" name="rate_per_day" type="number" step="0.01" placeholder="1800"
                       value="{{ old('rate_per_day', $vehicle->rate_per_day ?? '') }}" required>
              </div>
              <div class="field">
                <label for="status">Status</label>
                <select id="status" name="status">
                  @foreach ($statuses as $s)
                    <option value="{{ $s }}" @selected(old('status', $vehicle->status ?? 'Available') === $s)>{{ $s }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="form-actions">
              <a class="btn btn-outline" href="{{ route('vehicles.index') }}">Cancel</a>
              <button class="btn btn-primary" type="submit">{{ $vehicle ? 'Update Vehicle' : 'Save Vehicle' }}</button>
            </div>
          </div>

          <div class="card upload-card">
            <h2>Vehicle Photo</h2>
            @if ($vehicle && $vehicle->photo_path)
                <img src="{{ asset('storage/' . $vehicle->photo_path) }}" alt="Current photo" style="width:100%;border-radius:8px;margin-bottom:12px">
                @endif
            <label class="upload-zone" for="photo">
              <strong>Upload vehicle photo</strong>
              <small>JPG or PNG, up to 5 MB</small>
              <input id="photo" name="photo" type="file" accept="image/png,image/jpeg">
            </label>
            <p class="upload-help">Use a clear photo of the vehicle exterior.</p>
          </div>
        </form>
@endsection