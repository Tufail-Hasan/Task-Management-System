<?php
namespace App\Http\Controllers;

use App\Models\TeamMember;
use Illuminate\Http\Request;

class TeamMemberController extends Controller
{
    public function index()
    {
        $members = TeamMember::latest()->get();
        return view('team-members.index', compact('members'));
    }

    public function create()
    {
        return view('team-members.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:team_members',
            'role' => 'required'
        ]);

        TeamMember::create($request->all());

        return redirect()->route('team-members.index')
                         ->with('success','Member added successfully');
    }

    public function edit(TeamMember $team_member)
    {
        return view('team-members.edit',
                    ['member' => $team_member]);
    }

    public function update(Request $request, TeamMember $team_member)
    {
        $request->validate([
            'name' => 'required',
            'role' => 'required'
        ]);

        $team_member->update($request->all());

        return redirect()->route('team-members.index')
                         ->with('success','Member updated successfully');
    }

    public function destroy(TeamMember $team_member)
    {
        $team_member->delete();

        return redirect()->route('team-members.index')
                         ->with('success','Member deleted successfully');
    }
}
