<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\GroupMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GroupMemberController extends Controller
{
    public function store(Request $request, Group $group): RedirectResponse
    {
        $this->authorizeGroup($group);

        $validated = $request->validate([
            'member_name' => ['required', 'string', 'max:150'],
        ]);

        $group->members()->create($validated);

        return back()->with('success', 'Member added successfully.');
    }

    public function destroy(Group $group, GroupMember $member): RedirectResponse
    {
        $this->authorizeGroup($group);

        if ($member->group_id !== $group->id) {
            abort(404);
        }

        $member->delete();

        return back()->with('success', 'Member removed successfully.');
    }

    protected function authorizeGroup(Group $group): void
    {
        if ($group->user_id !== auth()->id()) {
            abort(403);
        }
    }
}
