<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function index()
    {
        $certificates = Certificate::with(['student.user', 'course', 'issuer'])->latest()->get();
        return view('admin.certificates.index', compact('certificates'));
    }

    public function create()
    {
        $students = Student::with('user')->get();
        $courses = Course::all();
        return view('admin.certificates.create', compact('students', 'courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
        ]);

        Certificate::create([
            'student_id' => $request->student_id,
            'course_id' => $request->course_id,
            'certificate_number' => 'CERT-' . strtoupper(uniqid()),
            'pdf_path' => 'certificates/demo.pdf',
            'issued_by' => auth()->id(),
            'issued_at' => now(),
        ]);

        return redirect()->route('admin.certificates.index')->with('success', 'Certificate issued!');
    }
}