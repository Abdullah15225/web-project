@extends('layout')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">My Groups</h4>
    <a href="{{ route('groups.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus me-1"></i>New Group
    </a>
</div>

@if($groups->isEmpty())
    <div class="card text-center p-5">
        <div class="text-muted mb-3" style="font-size: 3rem;">
            <i class="bi bi-folder"></i>
        </div>
        <p class="text-muted">No groups yet. Create your first group to start.</p>
        <a href="{{ route('groups.create') }}" class="btn btn-primary">Create Group</a>
    </div>
@else
    <div class="row g-3">
        @foreach($groups as $group)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="fw-bold">{{ $group->group_name }}</h6>
                    <p class="text-muted small mb-2">{{ $group->members->count() }} members</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-primary fw-bold">Rs. {{ number_format($group->total_expense ?? 0, 0) }}</span>
                        <a href="{{ route('groups.show', $group) }}" class="btn btn-outline-primary btn-sm">View</a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endif
@endsection
