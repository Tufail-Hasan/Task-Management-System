<?php
namespace App\Http\Controllers;

use App\Models\Progress;
use App\Models\ProgressTracking;
use App\Models\Project;
use Illuminate\Http\Request;

class ProgressController extends Controller
{
    public function index()
    {
        $progress = ProgressTracking::with('project')->latest()->get();
        return view('progress.index', compact('progress'));
    }

    public function create()
    {
        $projects = Project::all();
        return view('progress.create', compact('projects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required',
            'percentage' => 'required|integer|min:0|max:100'
        ]);

        $status = $this->getStatus($request->percentage);

        ProgressTracking::create([
            'project_id' => $request->project_id,
            'completion' => $request->percentage,
            //'percentage' => $request->percentage,
            'status' => $status,
            'remarks' => $request->remarks
        ]);

        return redirect()->route('progress.index')
                         ->with('success','Progress added successfully');
    }

    public function edit(ProgressTracking $progress)
    {
        $projects = Project::all();
        return view('progress.edit', compact('progress','projects'));
    }

    public function update(Request $request, ProgressTracking $progress)
    {
        $request->validate([
            'percentage' => 'required|integer|min:0|max:100'
        ]);

        $status = $this->getStatus($request->percentage);

        $progress->update([
            'project_id' => $request->project_id,
            'percentage' => $request->percentage,
            'status' => $status,
            'remarks' => $request->remarks
        ]);

        return redirect()->route('progress.index')
                         ->with('success','Progress updated successfully');
    }

    public function destroy(ProgressTracking $progress)
    {
        $progress->delete();

        return redirect()->route('progress.index')
                         ->with('success','Progress deleted successfully');
    }

    private function getStatus($percentage)
    {
        if ($percentage == 0) return 'Not Started';
        if ($percentage < 100) return 'In Progress';
        return 'Completed';
    }
}
