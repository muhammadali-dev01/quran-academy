<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::with(['student.user', 'course'])->latest()->get();
        return view('admin.enrollments.index', compact('enrollments'));
    }

    public function create()
    {
        $students = Student::with('user')->get();
        $courses = Course::where('status', 'active')->get();
        return view('admin.enrollments.create', compact('students', 'courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
        ]);

        Enrollment::create([
            'student_id' => $request->student_id,
            'course_id' => $request->course_id,
            'status' => 'active',
            'enrolled_at' => now(),
        ]);

        return redirect()->route('admin.enrollments.index')->with('success', 'Student enrolled successfully!');
    }

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->update(['status' => 'dropped', 'completed_at' => now()]);
        return redirect()->route('admin.enrollments.index')->with('success', 'Enrollment cancelled!');
    }
}