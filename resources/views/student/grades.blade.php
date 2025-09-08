@extends('layouts.app')

@section('title', 'My Grades')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>My Grades</h5>
            </div>
            <div class="card-body">
                @if($gradedEnrollments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Course Code</th>
                                    <th>Course Name</th>
                                    <th>Section</th>
                                    <th>Credits</th>
                                    <th>Numerical Grade</th>
                                    <th>Letter Grade</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($gradedEnrollments as $enrollment)
                                <tr>
                                    <td>{{ $enrollment->courseSection->course->course_code }}</td>
                                    <td>{{ $enrollment->courseSection->course->course_name }}</td>
                                    <td>{{ $enrollment->courseSection->section_name }}</td>
                                    <td>{{ $enrollment->courseSection->course->credits }}</td>
                                    <td>{{ $enrollment->grade->grade }}</td>
                                    <td>
                                        <span class="badge bg-primary">{{ $enrollment->grade->letter_grade }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">No grades available yet.</p>
                @endif
                
                <div class="mt-3">
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection