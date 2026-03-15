@extends('dashboard')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h2>📊 Progress Tracking</h2>
        <a href="{{ route('progress.create') }}"
           class="btn btn-primary">
            + Add Progress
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
                <th>Progress</th>
                <th>Status</th>
                <th>Remarks</th>
                <th width="180">Actions</th>
            </tr>
        </thead>

        <tbody>
        @foreach($progress as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->project->name }}</td>

                <td width="220">

                    <div class="progress">
                        <div class="progress-bar bg-success"
                             style="width: {{ $item->percentage }}%">
                             {{ $item->percentage }}%
                        </div>
                    </div>

                </td>

                <td>
                    <span class="badge bg-info">
                        {{ $item->status }}
                    </span>
                </td>

                <td>{{ $item->remarks }}</td>

                <td>
                    <a href="{{ route('progress.edit',$item) }}"
                       class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('progress.destroy',$item) }}"
                          method="POST"
                          class="d-inline">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-sm btn-danger"
                                onclick="return confirm('Delete progress?')">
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
