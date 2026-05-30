<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Flag;
use Illuminate\Http\Request;

class FlagController extends Controller
{
    public function index()
    {
        $flags = Flag::with(['transcript.classModel.enrollment.student.user', 'transcript.classModel.enrollment.course'])
                    ->latest()
                    ->get();
        return view('admin.flags.index', compact('flags'));
    }

    public function resolve(Flag $flag)
    {
        $flag->update([
            'resolved' => true,
            'resolved_by' => auth()->id(),
            'resolved_at' => now(),
        ]);

        return back()->with('success', 'Flag resolved!');
    }

    public function addNote(Request $request, Flag $flag)
    {
        $request->validate(['admin_note' => 'required|string']);
        
        $flag->update(['admin_note' => $request->admin_note]);

        return back()->with('success', 'Note added!');
    }
}