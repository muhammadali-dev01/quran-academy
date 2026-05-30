<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fee;
use App\Models\Payment;
use App\Models\Student;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class FeeController extends Controller
{
    public function index()
    {
        $fees = Fee::with(['student.user', 'course'])->latest()->get();
        return view('admin.fees.index', compact('fees'));
    }

    public function create()
    {
        $students = Student::with('user')->get();
        $courses = Course::all();
        return view('admin.fees.create', compact('students', 'courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'required|date',
            'currency' => 'required|string|max:3',
        ]);

        Fee::create([
            'student_id' => $request->student_id,
            'course_id' => $request->course_id,
            'amount' => $request->amount,
            'discount' => $request->discount ?? 0,
            'currency' => $request->currency,
            'due_date' => $request->due_date,
            'status' => 'pending',
        ]);

        return redirect()->route('admin.fees.index')->with('success', 'Fee created successfully!');
    }

    public function markPaid(Fee $fee)
    {
        $fee->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        Payment::create([
            'fee_id' => $fee->id,
            'gateway' => 'manual',
            'transaction_id' => 'MANUAL-' . time(),
            'amount' => $fee->amount - $fee->discount,
            'currency' => $fee->currency,
            'status' => 'success',
        ]);

        return back()->with('success', 'Fee marked as paid!');
    }

    public function destroy(Fee $fee)
    {
        $fee->delete();
        return redirect()->route('admin.fees.index')->with('success', 'Fee deleted!');
    }

    public function autoGenerate()
    {
        $enrollments = Enrollment::with('course')->where('status', 'active')->get();

        foreach ($enrollments as $enrollment) {
            Fee::create([
                'student_id' => $enrollment->student_id,
                'course_id' => $enrollment->course_id,
                'amount' => $enrollment->course->fee_monthly,
                'currency' => $enrollment->course->currency,
                'due_date' => now()->addMonth(),
                'status' => 'pending',
            ]);
        }

        return back()->with('success', 'Monthly fees generated for all active enrollments!');
    }
}