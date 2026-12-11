@extends(auth()->user()?->role === 'user' ? 'layouts.customer' : 'layouts.app')

@section('title', 'Access Denied')

@section('content')
        <div class="page-head">
          <div>
            <h1>Access Denied</h1>
            <p>You do not have permission to view this page.</p>
          </div>
        </div>
        <div class="center-wrap">
          <div class="card denied">
            <div class="icon-circle">!</div>
            <h2>403 · Access Denied</h2>
            <p>Your account doesn't have permission to open this page.</p>
            <a class="btn btn-primary" href="{{ auth()->user()?->role === 'user' ? route('customer.dashboard') : route('dashboard') }}">Back to Dashboard</a>
          </div>
        </div>
@endsection