@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Edit Course</h2>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.courses.update', $course) }}" method="POST">
                @csrf @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Title *</label>
                        <input type="text" name="title" class="form-control" value="{{ $course->title }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Type *</label>
                        <select name="type" class="form-control" required>
                            <option value="qaida" {{ $course->type == 'qaida' ? 'selected' : '' }}>Noorani Qaida</option>
                            <option value="tajweed" {{ $course->type == 'tajweed' ? 'selected' : '' }}>Tajweed</option>
                            <option value="hifz" {{ $course->type == 'hifz' ? 'selected' : '' }}>Hifz-ul-Quran</option>
                            <option value="tafseer" {{ $course->type == 'tafseer' ? 'selected' : '' }}>Tafseer</option>
                            <option value="arabic" {{ $course->type == 'arabic' ? 'selected' : '' }}>Arabic Language</option>
                            <option value="islamic_studies" {{ $course->type == 'islamic_studies' ? 'selected' : '' }}>Islamic Studies</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Monthly Fee *</label>
                        <input type="number" name="fee_monthly" class="form-control" step="0.01" value="{{ $course->fee_monthly }}" required>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label>Currency *</label>
                        <select name="currency" class="form-control" required>
                            <option value="USD" {{ $course->currency == 'USD' ? 'selected' : '' }}>USD</option>
                            <option value="PKR" {{ $course->currency == 'PKR' ? 'selected' : '' }}>PKR</option>
                            <option value="GBP" {{ $course->currency == 'GBP' ? 'selected' : '' }}>GBP</option>
                            <option value="EUR" {{ $course->currency == 'EUR' ? 'selected' : '' }}>EUR</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Teacher</label>
                        <select name="teacher_id" class="form-control">
                            <option value="">Select Teacher</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}" {{ $course->teacher_id == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ $course->description }}</textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Update Course</button>
                <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection