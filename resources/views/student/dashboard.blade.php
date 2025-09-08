@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Welcome, {{ auth()->user()->name }}</h2>
        <p class="text-muted">Student ID: {{ auth()->user()->student_id }} | Type: {{ ucfirst(auth()->user()->student_type) }}</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card dashboard-card">
            <div class="card-body text-center">
                <h5 class="card-title">Request Course</h5>
                <p class="card-text">Request to enroll in available courses</p>
                <a href="{{ route('student.request.course') }}" class="btn btn-primary">Request Course</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card dashboard-card">
            <div class="card-body text-center">
                <h5 class="card-title">View Grades</h5>
                <p class="card-text">Check your grades for completed courses</p>
                <a href="{{ route('student.grades') }}" class="btn btn-success">View Grades</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card dashboard-card">
            <div class="card-body text-center">
                <h5 class="card-title">Free Classrooms</h5>
                <p class="card-text">Find available classrooms by time slot</p>
                <a href="{{ route('free.classrooms') }}" class="btn btn-info">Find Rooms</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>My Enrolled Courses</h5>
            </div>
            <div class="card-body">
                @if($enrollments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Course Code</th>
                                    <th>Course Name</th>
                                    <th>Section</th>
                                    <th>Faculty</th>
                                    <th>Status</th>
                                    <th>Grade</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($enrollments as $enrollment)
                                <tr>
                                    <td>{{ $enrollment->courseSection->course->course_code }}</td>
                                    <td>{{ $enrollment->courseSection->course->course_name }}</td>
                                    <td>{{ $enrollment->courseSection->section_name }}</td>
                                    <td>{{ $enrollment->courseSection->faculty->name }}</td>
                                    <td>
                                        <span class="badge 
                                            @if($enrollment->status == 'approved') bg-success
                                            @elseif($enrollment->status == 'pending') bg-warning
                                            @else bg-danger @endif">
                                            {{ ucfirst($enrollment->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($enrollment->grade)
                                            {{ $enrollment->grade->letter_grade }} ({{ $enrollment->grade->grade }})
                                        @else
                                            <span class="text-muted">Not graded</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">You are not enrolled in any courses yet.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection