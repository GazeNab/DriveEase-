@extends('layouts.auth')

@section('title', 'Create account')

@section('content')
          <div>
            <h1>Create account</h1>
            <p class="sub">Fill in your details to get started.</p>
          </div>

          <form class="form" method="POST" action="{{ route('register') }}">
            @csrf
            <div class="field">
              <label for="name">Full name</label>
              <input id="name" name="name" type="text" placeholder="Juan Dela Cruz" value="{{ old('name') }}" required>
              @error('name')
                <small style="color:#c0392b">{{ $message }}</small>
              @enderror
            </div>
            <div class="field">
              <label for="email">Email address</label>
              <input id="email" name="email" type="email" placeholder="you@example.com" value="{{ old('email') }}" required>
              @error('email')
                <small style="color:#c0392b">{{ $message }}</small>
              @enderror
            </div>
            <div class="field">
              <label for="phone">Phone number</label>
              <input id="phone" name="phone" type="tel" placeholder="09XX XXX XXXX" value="{{ old('phone') }}" required>
              @error('phone')
                <small style="color:#c0392b">{{ $message }}</small>
              @enderror
            </div>
            <div class="field">
              <label for="password">Password</label>
              <input id="password" name="password" type="password" placeholder="At least 8 characters" required>
              @error('password')
                <small style="color:#c0392b">{{ $message }}</small>
              @enderror
            </div>
            <div class="field">
              <label for="password_confirmation">Confirm password</label>
              <input id="password_confirmation" name="password_confirmation" type="password" required>
            </div>
            <button class="btn btn-primary btn-block" type="submit">Create Account</button>
          </form>
          <p class="foot">
            Already have an account?
            <a href="{{ route('login') }}">Sign in</a>
          </p>
@endsection