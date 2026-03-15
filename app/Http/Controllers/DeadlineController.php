<?php
namespace App\Http\Controllers;

use App\Models\Deadline;
use App\Models\Task;
use Illuminate\Http\Request;

class DeadlineController extends Controller
{
    public function index()
    {
        $deadlines = Deadline::with('task')->latest()->get();
        return view('deadlines.index', compact('deadlines'));
    }

    public function create()
    {
        $tasks = Task::all();
        return view('deadlines.create', compact('tasks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'task_id' => 'required',
            'deadline_date' => 'required|date'
        ]);

        Deadline::create($request->all());

        return redirect()->route('deadlines.index')
                         ->with('success','Deadline added successfully');
    }

    public function edit(Deadline $deadline)
    {
        $tasks = Task::all();
        return view('deadlines.edit',
                    compact('deadline','tasks'));
    }

    public function update(Request $request, Deadline $deadline)
    {
        $request->validate([
            'deadline_date' => 'required|date'
        ]);

        $deadline->update($request->all());

        return redirect()->route('deadlines.index')
                         ->with('success','Deadline updated successfully');
    }

    public function destroy(Deadline $deadline)
    {
        $deadline->delete();

        return redirect()->route('deadlines.index')
                         ->with('success','Deadline deleted successfully');
    }
}
