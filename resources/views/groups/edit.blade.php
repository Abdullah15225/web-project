@extends('layout')

@section('title', 'Edit Group')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card">
            <div class="card-body p-4">
                <h4 class="fw-bold text-center mb-4">Edit Group</h4>
                <form method="POST" action="{{ route('groups.update', $group) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Group Name</label>
                        <input type="text" name="group_name" class="form-control" value="{{ old('group_name', $group->group_name) }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Update</button>
                </form>
                <a href="{{ route('groups.show', $group) }}" class="btn btn-link w-100 mt-2">Back to Group</a>
                <hr>
                <form method="POST" action="{{ route('groups.destroy', $group) }}" onsubmit="return confirm('Delete this group?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100">Delete Group</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
