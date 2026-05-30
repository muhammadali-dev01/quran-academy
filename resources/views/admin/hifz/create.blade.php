@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Add Hifz Log</h2>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.hifz.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Student *</label>
                        <select name="student_id" class="form-control" required>
                            <option value="">Select Student</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}">{{ $student->user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>Surah Number *</label>
                        <input type="number" name="surah_number" class="form-control" min="1" max="114" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>Surah Name *</label>
                        <input type="text" name="surah_name" class="form-control" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>Ayat From</label>
                        <input type="number" name="ayat_from" class="form-control">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>Ayat To</label>
                        <input type="number" name="ayat_to" class="form-control">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>Status *</label>
                        <select name="status" class="form-control" required>
                            <option value="in_progress">In Progress</option>
                            <option value="memorized">Memorized</option>
                            <option value="revised">Revised</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Save Log</button>
                <a href="{{ route('admin.hifz.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection