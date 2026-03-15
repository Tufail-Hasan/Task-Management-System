@extends('dashboard')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h2>⏰ Deadlines</h2>
        <a href="{{ route('deadlines.create') }}"
           class="btn btn-primary">
            + Add Deadline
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
                <th>Task</th>
                <th>Date</th>
                <th>Status</th>
                <th>Notes</th>
                <th width="180">Actions</th>
            </tr>
        </thead>

        <tbody>
        @foreach($deadlines as $deadline)
            <tr>
                <td>{{ $deadline->id }}</td>
                <td>{{ $deadline->task->title }}</td>
                <td>{{ $deadline->deadline_date }}</td>

                <td>
                    <span class="badge bg-warning">
                        {{ $deadline->status }}
                    </span>
                </td>

                <td>{{ $deadline->notes }}</td>

                <td>
                    <a href="{{ route('deadlines.edit',$deadline) }}"
                       class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('deadlines.destroy',$deadline) }}"
                          method="POST"
                          class="d-inline">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-sm btn-danger"
                                onclick="return confirm('Delete deadline?')">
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
