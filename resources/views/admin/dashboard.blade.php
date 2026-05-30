@extends('layouts.admin')

@section('content')
<div>
    <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">Admin Dashboard</h2>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-5 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Students</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ \App\Models\Student::count() }}</p>
                </div>
                <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-graduate text-blue-600 dark:text-blue-400"></i>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-5 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Teachers</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ \App\Models\Teacher::count() }}</p>
                </div>
                <div class="w-10 h-10 bg-emerald-100 dark:bg-emerald-900 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chalkboard-teacher text-emerald-600 dark:text-emerald-400"></i>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-5 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Active Courses</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ \App\Models\Course::where('status', 'active')->count() }}</p>
                </div>
                <div class="w-10 h-10 bg-amber-100 dark:bg-amber-900 rounded-lg flex items-center justify-center">
                    <i class="fas fa-book text-amber-600 dark:text-amber-400"></i>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-5 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Pending Fees</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ \App\Models\Fee::where('status', 'pending')->count() }}</p>
                </div>
                <div class="w-10 h-10 bg-red-100 dark:bg-red-900 rounded-lg flex items-center justify-center">
                    <i class="fas fa-money-bill-wave text-red-600 dark:text-red-400"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Second Row -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-5 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Unresolved Flags</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ \App\Models\Flag::where('resolved', false)->count() }}</p>
                </div>
                <div class="w-10 h-10 bg-purple-100 dark:bg-purple-900 rounded-lg flex items-center justify-center">
                    <i class="fas fa-flag text-purple-600 dark:text-purple-400"></i>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-5 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Today's Classes</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ \App\Models\ClassModel::whereDate('scheduled_at', today())->count() }}</p>
                </div>
                <div class="w-10 h-10 bg-cyan-100 dark:bg-cyan-900 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar-alt text-cyan-600 dark:text-cyan-400"></i>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-5 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Active Enrollments</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ \App\Models\Enrollment::where('status', 'active')->count() }}</p>
                </div>
                <div class="w-10 h-10 bg-indigo-100 dark:bg-indigo-900 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-plus text-indigo-600 dark:text-indigo-400"></i>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-5 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Revenue</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-white">${{ number_format(\App\Models\Payment::sum('amount'), 0) }}</p>
                </div>
                <div class="w-10 h-10 bg-green-100 dark:bg-green-900 rounded-lg flex items-center justify-center">
                    <i class="fas fa-dollar-sign text-green-600 dark:text-green-400"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts & Tables Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Students -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="font-semibold text-gray-800 dark:text-white">Recent Students</h3>
            </div>
            <div class="p-5">
                <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach(\App\Models\Student::with('user')->latest()->take(5)->get() as $student)
                        <li class="flex justify-between items-center py-2">
                            <span class="text-sm text-gray-700 dark:text-gray-300">{{ $student->user->name }}</span>
                            <span class="text-xs text-gray-400 dark:text-gray-500">{{ $student->created_at->format('d M Y') }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- Upcoming Classes -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="font-semibold text-gray-800 dark:text-white">Upcoming Classes</h3>
            </div>
            <div class="p-5">
                <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach(\App\Models\ClassModel::with(['enrollment.student.user', 'enrollment.course'])->where('scheduled_at', '>=', now())->orderBy('scheduled_at')->take(5)->get() as $class)
                        <li class="flex justify-between items-center py-2">
                            <div>
                                <span class="text-sm text-gray-700 dark:text-gray-300">{{ $class->enrollment->student->user->name }}</span>
                                <span class="text-xs text-gray-400 dark:text-gray-500 ml-2">- {{ $class->enrollment->course->title }}</span>
                            </div>
                            <span class="text-xs text-gray-400 dark:text-gray-500">{{ $class->scheduled_at->format('d M, h:i A') }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection