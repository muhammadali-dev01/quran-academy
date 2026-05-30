<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Student Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h5>My Courses</h5>
                            <h2>{{ \App\Models\Enrollment::where('student_id', auth()->user()->student->id ?? 0)->where('status', 'active')->count() }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h5>Upcoming Classes</h5>
                            <h2>{{ \App\Models\ClassModel::whereHas('enrollment', function($q) { $q->where('student_id', auth()->user()->student->id ?? 0); })->where('scheduled_at', '>=', now())->count() }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <h5>Pending Fees</h5>
                            <h2>{{ \App\Models\Fee::where('student_id', auth()->user()->student->id ?? 0)->where('status', 'pending')->count() }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header"><strong>My Upcoming Classes</strong></div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr><th>Course</th><th>Date & Time</th><th>Platform</th><th>Join</th></tr>
                        </thead>
                        <tbody>
                            @php
                                $studentId = auth()->user()->student->id ?? 0;
                                $classes = \App\Models\ClassModel::with('enrollment.course')
                                    ->whereHas('enrollment', function($q) use ($studentId) {
                                        $q->where('student_id', $studentId);
                                    })->where('scheduled_at', '>=', now())->orderBy('scheduled_at')->take(10)->get();
                            @endphp
                            @foreach($classes as $class)
                            <tr>
                                <td>{{ $class->enrollment->course->title }}</td>
                                <td>{{ $class->scheduled_at->format('d M Y, h:i A') }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $class->platform)) }}</td>
                                <td>
                                    @if($class->meeting_link)
                                        <a href="{{ $class->meeting_link }}" target="_blank" class="btn btn-sm btn-success">Join</a>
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