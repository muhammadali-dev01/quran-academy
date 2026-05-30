@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Classes</h2>
        <a href="{{ route('admin.classes.create') }}" class="btn btn-primary">
            <i class="bi bi-plus"></i> Schedule Class
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Student</th>
                        <th>Course</th>
                        <th>Date & Time</th>
                        <th>Platform</th>
                        <th>Link</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($classes as $class)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $class->enrollment->student->user->name }}</td>
                        <td>{{ $class->enrollment->course->title }}</td>
                        <td>{{ $class->scheduled_at->format('d M Y, h:i A') }}</td>
                        <td>
                            <span class="badge bg-info">
                                {{ str_replace('_', ' ', ucfirst($class->platform)) }}
                            </span>
                        </td>
                        <td>
                            @if($class->meeting_link)
                                <a href="{{ $class->meeting_link }}" target="_blank" class="btn btn-sm btn-success">Join</a>
                            @else
                                <span class="text-muted">No link</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $class->status == 'scheduled' ? 'warning' : ($class->status == 'completed' ? 'success' : 'secondary') }}">
                                {{ $class->status }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.classes.edit', $class) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.classes.destroy', $class) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this class?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection