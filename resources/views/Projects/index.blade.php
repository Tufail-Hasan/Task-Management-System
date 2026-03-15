@extends('dashboard')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h2>📁 Projects</h2>
        <a href="{{ route('projects.create') }}" class="btn btn-primary">
            + Add Project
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
                <th>Name</th>
                <th>Start</th>
                <th>End</th>
                <th>Status</th>
                <th width="180">Actions</th>
            </tr>
        </thead>

        <tbody>
        @foreach($projects as $project)
            <tr>
                <td>{{ $project->id }}</td>
                <td>{{ $project->name }}</td>
                <td>{{ $project->start_date }}</td>
                <td>{{ $project->end_date }}</td>
                <td>
                    <span class="badge bg-info">
                        {{ $project->status }}
                    </span>
                </td>

                <td>
                    <a href="{{ route('projects.edit',$project) }}"
                       class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('projects.destroy',$project) }}"
                          method="POST"
                          class="d-inline">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-sm btn-danger"
                                onclick="return confirm('Delete this project?')">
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
