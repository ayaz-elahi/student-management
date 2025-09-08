@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Admin Dashboard</h2>
        <p class="text-muted">Manage the student management system</p>
    </div>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="card dashboard-card">
            <div class="card-body text-center">
                <h5 class="card-title">Manage Faculties</h5>
                <p class="card-text">Add, view, or remove faculty members</p>
                <a href="{{ route('admin.faculties') }}" class="btn btn-primary">Manage Faculties</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card dashboard-card">
            <div class="card-body text-center">
                <h5 class="card-title">Manage Courses</h5>
                <p class="card-text">Add courses and sections</p>
                <a href="{{ route('admin.courses') }}" class="btn btn-success">Manage Courses</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card dashboard-card">
            <div class="card-body text-center">
                <h5 class="card-title">Manage Classrooms</h5>
                <p class="card-text">Add and view classrooms</p>
                <a href="{{ route('admin.classrooms') }}" class="btn btn-info">Manage Classrooms</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card dashboard-card">
            <div class="card-body text-center">
                <h5 class="card-title">Manage Students</h5>
                <p class="card-text">View and remove students</p>
                <a href="{{ route('admin.students') }}" class="btn btn-warning">Manage Students</a>
            </div>
        </div>
    </div>
</div>
@endsection