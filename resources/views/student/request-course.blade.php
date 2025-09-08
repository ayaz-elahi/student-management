@extends('layouts.app')

@section('title', 'Request Course')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Request Course Enrollment</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('student.request.course') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="course_section_id" class="form-label">Select Course Section</label>
                        <select class="form-control @error('course_section_id') is-invalid @enderror" 
                                id="course_section_id" name="course_section_id" required>
                            <option value="">Choose a course section...</option>
                            @foreach($availableSections as $section)
                                <option value="{{ $section->id }}">
                                    {{ $section->course->course_code }} - {{ $section->course->course_name }} 
                                    (Section {{ $section->section_name }}) - {{ $section->time_slot_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('course_section_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
                        <button type="submit" class="btn btn-primary">Submit Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection