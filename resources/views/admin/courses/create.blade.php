@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Add New Course</h2>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.courses.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Title *</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Type *</label>
                        <select name="type" class="form-control" required>
                            <option value="">Select Type</option>
                            <option value="qaida">Noorani Qaida</option>
                            <option value="tajweed">Tajweed</option>
                            <option value="hifz">Hifz-ul-Quran</option>
                            <option value="tafseer">Tafseer</option>
                            <option value="arabic">Arabic Language</option>
                            <option value="islamic_studies">Islamic Studies</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Monthly Fee *</label>
                        <input type="number" name="fee_monthly" class="form-control" step="0.01" required>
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
                    <div class="col-md-6 mb-3">
                        <label>Teacher</label>
                        <select name="teacher_id" class="form-control">
                            <option value="">Select Teacher</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}">{{ $teacher->user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Save Course</button>
                <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection