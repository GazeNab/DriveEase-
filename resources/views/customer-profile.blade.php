@extends('layouts.customer')

@section('title', 'My Profile')

@section('content')
    @php
        $user = auth()->user();
        $customer = $customer ?? null;
        $initial = strtoupper(substr($user->name, 0, 1));
    @endphp

    <div class="page-head">
      <div>
        <h1>My Profile</h1>
        <p>Your account and driver's license details.</p>
      </div>
    </div>

    <div class="profile-wrap">
      <aside class="profile-card profile-id">
        <div class="profile-avatar">{{ $initial }}</div>
        <h2>{{ $user->name }}</h2>
        <p class="profile-muted">{{ $user->email }}</p>
        <span class="badge blue">Customer</span>
        <p class="profile-muted profile-code">
          @if ($customer)
            Customer ID C-{{ str_pad($customer->id, 4, '0', STR_PAD_LEFT) }}
          @else
            No customer record yet
          @endif
        </p>
      </aside>

      <div class="profile-main">
        <section class="profile-card">
          <h3>Account</h3>
          <dl class="profile-grid">
            <div><dt>Full name</dt><dd>{{ $user->name }}</dd></div>
            <div><dt>Email</dt><dd>{{ $user->email }}</dd></div>
            <div><dt>Phone</dt><dd>{{ $user->phone ?? '—' }}</dd></div>
          </dl>
        </section>

        <section class="profile-card">
          <h3>Driver's license</h3>
          <dl class="profile-grid">
            <div><dt>Address</dt><dd>{{ $customer->address ?? '—' }}</dd></div>
            <div><dt>License number</dt><dd>{{ $customer->license_number ?? '—' }}</dd></div>
            <div>
              <dt>License expiry</dt>
              <dd>{{ $customer?->license_expiry ? \Carbon\Carbon::parse($customer->license_expiry)->format('M d, Y') : '—' }}</dd>
            </div>
          </dl>
        </section>
      </div>
    </div>

    <style>
      .profile-wrap { display: grid; grid-template-columns: 280px 1fr; gap: 20px; align-items: start; margin-top: 18px; }
      .profile-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 24px; }
      .profile-card h3 { margin: 0 0 16px; font-size: 15px; font-weight: 700; color: #0f172a; }
      .profile-id { text-align: center; display: flex; flex-direction: column; align-items: center; gap: 8px; }
      .profile-id h2 { margin: 8px 0 0; font-size: 18px; color: #0f172a; }
      .profile-avatar { width: 72px; height: 72px; border-radius: 50%; background: #2563eb; color: #fff; font-size: 28px; font-weight: 700; display: flex; align-items: center; justify-content: center; }
      .profile-muted { margin: 0; font-size: 13px; color: #64748b; }
      .profile-code { margin-top: 10px; }
      .profile-main { display: grid; gap: 20px; }
      .profile-grid { margin: 0; display: grid; grid-template-columns: 1fr 1fr; gap: 0 24px; }
      .profile-grid > div { padding: 12px 0; border-bottom: 1px solid #f1f5f9; }
      .profile-grid dt { font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; color: #64748b; margin-bottom: 4px; }
      .profile-grid dd { margin: 0; font-size: 15px; font-weight: 600; color: #0f172a; word-break: break-word; }
      @media (max-width: 900px) {
        .profile-wrap { grid-template-columns: 1fr; }
        .profile-grid { grid-template-columns: 1fr; }
      }
    </style>
@endsection