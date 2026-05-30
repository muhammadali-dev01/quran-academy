@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Exams</h2>
        <a href="{{ route('admin.exams.create') }}" class="btn btn-primary">
            <i class="bi bi-plus"></i> Create Exam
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
                        <th>Title</th>
                        <th>Course</th>
                        <th>Type</th>
                        <th>Total Marks</th>
                        <th>Passing</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($exams as $exam)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $exam->title }}</td>
                        <td>{{ $exam->course->title }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $exam->type)) }}</td>
                        <td>{{ $exam->total_marks }}</td>
                        <td>{{ $exam->passing_marks }}</td>
                        <td>{{ $exam->scheduled_at ? $exam->scheduled_at->format('d M Y') : 'N/A' }}</td>
                        <td>
                            <form action="{{ route('admin.exams.destroy', $exam) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">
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