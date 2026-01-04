@extends('layout')

@section('title', 'Edit Expense')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card">
            <div class="card-body p-4">
                <h4 class="fw-bold text-center mb-4">Edit Expense</h4>
                <form method="POST" action="{{ route('expenses.update', $expense) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $expense->title) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Amount</label>
                        <input type="number" step="0.01" name="amount" class="form-control" value="{{ old('amount', $expense->amount) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Paid By</label>
                        <select name="member_id" class="form-select" required>
                            @foreach($group->members as $member)
                                <option value="{{ $member->id }}" @selected(old('member_id', $expense->member_id) == $member->id)>{{ $member->member_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="expense_date" class="form-control" value="{{ old('expense_date', $expense->expense_date) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <input type="text" name="description" class="form-control" value="{{ old('description', $expense->description) }}">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Update</button>
                </form>
                <a href="{{ route('groups.show', $group) }}" class="btn btn-link w-100 mt-2">Back to Group</a>
            </div>
        </div>
    </div>
</div>
@endsection
