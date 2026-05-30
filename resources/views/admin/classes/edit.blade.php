@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Edit Class</h2>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.classes.update', $class) }}" method="POST">
                @csrf @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Student & Course *</label>
                        <select name="enrollment_id" class="form-control" required>
                            @foreach($enrollments as $enrollment)
                                <option value="{{ $enrollment->id }}" {{ $class->enrollment_id == $enrollment->id ? 'selected' : '' }}>
                                    {{ $enrollment->student->user->name }} - {{ $enrollment->course->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Date & Time *</label>
                        <input type="datetime-local" name="scheduled_at" class="form-control" 
                               value="{{ $class->scheduled_at->format('Y-m-d\TH:i') }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Platform *</label>
                        <select name="platform" class="form-control" required>
                            <option value="google_meet" {{ $class->platform == 'google_meet' ? 'selected' : '' }}>Google Meet</option>
                            <option value="zoom" {{ $class->platform == 'zoom' ? 'selected' : '' }}>Zoom</option>
                            <option value="teams" {{ $class->platform == 'teams' ? 'selected' : '' }}>Microsoft Teams</option>
                            <option value="whatsapp" {{ $class->platform == 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                        </select>
                    </div>
                    <div class="col-md-8 mb-3">
                        <label>Meeting Link</label>
                        <input type="url" name="meeting_link" class="form-control" value="{{ $class->meeting_link }}">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Update Class</button>
                <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection