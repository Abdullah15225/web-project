@extends('layout')

@section('title', 'Welcome')

@section('content')
<div class="text-center py-5">
    <h1 class="display-5 fw-bold mb-3">SettelUp</h1>
    <p class="lead text-muted mb-4">Simplify Group Expense Settlement</p>
    <div class="d-flex justify-content-center gap-2">
        <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Get Started</a>
        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg">Login</a>
    </div>
</div>

<div class="row g-4 my-5">
    <div class="col-md-4">
        <div class="card h-100 text-center p-4">
            <div class="text-primary mb-3" style="font-size: 2.5rem;">
                <i class="bi bi-people"></i>
            </div>
            <h5 class="fw-bold">Create Groups</h5>
            <p class="text-muted small">Create expense groups for trips, roommates, or office teams.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 text-center p-4">
            <div class="text-primary mb-3" style="font-size: 2.5rem;">
                <i class="bi bi-cash"></i>
            </div>
            <h5 class="fw-bold">Track Expenses</h5>
            <p class="text-muted small">Add expenses with amount, date, and who paid.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 text-center p-4">
            <div class="text-primary mb-3" style="font-size: 2.5rem;">
                <i class="bi bi-bar-chart"></i>
            </div>
            <h5 class="fw-bold">View Summary</h5>
            <p class="text-muted small">See total expenses per group at a glance.</p>
        </div>
    </div>
</div>
@endsection
