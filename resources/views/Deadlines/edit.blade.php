@extends('dashboard')

@section('content')

<div class="container">

    <h2 class="mb-4">✏️ Edit Deadline</h2>

    <form action="{{ route('deadlines.update',$deadline) }}"
          method="POST"
          class="bg-white p-4 shadow rounded">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Task</label>
            <select name="task_id" class="form-control">
                @foreach($tasks as $task)
                    <option value="{{ $task->id }}"
                        {{ $deadline->task_id == $task->id ? 'selected':'' }}>
                        {{ $task->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Date</label>
            <input type="date" name="deadline_date"
                   value="{{ $deadline->deadline_date }}"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option {{ $deadline->status=='Upcoming'?'selected':'' }}>Upcoming</option>
                <option {{ $deadline->status=='Near'?'selected':'' }}>Near</option>
                <option {{ $deadline->status=='Missed'?'selected':'' }}>Missed</option>
                <option {{ $deadline->status=='Completed'?'selected':'' }}>Completed</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Notes</label>
            <textarea name="notes"
                      class="form-control">{{ $deadline->notes }}</textarea>
        </div>

        <button class="btn btn-primary">Update Deadline</button>

    </form>

</div>

@endsection
