<?php
// File: app/Http/Controllers/FacultyController.php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Grade;
use App\Models\Faculty;
use Illuminate\Http\Request;

class FacultyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function requests()
    {
        // For simplicity, we'll show all pending requests
        // In a real system, you'd filter by faculty's assigned courses
        $pendingRequests = Enrollment::with(['user', 'courseSection.course', 'courseSection.faculty'])
            ->where('status', 'pending')
            ->get();

        return view('faculty.requests', compact('pendingRequests'));
    }

    public function approveRequest(Enrollment $enrollment)
    {
        $enrollment->update(['status' => 'approved']);
        return back()->with('success', 'Student request approved successfully!');
    }

    public function gradeStudents()
    {
        $approvedEnrollments = Enrollment::with(['user', 'courseSection.course', 'grade'])
            ->where('status', 'approved')
            ->get();

        return view('faculty.grade-students', compact('approvedEnrollments'));
    }

    public function submitGrade(Request $request)
    {
        $request->validate([
            'enrollment_id' => 'required|exists:enrollments,id',
            'grade' => 'required|numeric|min:0|max:100',
            'letter_grade' => 'required|string|max:2'
        ]);

        $enrollment = Enrollment::findOrFail($request->enrollment_id);
        
        Grade::updateOrCreate(
            ['enrollment_id' => $enrollment->id],
            [
                'grade' => $request->grade,
                'letter_grade' => $request->letter_grade
            ]
        );

        return back()->with('success', 'Grade submitted successfully!');
    }
}