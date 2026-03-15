@extends('dashboard')

@section('content')

<div class="container">

    <h2 class="mb-4">➕ Add Deadline</h2>

    <form action="{{ route('deadlines.store') }}"
          method="POST"
          class="bg-white p-4 shadow rounded">

        @csrf

        <div class="mb-3">
            <label>Task</label>
            <select name="task_id" class="form-control" required>
                @foreach($tasks as $task)
                    <option value="{{ $task->id }}">
                        {{ $task->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Deadline Date</label>
            <input type="date" name="deadline_date"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option>Upcoming</option>
                <option>Near</option>
                <option>Missed</option>
                <option>Completed</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Notes</label>
            <textarea name="notes"
                      class="form-control"></textarea>
        </div>

        <button class="btn btn-success">Save Deadline</button>

    </form>

</div>

@endsection
