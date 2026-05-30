@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Schedule New Class</h2>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.classes.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Student & Course *</label>
                        <select name="enrollment_id" class="form-control" required>
                            <option value="">Select</option>
                            @foreach($enrollments as $enrollment)
                                <option value="{{ $enrollment->id }}">
                                    {{ $enrollment->student->user->name }} - {{ $enrollment->course->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Date & Time *</label>
                        <input type="datetime-local" name="scheduled_at" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Platform *</label>
                        <select name="platform" class="form-control" required>
                            <option value="google_meet">Google Meet</option>
                            <option value="zoom">Zoom</option>
                            <option value="teams">Microsoft Teams</option>
                            <option value="whatsapp">WhatsApp</option>
                        </select>
                    </div>
                    <div class="col-md-8 mb-3">
                        <label>Meeting Link</label>
                        <input type="url" name="meeting_link" class="form-control" placeholder="https://meet.google.com/xxx or zoom link">
                        <small class="text-muted">Manually create meeting on platform and paste link here</small>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Schedule Class</button>
                <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection