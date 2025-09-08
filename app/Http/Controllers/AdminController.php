<?php
// File: app/Http/Controllers/AdminController.php

namespace App\Http\Controllers;

use App\Models\Faculty;
use App\Models\Course;
use App\Models\CourseSection;
use App\Models\Classroom;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    // Faculty Management
    public function faculties()
    {
        $faculties = Faculty::all();
        return view('admin.faculties', compact('faculties'));
    }

    public function storeFaculty(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:faculties',
            'department' => 'required|string|max:255'
        ]);

        Faculty::create($request->all());
        return back()->with('success', 'Faculty added successfully!');
    }

    public function destroyFaculty(Faculty $faculty)
    {
        $faculty->delete();
        return back()->with('success', 'Faculty removed successfully!');
    }

    // Course Management
    public function courses()
    {
        $courses = Course::with('sections.faculty', 'sections.classroom')->get();
        $faculties = Faculty::all();
        $classrooms = Classroom::all();
        
        return view('admin.courses', compact('courses', 'faculties', 'classrooms'));
    }

    public function storeCourse(Request $request)
    {
        $request->validate([
            'course_code' => 'required|unique:courses',
            'course_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'credits' => 'required|integer|min:1|max:6',
            'level' => 'required|in:undergraduate,master',
            'sections' => 'required|array|min:1',
            'sections.*.section_name' => 'required|string',
            'sections.*.faculty_id' => 'required|exists:faculties,id',
            'sections.*.classroom_id' => 'required|exists:classrooms,id',
            'sections.*.time_slot' => 'required|in:slot1,slot2,slot3,slot4',
            'sections.*.days' => 'required|array|min:2|max:2'
        ]);

        $course = Course::create([
            'course_code' => $request->course_code,
            'course_name' => $request->course_name,
            'description' => $request->description,
            'credits' => $request->credits,
            'level' => $request->level
        ]);

        foreach ($request->sections as $sectionData) {
            CourseSection::create([
                'course_id' => $course->id,
                'section_name' => $sectionData['section_name'],
                'faculty_id' => $sectionData['faculty_id'],
                'classroom_id' => $sectionData['classroom_id'],
                'time_slot' => $sectionData['time_slot'],
                'days' => $sectionData['days']
            ]);
        }

        return back()->with('success', 'Course and sections added successfully!');
    }

    // Classroom Management
    public function classrooms()
    {
        $classrooms = Classroom::all();
        return view('admin.classrooms', compact('classrooms'));
    }

    public function storeClassroom(Request $request)
    {
        $request->validate([
            'room_number' => 'required|unique:classrooms',
            'building' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1'
        ]);

        Classroom::create($request->all());
        return back()->with('success', 'Classroom added successfully!');
    }

    // Student Management
    public function students()
    {
        $students = User::where('role', 'student')->get();
        return view('admin.students', compact('students'));
    }

    public function destroyStudent(User $student)
    {
        if ($student->role !== 'student') {
            return back()->with('error', 'Invalid action.');
        }
        
        $student->delete();
        return back()->with('success', 'Student removed successfully!');
    }
}