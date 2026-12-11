@extends('layouts.customer')

@section('title', 'Payment History')

@section('content')
        @php
            $badges = ['Paid' => 'green', 'Pending' => 'amber', 'Refunded' => 'blue'];
        @endphp

        <div class="page-head">
          <div>
            <h1>Payment History</h1>
            <p>Review your rental payments and outstanding balances.</p>
          </div>
          <button class="btn btn-outline" type="button" onclick="window.print()">↓ Download statement</button>
        </div>

        <section class="stats customer-stats" aria-label="Payment summary">
          <article class="card stat">
            <span class="label">Total paid</span>
            <span class="value">₱{{ number_format($totalPaid, 2) }}</span>
            <span class="note">All paid payments</span>
          </article>
          <article class="card stat">
            <span class="label">Pending balance</span>
            <span class="value">₱{{ number_format($pendingBalance, 2) }}</span>
            <span class="note warn">Not yet paid</span>
          </article>
          <article class="card stat">
            <span class="label">Refunds</span>
            <span class="value">₱{{ number_format($refunds, 2) }}</span>
            <span class="note">All refunds</span>
          </article>
        </section>

        <section class="card customer-table-card" aria-labelledby="transactions-title">
          <h2 id="transactions-title">Transactions</h2>
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Date</th>
                  <th>Reference</th>
                  <th>Vehicle</th>
                  <th>Method</th>
                  <th>Amount</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($payments as $payment)
                  <tr>
                    <td>{{ \Illuminate\Support\Carbon::parse($payment->paid_on)->format('M d, Y') }}</td>
                    <td>P-{{ str_pad($payment->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $payment->rental->vehicle->model }}</td>
                    <td>{{ $payment->method }}</td>
                    <td>₱{{ number_format($payment->amount, 2) }}</td>
                    <td>
                      <span class="badge {{ $badges[$payment->status] ?? 'green' }}">{{ $payment->status }}</span>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="6">No payments yet.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </section>

        <aside class="customer-help">
          <strong>Need help with a payment?</strong>
          <div>Contact DriveEase support and include your payment reference number for faster assistance.</div>
        </aside>
@endsection