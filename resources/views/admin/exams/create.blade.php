@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Create Exam</h2>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.exams.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Title *</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Course *</label>
                        <select name="course_id" class="form-control" required>
                            <option value="">Select Course</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Type *</label>
                        <select name="type" class="form-control" required>
                            <option value="mcq">MCQ</option>
                            <option value="short_answer">Short Answer</option>
                            <option value="practical">Practical</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Total Marks *</label>
                        <input type="number" name="total_marks" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Passing Marks *</label>
                        <input type="number" name="passing_marks" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Date & Time</label>
                        <input type="datetime-local" name="scheduled_at" class="form-control">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Save Exam</button>
                <a href="{{ route('admin.exams.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection