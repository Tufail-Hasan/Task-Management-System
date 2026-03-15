@extends('dashboard')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h2>👥 Team Members</h2>
        <a href="{{ route('team-members.create') }}"
           class="btn btn-primary">
            + Add Member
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
                <th>Email</th>
                <th>Role</th>
                <th>Phone</th>
                <th>Status</th>
                <th width="180">Actions</th>
            </tr>
        </thead>

        <tbody>
        @foreach($members as $member)
            <tr>
                <td>{{ $member->id }}</td>
                <td>{{ $member->name }}</td>
                <td>{{ $member->email }}</td>
                <td>{{ $member->role }}</td>
                <td>{{ $member->phone }}</td>

                <td>
                    <span class="badge bg-success">
                        {{ $member->status }}
                    </span>
                </td>

                <td>
                    <a href="{{ route('team-members.edit',$member) }}"
                       class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('team-members.destroy',$member) }}"
                          method="POST"
                          class="d-inline">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-sm btn-danger"
                                onclick="return confirm('Delete member?')">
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
