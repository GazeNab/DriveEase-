@extends('layouts.auth')

@section('title', 'Welcome back')

@section('content')
          <div>
            <h1>Welcome back</h1>
            <p class="sub">Sign in to your account to continue.</p>
            @if (session('status'))<p style="color:#27ae60">{{ session('status') }}</p>
            @endif
          </div>
          <form class="form" method="POST" action="{{ route('login') }}">
            @csrf
            <div class="field">
              <label for="email">Email address</label>
              <input id="email" name="email" type="email" placeholder="you@example.com" value="{{ old('email') }}" required>
              @error('email')
                <small style="color:#c0392b">{{ $message }}</small>
              @enderror
            </div>
            <div class="field">
              <label for="password">Password</label>
              <input id="password" name="password" type="password" placeholder="Enter password" required>
            </div>
            <div class="auth-tools">
              <label class="checkbox"><input type="checkbox" name="remember" value="1"> Remember me</label>
              <a href="{{ route('password.request') }}">Forgot password?</a>
            </div>
            <button class="btn btn-primary btn-block" type="submit">Sign In</button>
          </form>
          <p class="foot">
            Don’t have an account?
            <a href="{{ route('register') }}">Create account</a>
          </p>
@endsection