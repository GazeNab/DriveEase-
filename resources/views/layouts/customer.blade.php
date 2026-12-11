<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Customer Portal') | DriveEase</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ui-polish.css') }}">
    <link rel="stylesheet" href="{{ asset('css/figma.css') }}">
  </head>
  <body>
    <div class="app customer-portal">
      <aside class="sidebar">
        <div class="brand">
          <strong>DriveEase</strong>
          <span>Customer Portal</span>
        </div>
        <nav class="nav" aria-label="Customer navigation">
          <a class="{{ request()->routeIs('customer.dashboard') ? 'active' : '' }}" href="{{ route('customer.dashboard') }}">Dashboard</a>
          <a class="{{ request()->routeIs('customer.vehicles', 'customer.reserve*') ? 'active' : '' }}" href="{{ route('customer.vehicles') }}">Browse Vehicles</a>
          <a class="{{ request()->routeIs('customer.reservations') ? 'active' : '' }}" href="{{ route('customer.reservations') }}">My Reservations</a>
          <a class="{{ request()->routeIs('customer.rentals') ? 'active' : '' }}" href="{{ route('customer.rentals') }}">My Rentals</a>
          <a class="{{ request()->routeIs('customer.payments') ? 'active' : '' }}" href="{{ route('customer.payments') }}">Payments</a>
          <a class="{{ request()->routeIs('customer.profile') ? 'active' : '' }}" href="{{ route('customer.profile') }}">My Profile</a>
        </nav>
        <div class="user-box">
          <strong>{{ auth()->user()->name }}</strong>
          <small>{{ auth()->user()->email }}</small>
          <span class="role">Role: {{ ucfirst(auth()->user()->role) }}</span>
          <form method="POST" action="{{ route('logout') }}" style="margin-top:8px">
            @csrf
            <button type="submit" style="background:none;border:0;padding:0;color:inherit;cursor:pointer;text-decoration:underline">Sign out</button>
          </form>
        </div>
      </aside>

      <main class="main">
        @if (session('success'))
          <div class="card" style="border-left:4px solid #27ae60;margin-bottom:16px">{{ session('success') }}</div>
        @endif
        @if (session('error'))
          <div class="card" style="border-left:4px solid #c0392b;margin-bottom:16px">{{ session('error') }}</div>
        @endif

        @yield('content')
      </main>
    </div>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
  </body>
</html>