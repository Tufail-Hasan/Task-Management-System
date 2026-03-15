@extends('dashboard')

@section('content')

<div class="container">

    <h2 class="mb-4">✏️ Edit Progress</h2>

    <form action="{{ route('progress.update',$progress) }}"
          method="POST"
          class="bg-white p-4 shadow rounded">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Project</label>
            <select name="project_id" class="form-control">
                @foreach($projects as $project)
                    <option value="{{ $project->id }}"
                        {{ $progress->project_id == $project->id ? 'selected':'' }}>
                        {{ $project->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Progress Percentage</label>
            <input type="number" name="percentage"
                   value="{{ $progress->percentage }}"
                   class="form-control" min="0" max="100">
        </div>

        <div class="mb-3">
            <label>Remarks</label>
            <textarea name="remarks"
                      class="form-control">{{ $progress->remarks }}</textarea>
        </div>

        <button class="btn btn-primary">Update Progress</button>

    </form>

</div>

@endsection
