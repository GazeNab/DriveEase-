@extends('layouts.auth')

@section('title', 'Choose a new password')

@section('content')
          <div>
            <h1>Choose a new password</h1>
            <p class="sub">Enter a new password for your account.</p>
          </div>

          <form class="form" method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="field">
              <label for="email">Email address</label>
              <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required>
              @error('email')
                <small style="color:#c0392b">{{ $message }}</small>
              @enderror
            </div>
            <div class="field">
              <label for="password">New password</label>
              <input id="password" name="password" type="password" placeholder="At least 8 characters" required>
              @error('password')
                <small style="color:#c0392b">{{ $message }}</small>
              @enderror
            </div>
            <div class="field">
              <label for="password_confirmation">Confirm new password</label>
              <input id="password_confirmation" name="password_confirmation" type="password" required>
            </div>
            <button class="btn btn-primary btn-block" type="submit">Reset Password</button>
          </form>
@endsection