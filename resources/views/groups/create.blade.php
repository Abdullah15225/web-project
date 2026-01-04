@extends('layout')

@section('title', 'Create Group')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card">
            <div class="card-body p-4">
                <h4 class="fw-bold text-center mb-4">Create Group</h4>
                <form method="POST" action="{{ route('groups.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Group Name</label>
                        <input type="text" name="group_name" class="form-control" value="{{ old('group_name') }}" placeholder="e.g., Trip to Murree" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Create</button>
                </form>
                <a href="{{ route('groups.index') }}" class="btn btn-link w-100 mt-2">Back to Dashboard</a>
            </div>
        </div>
    </div>
</div>
@endsection
