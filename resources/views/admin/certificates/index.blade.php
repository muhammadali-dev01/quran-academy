@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Certificates</h2>
        <a href="{{ route('admin.certificates.create') }}" class="btn btn-primary">
            <i class="bi bi-plus"></i> Issue Certificate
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
                        <th>Certificate #</th>
                        <th>Student</th>
                        <th>Course</th>
                        <th>Issued By</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($certificates as $cert)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $cert->certificate_number }}</td>
                        <td>{{ $cert->student->user->name }}</td>
                        <td>{{ $cert->course->title }}</td>
                        <td>{{ $cert->issuer->name }}</td>
                        <td>{{ $cert->issued_at->format('d M Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection