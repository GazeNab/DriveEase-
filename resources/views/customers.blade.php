@extends('layouts.app')

@section('title', 'Customers')

@section('content')
        <div class="page-head">
          <div>
            <h1>Customers</h1>
            <p>Manage renter profiles and driver’s license records.</p>
          </div>
          <a class="btn btn-primary" href="{{ route('customers.create') }}">＋ Add Customer</a>
        </div>

        @if (session('success'))
          <div class="card" style="border-left:4px solid #27ae60;margin-bottom:16px">
            {{ session('success') }}
          </div>
        @endif

        <form class="toolbar" method="GET" action="{{ route('customers.index') }}">
          <input class="search" type="search" name="search" value="{{ request('search') }}"
                 placeholder="Search name, email or license...">
        </form>

        <div class="card flush">
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Customer ID</th>
                  <th>Name</th>
                  <th>Phone</th>
                  <th>License No.</th>
                  <th>Rentals</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($customers as $customer)
                  <tr>
                    <td>C-{{ str_pad($customer->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $customer->name }}</td>
                    <td>{{ $customer->phone }}</td>
                    <td>{{ $customer->license_number }}</td>
                    <td>{{ $customer->rentals()->count() }}</td>
                    <td>
                      <span class="actions">
                        <a href="{{ route('customers.edit', $customer) }}">Edit</a>
                        <form method="POST" action="{{ route('customers.destroy', $customer) }}"
                              style="display:inline"
                              onsubmit="return confirm('Delete this customer? This cannot be undone.')">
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
                    <td colspan="6">No customers found.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>

        <div style="margin-top:16px">
          {{ $customers->links() }}
        </div>
@endsection