@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Fee Management</h2>
        <div>
            <form action="{{ route('admin.fees.auto-generate') }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-info" onclick="return confirm('Generate monthly fees for all active enrollments?')">
                    <i class="bi bi-arrow-repeat"></i> Auto Generate
                </button>
            </form>
            <a href="{{ route('admin.fees.create') }}" class="btn btn-primary">
                <i class="bi bi-plus"></i> Add Fee
            </a>
        </div>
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
                        <th>Course</th>
                        <th>Amount</th>
                        <th>Discount</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($fees as $fee)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $fee->student->user->name }}</td>
                        <td>{{ $fee->course->title }}</td>
                        <td>{{ $fee->amount }} {{ $fee->currency }}</td>
                        <td>{{ $fee->discount }} {{ $fee->currency }}</td>
                        <td>{{ $fee->due_date->format('d M Y') }}</td>
                        <td>
                            <span class="badge bg-{{ $fee->status == 'paid' ? 'success' : ($fee->status == 'overdue' ? 'danger' : 'warning') }}">
                                {{ $fee->status }}
                            </span>
                        </td>
                        <td>
                            @if($fee->status != 'paid')
                                <form action="{{ route('admin.fees.mark-paid', $fee) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-success" onclick="return confirm('Mark as paid?')">
                                        <i class="bi bi-check-circle"></i> Paid
                                    </button>
                                </form>
                            @endif
                            <form action="{{ route('admin.fees.destroy', $fee) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this fee?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection