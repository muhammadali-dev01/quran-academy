@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Flagged Conversations</h2>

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
                        <th>Flagged Text</th>
                        <th>Severity</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($flags as $flag)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $flag->transcript->classModel->enrollment->student->user->name ?? 'N/A' }}</td>
                        <td>{{ $flag->transcript->classModel->enrollment->course->title ?? 'N/A' }}</td>
                        <td>{{ Str::limit($flag->flagged_text, 50) }}</td>
                        <td>
                            <span class="badge bg-{{ $flag->severity == 'high' ? 'danger' : ($flag->severity == 'medium' ? 'warning' : 'info') }}">
                                {{ $flag->severity }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $flag->resolved ? 'success' : 'secondary' }}">
                                {{ $flag->resolved ? 'Resolved' : 'Pending' }}
                            </span>
                        </td>
                        <td>
                            @if(!$flag->resolved)
                                <form action="{{ route('admin.flags.resolve', $flag) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-success">Resolve</button>
                                </form>
                            @endif
                            <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#noteModal{{ $flag->id }}">
                                Note
                            </button>

                            <!-- Note Modal -->
                            <div class="modal fade" id="noteModal{{ $flag->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('admin.flags.note', $flag) }}" method="POST">
                                            @csrf
                                            <div class="modal-header">
                                                <h5>Add Admin Note</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><strong>Flagged Text:</strong> {{ $flag->flagged_text }}</p>
                                                <textarea name="admin_note" class="form-control" rows="3">{{ $flag->admin_note }}</textarea>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Save Note</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection