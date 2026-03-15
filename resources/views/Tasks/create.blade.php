@extends('dashboard')

@section('content')

<div class="container">

    <h2 class="mb-4">➕ Add Task</h2>

    <form action="{{ route('tasks.store') }}" method="POST"
          class="bg-white p-4 shadow rounded">

        @csrf

        <div class="mb-3">
            <label>Project</label>
            <select name="project_id" class="form-control" required>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}">
                        {{ $project->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Task Title</label>
            <input type="text" name="title"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description"
                      class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>Due Date</label>
            <input type="date" name="due_date"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Priority</label>
            <select name="priority" class="form-control">
                <option>Low</option>
                <option selected>Medium</option>
                <option>High</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option>Pending</option>
                <option>In Progress</option>
                <option>Completed</option>
            </select>
        </div>

        <button class="btn btn-success">Save Task</button>

    </form>

</div>

@endsection
