<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HifzLog;
use App\Models\Student;
use Illuminate\Http\Request;

class HifzController extends Controller
{
    public function index()
    {
        $logs = HifzLog::with('student.user')->latest()->get();
        return view('admin.hifz.index', compact('logs'));
    }

    public function create()
    {
        $students = Student::with('user')->get();
        return view('admin.hifz.create', compact('students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'surah_number' => 'required|integer|min:1|max:114',
            'surah_name' => 'required|string',
            'ayat_from' => 'nullable|integer',
            'ayat_to' => 'nullable|integer',
            'status' => 'required|in:in_progress,memorized,revised',
        ]);

        HifzLog::create([
            'student_id' => $request->student_id,
            'surah_number' => $request->surah_number,
            'surah_name' => $request->surah_name,
            'ayat_from' => $request->ayat_from,
            'ayat_to' => $request->ayat_to,
            'status' => $request->status,
            'completed_at' => $request->status == 'memorized' ? now() : null,
        ]);

        return redirect()->route('admin.hifz.index')->with('success', 'Hifz log added!');
    }
}