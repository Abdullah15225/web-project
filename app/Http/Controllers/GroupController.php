<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class GroupController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        $groups = Group::withSum('expenses as total_expense', 'amount')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('groups.index', compact('groups'));
    }

    public function create(): View
    {
        return view('groups.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'group_name' => ['required', 'string', 'max:150'],
        ]);

        Group::create([
            'user_id' => $request->user()->id,
            'group_name' => $validated['group_name'],
        ]);

        return redirect()->route('dashboard')->with('success', 'Group created successfully.');
    }

    public function show(Group $group): View
    {
        $this->authorizeGroup($group);

        $group->load(['members', 'expenses.member']);

        // Calculate balances
        $balances = $this->calculateBalances($group);

        return view('groups.show', compact('group', 'balances'));
    }

    /**
     * Calculate who owes whom in the group
     */
    protected function calculateBalances(Group $group): array
    {
        $members = $group->members;
        $expenses = $group->expenses;
        $memberCount = $members->count();

        if ($memberCount === 0) {
            return ['perPerson' => [], 'settlements' => [], 'totalExpense' => 0];
        }

        $totalExpense = $expenses->sum('amount');
        $perPersonShare = $memberCount > 0 ? $totalExpense / $memberCount : 0;

        // Calculate how much each person paid
        $paid = [];
        foreach ($members as $member) {
            $paid[$member->id] = $expenses->where('member_id', $member->id)->sum('amount');
        }

        // Calculate balance for each person (positive = they are owed, negative = they owe)
        $perPerson = [];
        foreach ($members as $member) {
            $amountPaid = $paid[$member->id] ?? 0;
            $balance = $amountPaid - $perPersonShare;
            $perPerson[] = [
                'member' => $member,
                'paid' => $amountPaid,
                'share' => $perPersonShare,
                'balance' => $balance,
            ];
        }

        // Calculate settlements (who pays whom)
        $settlements = $this->calculateSettlements($perPerson);

        return [
            'perPerson' => $perPerson,
            'settlements' => $settlements,
            'totalExpense' => $totalExpense,
            'perPersonShare' => $perPersonShare,
        ];
    }

    /**
     * Calculate optimal settlements
     */
    protected function calculateSettlements(array $perPerson): array
    {
        $debtors = []; // People who owe money (negative balance)
        $creditors = []; // People who are owed money (positive balance)

        foreach ($perPerson as $p) {
            if ($p['balance'] < -0.01) {
                $debtors[] = ['member' => $p['member'], 'amount' => abs($p['balance'])];
            } elseif ($p['balance'] > 0.01) {
                $creditors[] = ['member' => $p['member'], 'amount' => $p['balance']];
            }
        }

        $settlements = [];
        
        // Match debtors with creditors
        foreach ($debtors as &$debtor) {
            foreach ($creditors as &$creditor) {
                if ($debtor['amount'] < 0.01 || $creditor['amount'] < 0.01) {
                    continue;
                }

                $settleAmount = min($debtor['amount'], $creditor['amount']);
                
                if ($settleAmount > 0.01) {
                    $settlements[] = [
                        'from' => $debtor['member'],
                        'to' => $creditor['member'],
                        'amount' => $settleAmount,
                    ];
                }

                $debtor['amount'] -= $settleAmount;
                $creditor['amount'] -= $settleAmount;
            }
        }

        return $settlements;
    }

    public function edit(Group $group): View
    {
        $this->authorizeGroup($group);

        return view('groups.edit', compact('group'));
    }

    public function update(Request $request, Group $group): RedirectResponse
    {
        $this->authorizeGroup($group);

        $validated = $request->validate([
            'group_name' => ['required', 'string', 'max:150'],
        ]);

        $group->update($validated);

        return redirect()->route('groups.index')->with('success', 'Group updated successfully.');
    }

    public function destroy(Group $group): RedirectResponse
    {
        $this->authorizeGroup($group);

        $group->delete();

        return redirect()->route('groups.index')->with('success', 'Group deleted successfully.');
    }

    protected function authorizeGroup(Group $group): void
    {
        if ($group->user_id !== auth()->id()) {
            abort(403);
        }
    }
}
