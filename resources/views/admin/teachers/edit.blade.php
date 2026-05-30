@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Edit Teacher</h2>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.teachers.update', $teacher) }}" method="POST">
                @csrf @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Name *</label>
                        <input type="text" name="name" class="form-control" value="{{ $teacher->user->name }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Email *</label>
                        <input type="email" name="email" class="form-control" value="{{ $teacher->user->email }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Phone</label>
                        <input type="text" name="phone" class="form-control" value="{{ $teacher->user->phone }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Specialization</label>
                        <input type="text" name="specialization" class="form-control" value="{{ $teacher->specialization }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Bio</label>
                        <textarea name="bio" class="form-control" rows="2">{{ $teacher->bio }}</textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Update Teacher</button>
                <a href="{{ route('admin.teachers.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection