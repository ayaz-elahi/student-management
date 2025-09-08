<?php
// File: app/Http/Controllers/StudentController.php

namespace App\Http\Controllers;

use App\Models\CourseSection;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function requestCourse()
    {
        $user = auth()->user();
        
        // Get available sections based on student type
        $availableSections = CourseSection::with(['course', 'faculty'])
            ->whereHas('course', function($query) use ($user) {
                if ($user->student_type == 'master') {
                    $query->whereIn('level', ['undergraduate', 'master']);
                } else {
                    $query->where('level', 'undergraduate');
                }
            })
            ->whereDoesntHave('enrollments', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->get();

        return view('student.request-course', compact('availableSections'));
    }

    public function submitRequest(Request $request)
    {
        $request->validate([
            'course_section_id' => 'required|exists:course_sections,id'
        ]);

        $user = auth()->user();
        
        // Check if already enrolled
        $existing = Enrollment::where('user_id', $user->id)
            ->where('course_section_id', $request->course_section_id)
            ->first();

        if ($existing) {
            return back()->with('error', 'You have already requested this course.');
        }

        Enrollment::create([
            'user_id' => $user->id,
            'course_section_id' => $request->course_section_id,
            'status' => 'pending'
        ]);

        return redirect()->route('dashboard')->with('success', 'Course request submitted successfully!');
    }

    public function grades()
    {
        $user = auth()->user();
        $gradedEnrollments = $user->enrollments()
            ->with(['courseSection.course', 'grade'])
            ->whereHas('grade')
            ->get();

        return view('student.grades', compact('gradedEnrollments'));
    }
}