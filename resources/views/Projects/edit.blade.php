@extends('dashboard')

@section('content')

<div class="container">

    <h2 class="mb-4">✏️ Edit Project</h2>

    <form action="{{ route('projects.update',$project) }}"
          method="POST"
          class="bg-white p-4 shadow rounded">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Project Name</label>
            <input type="text" name="name"
                   value="{{ $project->name }}"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description"
                      class="form-control">{{ $project->description }}</textarea>
        </div>

        <div class="mb-3">
            <label>Start Date</label>
            <input type="date" name="start_date"
                   value="{{ $project->start_date }}"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>End Date</label>
            <input type="date" name="end_date"
                   value="{{ $project->end_date }}"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option {{ $project->status=='Pending'?'selected':'' }}>Pending</option>
                <option {{ $project->status=='Ongoing'?'selected':'' }}>Ongoing</option>
                <option {{ $project->status=='Completed'?'selected':'' }}>Completed</option>
            </select>
        </div>

        <button class="btn btn-primary">Update Project</button>

    </form>

</div>

@endsection
