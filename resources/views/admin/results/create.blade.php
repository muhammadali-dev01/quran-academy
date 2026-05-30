@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Add Result</h2>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.results.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label>Student *</label>
                        <select name="student_id" class="form-control" required>
                            <option value="">Select Student</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}">{{ $student->user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Exam *</label>
                        <select name="exam_id" class="form-control" required>
                            <option value="">Select Exam</option>
                            @foreach($exams as $exam)
                                <option value="{{ $exam->id }}">
                                    {{ $exam->title }} ({{ $exam->course->title }}) - Total: {{ $exam->total_marks }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Marks Obtained *</label>
                        <input type="number" name="marks_obtained" class="form-control" required>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label>Teacher Remarks</label>
                        <textarea name="teacher_remarks" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Save Result</button>
                <a href="{{ route('admin.results.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection