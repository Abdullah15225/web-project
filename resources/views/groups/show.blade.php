@extends('layout')

@section('title', $group->group_name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">{{ $group->group_name }}</h4>
        <small class="text-muted">{{ $group->members->count() }} members &bull; Rs. {{ number_format($balances['totalExpense'], 0) }} total</small>
    </div>
    <div>
        <a href="{{ route('groups.edit', $group) }}" class="btn btn-outline-primary btn-sm me-1">Edit</a>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">Back</a>
    </div>
</div>

{{-- Summary Cards --}}
@if($group->members->count() > 0)
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0" style="background: var(--primary); color: white;">
            <div class="card-body text-center py-3">
                <div class="small opacity-75">Total Expense</div>
                <div class="fs-4 fw-bold">Rs. {{ number_format($balances['totalExpense'], 0) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 bg-light">
            <div class="card-body text-center py-3">
                <div class="small text-muted">Per Person Share</div>
                <div class="fs-4 fw-bold text-primary">Rs. {{ number_format($balances['perPersonShare'] ?? 0, 0) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 bg-light">
            <div class="card-body text-center py-3">
                <div class="small text-muted">Members</div>
                <div class="fs-4 fw-bold">{{ $group->members->count() }}</div>
            </div>
        </div>
    </div>
</div>
@endif

<div class="row g-4">
    {{-- Left Column: Members & Balances --}}
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header bg-white"><strong>Members</strong></div>
            <div class="card-body">
                @forelse($group->members as $member)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>{{ $member->member_name }}</span>
                        <form method="POST" action="{{ route('groups.members.destroy', [$group, $member]) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-1">&times;</button>
                        </form>
                    </div>
                @empty
                    <p class="text-muted small">No members yet.</p>
                @endforelse
                <hr>
                <form method="POST" action="{{ route('groups.members.store', $group) }}" class="d-flex gap-2">
                    @csrf
                    <input type="text" name="member_name" class="form-control form-control-sm" placeholder="Name" required>
                    <button type="submit" class="btn btn-primary btn-sm">Add</button>
                </form>
            </div>
        </div>

        {{-- Balance Breakdown --}}
        @if(count($balances['perPerson']) > 0)
        <div class="card mb-4">
            <div class="card-header bg-white"><strong>Balance Breakdown</strong></div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Member</th>
                            <th class="text-end">Paid</th>
                            <th class="text-end">Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($balances['perPerson'] as $p)
                        <tr>
                            <td>{{ $p['member']->member_name }}</td>
                            <td class="text-end">Rs. {{ number_format($p['paid'], 0) }}</td>
                            <td class="text-end fw-bold {{ $p['balance'] >= 0 ? 'text-success' : 'text-danger' }}">
                                @if($p['balance'] >= 0)
                                    +Rs. {{ number_format($p['balance'], 0) }}
                                @else
                                    -Rs. {{ number_format(abs($p['balance']), 0) }}
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-light small text-muted">
                <i class="bi bi-info-circle me-1"></i> Positive = Gets money back, Negative = Owes money
            </div>
        </div>
        @endif

        {{-- Settlements --}}
        @if(count($balances['settlements']) > 0)
        <div class="card">
            <div class="card-header bg-white"><strong><i class="bi bi-arrow-left-right me-2"></i>Settlements</strong></div>
            <div class="card-body">
                @foreach($balances['settlements'] as $settlement)
                    <div class="d-flex align-items-center justify-content-between p-2 mb-2 rounded" style="background: #f8f9fa;">
                        <div>
                            <span class="fw-semibold text-danger">{{ $settlement['from']->member_name }}</span>
                            <i class="bi bi-arrow-right mx-2 text-muted"></i>
                            <span class="fw-semibold text-success">{{ $settlement['to']->member_name }}</span>
                        </div>
                        <span class="badge bg-primary fs-6">Rs. {{ number_format($settlement['amount'], 0) }}</span>
                    </div>
                @endforeach
            </div>
            <div class="card-footer bg-light small text-muted">
                <i class="bi bi-lightbulb me-1"></i> Pay these amounts to settle all debts
            </div>
        </div>
        @elseif(count($balances['perPerson']) > 0 && $balances['totalExpense'] > 0)
        <div class="card">
            <div class="card-header bg-white"><strong><i class="bi bi-check-circle me-2"></i>Settlements</strong></div>
            <div class="card-body text-center text-success">
                <i class="bi bi-check-circle-fill fs-1"></i>
                <p class="mb-0 mt-2">All settled! No payments needed.</p>
            </div>
        </div>
        @endif
    </div>

    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-white"><strong>Add Expense</strong></div>
            <div class="card-body">
                <form method="POST" action="{{ route('groups.expenses.store', $group) }}">
                    @csrf
                    <div class="row g-2">
                        <div class="col-md-3">
                            <input type="text" name="title" class="form-control form-control-sm" placeholder="Title" required>
                        </div>
                        <div class="col-md-2">
                            <input type="number" step="0.01" name="amount" class="form-control form-control-sm" placeholder="Amount" required>
                        </div>
                        <div class="col-md-3">
                            <select name="member_id" class="form-select form-select-sm" required>
                                <option value="">Paid by</option>
                                @foreach($group->members as $member)
                                    <option value="{{ $member->id }}">{{ $member->member_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="date" name="expense_date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary btn-sm w-100">Add</button>
                        </div>
                    </div>
                    <input type="hidden" name="description" value="">
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white"><strong>Expenses</strong></div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Amount</th>
                            <th>Paid By</th>
                            <th>Date</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($group->expenses as $expense)
                        <tr>
                            <td>{{ $expense->title }}</td>
                            <td class="text-primary fw-bold">Rs. {{ number_format($expense->amount, 0) }}</td>
                            <td>{{ $expense->member?->member_name ?? '-' }}</td>
                            <td>{{ $expense->expense_date }}</td>
                            <td>
                                <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-sm btn-link p-0 me-1">Edit</a>
                                <form method="POST" action="{{ route('expenses.destroy', $expense) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-link text-danger p-0">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">No expenses yet.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
