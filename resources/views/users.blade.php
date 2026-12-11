@extends('layouts.app')

@section('title', 'Users & Roles')

@section('content')
        @php
            $roleLabels = ['admin' => 'Administrator', 'staff' => 'Staff', 'user' => 'User'];
            $roleColors = ['admin' => 'blue', 'staff' => 'green', 'user' => 'amber'];
            $currentRole = request('role');
        @endphp

        <div class="page-head">
          <div>
            <h1>Users &amp; Roles</h1>
            <p>Manage accounts and role-based access.</p>
          </div>
        </div>

        <form class="toolbar" method="GET" action="{{ route('users.index') }}">
          <input class="search" type="search" name="search" value="{{ request('search') }}"
                 placeholder="Search name or email...">
          @if ($currentRole)
            <input type="hidden" name="role" value="{{ $currentRole }}">
          @endif
        </form>

        <div class="filter-bar" aria-label="Filter users by role">
          <a class="chip {{ $currentRole ? '' : 'active' }}"
             href="{{ route('users.index', array_filter(['search' => request('search')])) }}">All Roles</a>
          @foreach ($roleLabels as $key => $label)
            <a class="chip {{ $currentRole === $key ? 'active' : '' }}"
               href="{{ route('users.index', array_filter(['search' => request('search'), 'role' => $key])) }}">{{ $label }}</a>
          @endforeach
        </div>

        <div class="banner">
          <b>Administrator:</b> full access including users.
          <b>Staff:</b> manage vehicles, customers, reservations, rentals and payments.
          <b>User:</b> view and book own reservations.
        </div>

        <div class="card flush">
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th>Role</th>
                  <th>Joined</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($users as $user)
                  <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone ?? '—' }}</td>
                    <td><span class="badge {{ $roleColors[$user->role] ?? 'green' }}">{{ $roleLabels[$user->role] ?? $user->role }}</span></td>
                    <td>{{ $user->created_at->format('M d, Y') }}</td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="5">No users found.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
@endsection