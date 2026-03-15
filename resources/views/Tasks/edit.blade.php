@extends('dashboard')

@section('content')

<div class="container">

    <h2 class="mb-4">✏️ Edit Task</h2>

    <form action="{{ route('tasks.update',$task) }}"
          method="POST"
          class="bg-white p-4 shadow rounded">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Project</label>
            <select name="project_id" class="form-control">
                @foreach($projects as $project)
                    <option value="{{ $project->id }}"
                        {{ $task->project_id == $project->id ? 'selected':'' }}>
                        {{ $project->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Task Title</label>
            <input type="text" name="title"
                   value="{{ $task->title }}"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description"
                      class="form-control">{{ $task->description }}</textarea>
        </div>

        <div class="mb-3">
            <label>Due Date</label>
            <input type="date" name="due_date"
                   value="{{ $task->due_date }}"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Priority</label>
            <select name="priority" class="form-control">
                <option {{ $task->priority=='Low'?'selected':'' }}>Low</option>
                <option {{ $task->priority=='Medium'?'selected':'' }}>Medium</option>
                <option {{ $task->priority=='High'?'selected':'' }}>High</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option {{ $task->status=='Pending'?'selected':'' }}>Pending</option>
                <option {{ $task->status=='In Progress'?'selected':'' }}>In Progress</option>
                <option {{ $task->status=='Completed'?'selected':'' }}>Completed</option>
            </select>
        </div>

        <button class="btn btn-primary">Update Task</button>

    </form>

</div>

@endsection
