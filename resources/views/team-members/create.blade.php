@extends('dashboard')

@section('content')

<div class="container">

    <h2 class="mb-4">➕ Add Team Member</h2>

    <form action="{{ route('team-members.store') }}"
          method="POST"
          class="bg-white p-4 shadow rounded">

        @csrf

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Role</label>
            <input type="text" name="role"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option>Active</option>
                <option>Inactive</option>
            </select>
        </div>

        <button class="btn btn-success">Save Member</button>

    </form>

</div>

@endsection
