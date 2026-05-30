<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Result;
use App\Models\Exam;
use App\Models\Student;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    public function index()
    {
        $results = Result::with(['exam.course', 'student.user'])->latest()->get();
        return view('admin.results.index', compact('results'));
    }

    public function create()
    {
        $exams = Exam::with('course')->where('status', 'published')->get();
        $students = Student::with('user')->get();
        return view('admin.results.create', compact('exams', 'students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'student_id' => 'required|exists:students,id',
            'marks_obtained' => 'required|integer|min:0',
            'teacher_remarks' => 'nullable|string',
        ]);

        $exam = Exam::find($request->exam_id);
        $percentage = ($request->marks_obtained / $exam->total_marks) * 100;

        if ($percentage >= 90) $grade = 'A+';
        elseif ($percentage >= 80) $grade = 'A';
        elseif ($percentage >= 70) $grade = 'B';
        elseif ($percentage >= 60) $grade = 'C';
        else $grade = 'F';

        Result::create([
            'exam_id' => $request->exam_id,
            'student_id' => $request->student_id,
            'marks_obtained' => $request->marks_obtained,
            'percentage' => round($percentage, 2),
            'grade' => $grade,
            'teacher_remarks' => $request->teacher_remarks,
        ]);

        return redirect()->route('admin.results.index')->with('success', 'Result added!');
    }

    public function destroy(Result $result)
    {
        $result->delete();
        return back()->with('success', 'Result deleted!');
    }
}