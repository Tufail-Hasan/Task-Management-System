@extends('dashboard')

@section('content')

<div class="container">

    <h2 class="mb-4">➕ Add Project</h2>

    <form action="{{ route('projects.store') }}" method="POST"
          class="bg-white p-4 shadow rounded">

        @csrf

        <div class="mb-3">
            <label>Project Name</label>
            <input type="text" name="name"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description"
                      class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>Start Date</label>
            <input type="date" name="start_date"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label>End Date</label>
            <input type="date" name="end_date"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option>Pending</option>
                <option>Ongoing</option>
                <option>Completed</option>
            </select>
        </div>

        <button class="btn btn-success">Save Project</button>

    </form>

</div>

@endsection
