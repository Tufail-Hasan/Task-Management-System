@extends('dashboard')

@section('content')

<div class="container">

    <h2 class="mb-4">✏️ Edit Member</h2>

    <form action="{{ route('team-members.update',$member) }}"
          method="POST"
          class="bg-white p-4 shadow rounded">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name"
                   value="{{ $member->name }}"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email"
                   value="{{ $member->email }}"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Role</label>
            <input type="text" name="role"
                   value="{{ $member->role }}"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone"
                   value="{{ $member->phone }}"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option {{ $member->status=='Active'?'selected':'' }}>
                    Active
                </option>
                <option {{ $member->status=='Inactive'?'selected':'' }}>
                    Inactive
                </option>
            </select>
        </div>

        <button class="btn btn-primary">Update Member</button>

    </form>

</div>

@endsection
