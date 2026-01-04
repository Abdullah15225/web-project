<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Group;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function store(Request $request, Group $group): RedirectResponse
    {
        $this->authorizeGroup($group);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'amount' => ['required', 'numeric', 'min:0'],
            'member_id' => ['required', 'exists:group_members,id'],
            'expense_date' => ['required', 'date'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['group_id'] = $group->id;

        Expense::create($validated);

        return back()->with('success', 'Expense added successfully.');
    }

    public function edit(Expense $expense): View
    {
        $this->authorizeGroup($expense->group);

        $group = $expense->group()->with('members')->first();

        return view('expenses.edit', [
            'expense' => $expense,
            'group' => $group,
        ]);
    }

    public function update(Request $request, Expense $expense): RedirectResponse
    {
        $this->authorizeGroup($expense->group);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'amount' => ['required', 'numeric', 'min:0'],
            'member_id' => ['required', 'exists:group_members,id'],
            'expense_date' => ['required', 'date'],
            'description' => ['nullable', 'string'],
        ]);

        $expense->update($validated);

        return redirect()->route('groups.show', $expense->group_id)->with('success', 'Expense updated successfully.');
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        $this->authorizeGroup($expense->group);

        $groupId = $expense->group_id;
        $expense->delete();

        return redirect()->route('groups.show', $groupId)->with('success', 'Expense deleted successfully.');
    }

    protected function authorizeGroup(Group $group): void
    {
        if ($group->user_id !== auth()->id()) {
            abort(403);
        }
    }
}
