@extends('dashboard')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h2>📝 Tasks</h2>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">
            + Add Task
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered table-hover bg-white shadow">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Project</th>
                <th>Title</th>
                <th>Due Date</th>
                <th>Priority</th>
                <th>Status</th>
                <th width="180">Actions</th>
            </tr>
        </thead>

        <tbody>
        @foreach($tasks as $task)
            <tr>
                <td>{{ $task->id }}</td>
                <td>{{ $task->project->name }}</td>
                <td>{{ $task->title }}</td>
                <td>{{ $task->due_date }}</td>

                <td>
                    <span class="badge bg-warning">
                        {{ $task->priority }}
                    </span>
                </td>

                <td>
                    <span class="badge bg-info">
                        {{ $task->status }}
                    </span>
                </td>

                <td>
                    <a href="{{ route('tasks.edit',$task) }}"
                       class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('tasks.destroy',$task) }}"
                          method="POST"
                          class="d-inline">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-sm btn-danger"
                                onclick="return confirm('Delete this task?')">
                            Delete
                        </button>
                    </form>
                </td>

            </tr>
        @endforeach
        </tbody>
    </table>

</div>

@endsection
