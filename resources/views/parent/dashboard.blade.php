<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Parent Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            
            <h4>My Children</h4>
            <div class="row">
                @php
                    $children = \App\Models\Student::where('parent_id', auth()->id())->with('user')->get();
                @endphp
                @foreach($children as $child)
                <div class="col-md-6 mb-3">
                    <div class="card">
                        <div class="card-header"><strong>{{ $child->user->name }}</strong></div>
                        <div class="card-body">
                            <p>Courses: {{ $child->enrollments->where('status', 'active')->count() }}</p>
                            <p>Upcoming Classes: {{ \App\Models\ClassModel::whereHas('enrollment', function($q) use ($child) { $q->where('student_id', $child->id); })->where('scheduled_at', '>=', now())->count() }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

        </div>
    </div>
</x-app-layout>