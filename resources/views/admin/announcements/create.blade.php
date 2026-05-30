@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">New Announcement</h2>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.announcements.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label>Title *</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Audience *</label>
                    <select name="audience" class="form-control" required>
                        <option value="all">All Users</option>
                        <option value="teachers">Teachers Only</option>
                        <option value="students">Students Only</option>
                        <option value="parents">Parents Only</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Message *</label>
                    <textarea name="body" class="form-control" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Publish</button>
                <a href="{{ route('admin.announcements.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection