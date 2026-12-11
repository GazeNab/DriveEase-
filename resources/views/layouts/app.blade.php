<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'DriveEase') | DriveEase</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ui-polish.css') }}">
    <link rel="stylesheet" href="{{ asset('css/figma.css') }}">
  </head>
  <body>
    <div class="app">
      <aside class="sidebar">
        <div class="brand">
          <strong>DriveEase</strong>
          <span>VEHICLE RENTAL MANAGEMENT</span>
        </div>
        <nav class="nav">
          <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
          <a href="{{ route('vehicles.index') }}" class="{{ request()->routeIs('vehicles.*') ? 'active' : '' }}">Vehicles</a>
          <a href="{{ route('customers.index') }}" class="{{ request()->routeIs('customers.*') ? 'active' : '' }}">Customers</a>
          <a href="{{ route('reservations.index') }}" class="{{ request()->routeIs('reservations.*') ? 'active' : '' }}">Reservations</a>
          <a href="{{ route('rentals.index') }}" class="{{ request()->routeIs('rentals.*') ? 'active' : '' }}">Rentals</a>
          <a href="{{ route('payments.index') }}" class="{{ request()->routeIs('payments.*') ? 'active' : '' }}">Payments</a>
          <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">Reports</a>
          @if (auth()->user()->role === 'admin')
          <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">Users &amp; Roles</a>
          @endif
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
        @yield('content')
      </main>
    </div>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
  </body>
</html>