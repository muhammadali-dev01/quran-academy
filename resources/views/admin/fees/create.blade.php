@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Add Fee Manually</h2>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.fees.store') }}" method="POST">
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
                        <label>Course *</label>
                        <select name="course_id" class="form-control" required>
                            <option value="">Select Course</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->title }} ({{ $course->fee_monthly }} {{ $course->currency }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label>Currency *</label>
                        <select name="currency" class="form-control" required>
                            <option value="USD">USD</option>
                            <option value="PKR">PKR</option>
                            <option value="GBP">GBP</option>
                            <option value="EUR">EUR</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>Amount *</label>
                        <input type="number" name="amount" class="form-control" step="0.01" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>Discount</label>
                        <input type="number" name="discount" class="form-control" step="0.01" value="0">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>Due Date *</label>
                        <input type="date" name="due_date" class="form-control" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Save Fee</button>
                <a href="{{ route('admin.fees.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection