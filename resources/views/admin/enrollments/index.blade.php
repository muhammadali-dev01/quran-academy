@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Enrollments</h2>
        <a href="{{ route('admin.enrollments.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Enroll Student
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="enrollmentsTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Student</th>
                            <th>Course</th>
                            <th>Teacher</th>
                            <th>Fee/Month</th>
                            <th>Status</th>
                            <th>Enrolled</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($enrollments as $enrollment)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $enrollment->student->user->name }}</td>
                            <td>{{ $enrollment->course->title }}</td>
                            <td>{{ $enrollment->course->teacher->user->name ?? 'N/A' }}</td>
                            <td>{{ $enrollment->course->fee_monthly }} {{ $enrollment->course->currency }}</td>
                            <td>
                                <span class="badge bg-{{ $enrollment->status == 'active' ? 'success' : 'danger' }}">
                                    {{ $enrollment->status }}
                                </span>
                            </td>
                            <td>{{ $enrollment->enrolled_at->format('d M Y') }}</td>
                            <td>
                                <form action="{{ route('admin.enrollments.destroy', $enrollment) }}" method="POST" class="d-inline" onsubmit="event.preventDefault(); confirmDelete(this);">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-times-circle"></i> Cancel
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
</div>
@endsection