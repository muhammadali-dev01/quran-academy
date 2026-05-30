@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Results</h2>
        <a href="{{ route('admin.results.create') }}" class="btn btn-primary">
            <i class="bi bi-plus"></i> Add Result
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
                        <th>Exam</th>
                        <th>Course</th>
                        <th>Marks</th>
                        <th>Percentage</th>
                        <th>Grade</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($results as $result)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $result->student->user->name }}</td>
                        <td>{{ $result->exam->title }}</td>
                        <td>{{ $result->exam->course->title }}</td>
                        <td>{{ $result->marks_obtained }}/{{ $result->exam->total_marks }}</td>
                        <td>{{ $result->percentage }}%</td>
                        <td>
                            <span class="badge bg-{{ $result->grade == 'A+' || $result->grade == 'A' ? 'success' : ($result->grade == 'F' ? 'danger' : 'warning') }}">
                                {{ $result->grade }}
                            </span>
                        </td>
                        <td>
                            <form action="{{ route('admin.results.destroy', $result) }}" method="POST" class="d-inline">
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