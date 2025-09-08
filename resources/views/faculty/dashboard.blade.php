@extends('layouts.app')

@section('title', 'Faculty Dashboard')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Faculty Dashboard</h2>
        <p class="text-muted">Manage course enrollments and student grades</p>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card dashboard-card">
            <div class="card-body text-center">
                <h5 class="card-title">Approve Requests</h5>
                <p class="card-text">Review and approve student course enrollment requests</p>
                <a href="{{ route('faculty.requests') }}" class="btn btn-primary">View Requests</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card dashboard-card">
            <div class="card-body text-center">
                <h5 class="card-title">Grade Students</h5>
                <p class="card-text">Grade students enrolled in your courses</p>
                <a href="{{ route('faculty.grade.students') }}" class="btn btn-success">Grade Students</a>
            </div>
        </div>
    </div>
</div>
@endsection