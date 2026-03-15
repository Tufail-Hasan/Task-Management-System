@extends('dashboard')

@section('content')

<div class="container">

    <h2 class="mb-4">➕ Add Progress</h2>

    <form action="{{ route('progress.store') }}"
          method="POST"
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
            <label>Progress Percentage</label>
            <input type="number" name="percentage"
                   class="form-control"
                   min="0" max="100" required>
        </div>

        <div class="mb-3">
            <label>Remarks</label>
            <textarea name="remarks"
                      class="form-control"></textarea>
        </div>

        <button class="btn btn-success">Save Progress</button>

    </form>

</div>

@endsection
