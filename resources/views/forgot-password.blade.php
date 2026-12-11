@extends('layouts.auth')

@section('title', 'Reset password')

@section('content')
          <div>
            <h1>Reset password</h1>
            <p class="sub">Enter your email and we’ll send a reset link.</p>
          </div>

          @if (session('status'))
            <p style="color:#27ae60">{{ session('status') }}</p>
          @endif

          <form class="form" method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="field">
              <label for="email">Email address</label>
              <input id="email" name="email" type="email" placeholder="you@example.com" value="{{ old('email') }}" required>
              @error('email')
                <small style="color:#c0392b">{{ $message }}</small>
              @enderror
            </div>
            <button class="btn btn-primary btn-block" type="submit">Send Reset Link</button>
          </form>
          <p class="foot">
            Remembered your password?
            <a href="{{ route('login') }}">Back to sign in</a>
          </p>
@endsection