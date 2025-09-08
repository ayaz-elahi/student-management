@extends('layouts.app')

@section('title', 'Approve Student Requests')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Student Course Requests</h2>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Pending Requests</h5>
            </div>
            <div class="card-body">
                @if($pendingRequests->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Student Name</th>
                                    <th>Student ID</th>
                                    <th>Course</th>
                                    <th>Section</th>
                                    <th>Faculty</th>
                                    <th>Request Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendingRequests as $request)
                                <tr>
                                    <td>{{ $request->user->name }}</td>
                                    <td>{{ $request->user->student_id }}</td>
                                    <td>{{ $request->courseSection->course->course_code }} - {{ $request->courseSection->course->course_name }}</td>
                                    <td>{{ $request->courseSection->section_name }}</td>
                                    <td>{{ $request->courseSection->faculty->name }}</td>
                                    <td>{{ $request->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('faculty.approve.request', $request->id) }}" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success" 
                                                    onclick="return confirm('Are you sure you want to approve this request?')">
                                                Approve
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">No pending requests found.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
