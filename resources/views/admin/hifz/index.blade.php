@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Hifz Tracker</h2>
        <a href="{{ route('admin.hifz.create') }}" class="btn btn-primary">
            <i class="bi bi-plus"></i> Add Hifz Log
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
                        <th>Surah</th>
                        <th>Ayat</th>
                        <th>Status</th>
                        <th>Completed</th>
                        <th>Revised</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $log)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $log->student->user->name }}</td>
                        <td>{{ $log->surah_number }}. {{ $log->surah_name }}</td>
                        <td>{{ $log->ayat_from }} - {{ $log->ayat_to }}</td>
                        <td>
                            <span class="badge bg-{{ $log->status == 'memorized' ? 'success' : ($log->status == 'revised' ? 'info' : 'warning') }}">
                                {{ str_replace('_', ' ', $log->status) }}
                            </span>
                        </td>
                        <td>{{ $log->completed_at ? $log->completed_at->format('d M Y') : '-' }}</td>
                        <td>{{ $log->last_revised_at ? $log->last_revised_at->format('d M Y') : '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection