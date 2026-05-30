<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Teacher Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card bg-primary text-black">
                        <div class="card-body">
                            <h5>My Students</h5>
                            <h2>{{ \App\Models\Enrollment::whereHas('course', function($q) { $q->where('teacher_id', auth()->user()->teacher->id ?? 0); })->where('status', 'active')->count() }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-success text-black">
                        <div class="card-body">
                            <h5>Today's Classes</h5>
                            <h2>{{ \App\Models\ClassModel::whereHas('enrollment.course', function($q) { $q->where('teacher_id', auth()->user()->teacher->id ?? 0); })->whereDate('scheduled_at', today())->count() }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-warning text-black">
                        <div class="card-body">
                            <h5>Pending Reviews</h5>
                            <h2>0</h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><strong>My Upcoming Classes</strong></div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Course</th>
                                <th>Date & Time</th>
                                <th>Platform</th>
                                <th>Join</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $teacherId = auth()->user()->teacher->id ?? 0;
                                $classes = \App\Models\ClassModel::with(['enrollment.student.user', 'enrollment.course'])
                                    ->whereHas('enrollment.course', function($q) use ($teacherId) {
                                        $q->where('teacher_id', $teacherId);
                                    })
                                    ->where('scheduled_at', '>=', now())
                                    ->orderBy('scheduled_at')
                                    ->take(10)
                                    ->get();
                            @endphp
                            @foreach($classes as $class)
                            <tr>
                                <td>{{ $class->enrollment->student->user->name }}</td>
                                <td>{{ $class->enrollment->course->title }}</td>
                                <td>{{ $class->scheduled_at->format('d M Y, h:i A') }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $class->platform)) }}</td>
                                <td>
                                    @if($class->meeting_link)
                                        <a href="{{ $class->meeting_link }}" target="_blank" class="btn btn-sm btn-success">Join</a>
                                    @else
                                        <span class="text-muted">No link</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>