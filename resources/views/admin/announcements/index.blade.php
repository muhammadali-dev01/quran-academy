@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Announcements</h2>
        <a href="{{ route('admin.announcements.create') }}" class="btn btn-primary">
            <i class="bi bi-plus"></i> New Announcement
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        @foreach($announcements as $announcement)
        <div class="col-md-6 mb-3">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <span><strong>{{ $announcement->title }}</strong></span>
                    <span class="badge bg-info">{{ $announcement->audience }}</span>
                </div>
                <div class="card-body">
                    <p>{{ $announcement->body }}</p>
                    <small class="text-muted">
                        By {{ $announcement->admin->name }} | {{ $announcement->published_at->format('d M Y, h:i A') }}
                    </small>
                </div>
                <div class="card-footer">
                    <form action="{{ route('admin.announcements.destroy', $announcement) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection