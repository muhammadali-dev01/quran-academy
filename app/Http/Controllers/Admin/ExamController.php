<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Course;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function index()
    {
        $exams = Exam::with('course')->latest()->get();
        return view('admin.exams.index', compact('exams'));
    }

    public function create()
    {
        $courses = Course::all();
        return view('admin.exams.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'type' => 'required|in:mcq,short_answer,practical',
            'total_marks' => 'required|integer|min:1',
            'passing_marks' => 'required|integer|min:1',
            'scheduled_at' => 'nullable|date',
        ]);

        Exam::create($request->all() + ['status' => 'published']);

        return redirect()->route('admin.exams.index')->with('success', 'Exam created!');
    }

    public function destroy(Exam $exam)
    {
        $exam->delete();
        return back()->with('success', 'Exam deleted!');
    }
}