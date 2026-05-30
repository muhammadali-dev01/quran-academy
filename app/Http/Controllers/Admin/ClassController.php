<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index()
    {
        $classes = ClassModel::with(['enrollment.student.user', 'enrollment.course'])
                    ->latest('scheduled_at')
                    ->get();
        return view('admin.classes.index', compact('classes'));
    }

    public function create()
    {
        $enrollments = Enrollment::with(['student.user', 'course'])
                        ->where('status', 'active')
                        ->get();
        return view('admin.classes.create', compact('enrollments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'enrollment_id' => 'required|exists:enrollments,id',
            'scheduled_at' => 'required|date',
            'platform' => 'required|in:google_meet,zoom,teams,whatsapp',
            'meeting_link' => 'nullable|url',
        ]);

        ClassModel::create([
            'enrollment_id' => $request->enrollment_id,
            'scheduled_at' => $request->scheduled_at,
            'platform' => $request->platform,
            'meeting_link' => $request->meeting_link,
            'status' => 'scheduled',
        ]);

        return redirect()->route('admin.classes.index')->with('success', 'Class scheduled successfully!');
    }

    public function edit(ClassModel $class)
    {
        $enrollments = Enrollment::with(['student.user', 'course'])
                        ->where('status', 'active')
                        ->get();
        return view('admin.classes.edit', compact('class', 'enrollments'));
    }

    public function update(Request $request, ClassModel $class)
    {
        $request->validate([
            'enrollment_id' => 'required|exists:enrollments,id',
            'scheduled_at' => 'required|date',
            'platform' => 'required|in:google_meet,zoom,teams,whatsapp',
            'meeting_link' => 'nullable|url',
        ]);

        $class->update([
            'enrollment_id' => $request->enrollment_id,
            'scheduled_at' => $request->scheduled_at,
            'platform' => $request->platform,
            'meeting_link' => $request->meeting_link,
        ]);

        return redirect()->route('admin.classes.index')->with('success', 'Class updated successfully!');
    }

    public function destroy(ClassModel $class)
    {
        $class->delete();
        return redirect()->route('admin.classes.index')->with('success', 'Class deleted!');
    }
}