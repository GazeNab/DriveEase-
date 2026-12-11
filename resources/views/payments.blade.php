@extends('layouts.app')

@section('title', 'Payments')

@section('content')
        @php
            $currentStatus = request('status');
            $badges = ['Paid' => 'green', 'Pending' => 'amber', 'Refunded' => 'red'];
        @endphp

        <div class="page-head">
          <div>
            <h1>Payments</h1>
            <p>Monitor rental payments, deposits and refunds.</p>
          </div>
          <a class="btn btn-primary" href="{{ route('payments.create') }}">＋ Record Payment</a>
        </div>

        @if (session('success'))
          <div class="card" style="border-left:4px solid #27ae60;margin-bottom:16px">
            {{ session('success') }}
          </div>
        @endif

        <section class="stats three">
          <div class="card stat">
            <span class="label">COLLECTED</span>
            <span class="value">₱{{ number_format(\App\Models\Payment::where('status', 'Paid')->sum('amount'), 2) }}</span>
            <span class="note good">{{ \App\Models\Payment::where('status', 'Paid')->count() }} payments</span>
          </div>
          <div class="card stat">
            <span class="label">PENDING</span>
            <span class="value">₱{{ number_format(\App\Models\Payment::where('status', 'Pending')->sum('amount'), 2) }}</span>
            <span class="note warn">{{ \App\Models\Payment::where('status', 'Pending')->count() }} unpaid</span>
          </div>
          <div class="card stat">
            <span class="label">REFUNDED</span>
            <span class="value">₱{{ number_format(\App\Models\Payment::where('status', 'Refunded')->sum('amount'), 2) }}</span>
            <span class="note bad">{{ \App\Models\Payment::where('status', 'Refunded')->count() }} refunds</span>
          </div>
        </section>

        <form class="toolbar" method="GET" action="{{ route('payments.index') }}">
          <input class="search" type="search" name="search" value="{{ request('search') }}"
                 placeholder="Search customer...">
          @if ($currentStatus)
            <input type="hidden" name="status" value="{{ $currentStatus }}">
          @endif
        </form>

        <div class="filter-bar" aria-label="Filter payments by status">
          <a class="chip {{ $currentStatus ? '' : 'active' }}"
             href="{{ route('payments.index', array_filter(['search' => request('search')])) }}">All</a>
          @foreach (['Paid', 'Pending', 'Refunded'] as $status)
            <a class="chip {{ $currentStatus === $status ? 'active' : '' }}"
               href="{{ route('payments.index', array_filter(['search' => request('search'), 'status' => $status])) }}">{{ $status }}</a>
          @endforeach
        </div>

        <div class="card flush">
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Payment ID</th>
                  <th>Rental</th>
                  <th>Customer</th>
                  <th>Amount</th>
                  <th>Method</th>
                  <th>Date</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($payments as $payment)
                  <tr>
                    <td>P-{{ str_pad($payment->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>R-{{ str_pad($payment->rental_id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $payment->rental->customer->name }}</td>
                    <td>₱{{ number_format($payment->amount, 2) }}</td>
                    <td>{{ $payment->method }}</td>
                    <td>{{ \Illuminate\Support\Carbon::parse($payment->paid_on)->format('M d, Y') }}</td>
                    <td>
                      <span class="badge {{ $badges[$payment->status] ?? 'green' }}">{{ $payment->status }}</span>
                    </td>
                    <td>
                      <span class="actions">
                        <a href="{{ route('payments.edit', $payment) }}">Edit</a>
                        <form method="POST" action="{{ route('payments.destroy', $payment) }}"
                              style="display:inline"
                              onsubmit="return confirm('Delete this payment? This cannot be undone.')">
                          @csrf
                          @method('DELETE')
                          <button type="submit"
                                  style="background:none;border:0;padding:0;color:#dc2626;cursor:pointer;font:inherit">Delete</button>
                        </form>
                      </span>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="8">No payments found.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>

        <div style="margin-top:16px">
          {{ $payments->links() }}
        </div>
@endsection