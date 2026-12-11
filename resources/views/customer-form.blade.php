@extends('layouts.app')

@section('title', ($customer ?? null) ? 'Edit Customer' : 'Add Customer')

@section('content')
        @php
            $customer = $customer ?? null;
        @endphp

        <div class="page-head">
          <div>
            <h1>{{ $customer ? 'Edit Customer' : 'Add Customer' }}</h1>
            <p>Register a renter and record their driver’s license.</p>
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
              action="{{ $customer ? route('customers.update', $customer) : route('customers.store') }}"
              enctype="multipart/form-data">
          @csrf
          @if ($customer)
            @method('PUT')
          @endif

          <div class="card form form-card">
            <h2>Details</h2>
            <div class="form-row">
              <div class="field">
                <label for="name">Full Name *</label>
                <input id="name" name="name" type="text" placeholder="Juan Dela Cruz"
                       value="{{ old('name', $customer->name ?? '') }}" required>
              </div>
              <div class="field">
                <label for="email">Email *</label>
                <input id="email" name="email" type="email" placeholder="you@example.com"
                       value="{{ old('email', $customer->email ?? '') }}" required>
              </div>
            </div>
            <div class="form-row">
              <div class="field">
                <label for="phone">Phone *</label>
                <input id="phone" name="phone" type="tel" placeholder="09XX XXX XXXX"
                       value="{{ old('phone', $customer->phone ?? '') }}" required>
              </div>
              <div class="field">
                <label for="birthdate">Birthdate *</label>
                <input id="birthdate" name="birthdate" type="date"
                       value="{{ old('birthdate', $customer->birthdate ?? '') }}" required>
              </div>
            </div>
            <div class="form-row">
              <div class="field">
                <label for="address">Address *</label>
                <input id="address" name="address" type="text" placeholder="Complete address"
                       value="{{ old('address', $customer->address ?? '') }}" required>
              </div>
              <div class="field">
                <label for="license_number">License Number *</label>
                <input id="license_number" name="license_number" type="text" placeholder="Driver's license number"
                       value="{{ old('license_number', $customer->license_number ?? '') }}" required>
              </div>
            </div>
            <div class="form-row">
              <div class="field">
                <label for="license_expiry">License Expiry *</label>
                <input id="license_expiry" name="license_expiry" type="date"
                       value="{{ old('license_expiry', $customer->license_expiry ?? '') }}" required>
              </div>
            </div>
            <div class="form-actions">
              <a class="btn btn-outline" href="{{ route('customers.index') }}">Cancel</a>
              <button class="btn btn-primary" type="submit">{{ $customer ? 'Update Customer' : 'Save Customer' }}</button>
            </div>
          </div>

          <div class="card upload-card">
            <h2>Driver's License</h2>
            @if ($customer && $customer->license_image_path)
                <p><a href="{{ asset('storage/' . $customer->license_image_path) }}" target="_blank">View current license image</a></p>
                @endif
            <label class="upload-zone" for="license_image">
              <strong>Upload license image</strong>
              <small>JPG or PNG, up to 5 MB</small>
              <input id="license_image" name="license_image" type="file" accept="image/png,image/jpeg">
            </label>
            <p class="upload-help">Upload a clear image of both sides of the driver's license.</p>
          </div>
        </form>
@endsection