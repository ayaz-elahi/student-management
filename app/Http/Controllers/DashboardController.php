<?php
// File: app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\CourseSection;
use App\Models\Classroom;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = auth()->user();
        
        if ($user->isAdmin()) {
            return view('admin.dashboard');
        } elseif ($user->isStudent()) {
            $enrollments = $user->enrollments()->with(['courseSection.course', 'courseSection.faculty', 'grade'])->get();
            return view('student.dashboard', compact('enrollments'));
        } else {
            // For faculty users
            return view('faculty.dashboard');
        }
        
        return redirect('/login');
    }

    public function freeClassrooms(Request $request)
    {
        $timeSlots = [
            'slot1' => '10:00 AM - 11:30 AM',
            'slot2' => '12:00 PM - 1:30 PM',
            'slot3' => '2:00 PM - 3:30 PM',
            'slot4' => '6:00 PM - 8:00 PM'
        ];

        $freeRooms = [];
        
        if ($request->has('time_slot')) {
            $occupiedRooms = CourseSection::where('time_slot', $request->time_slot)
                ->pluck('classroom_id');
            
            $freeRooms = Classroom::whereNotIn('id', $occupiedRooms)->get();
        }

        return view('student.free-classrooms', compact('timeSlots', 'freeRooms'));
    }
}