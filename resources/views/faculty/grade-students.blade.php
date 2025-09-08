@extends('layouts.app')

@section('title', 'Grade Students')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Grade Students</h2>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Approved Students</h5>
            </div>
            <div class="card-body">
                @if($approvedEnrollments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Student Name</th>
                                    <th>Student ID</th>
                                    <th>Course</th>
                                    <th>Section</th>
                                    <th>Current Grade</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($approvedEnrollments as $enrollment)
                                <tr>
                                    <td>{{ $enrollment->user->name }}</td>
                                    <td>{{ $enrollment->user->student_id }}</td>
                                    <td>{{ $enrollment->courseSection->course->course_code }} - {{ $enrollment->courseSection->course->course_name }}</td>
                                    <td>{{ $enrollment->courseSection->section_name }}</td>
                                    <td>
                                        @if($enrollment->grade)
                                            {{ $enrollment->grade->letter_grade }} ({{ $enrollment->grade->grade }})
                                        @else
                                            <span class="text-muted">Not graded</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-primary" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#gradeModal{{ $enrollment->id }}">
                                            {{ $enrollment->grade ? 'Update Grade' : 'Add Grade' }}
                                        </button>

                                        <!-- Grade Modal -->
                                        <div class="modal fade" id="gradeModal{{ $enrollment->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Grade Student</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form method="POST" action="{{ route('faculty.submit.grade') }}">
                                                        @csrf
                                                        <input type="hidden" name="enrollment_id" value="{{ $enrollment->id }}">
                                                        
                                                        <div class="modal-body">
                                                            <p><strong>Student:</strong> {{ $enrollment->user->name }}</p>
                                                            <p><strong>Course:</strong> {{ $enrollment->courseSection->course->course_code }}</p>
                                                            
                                                            <div class="mb-3">
                                                                <label for="grade{{ $enrollment->id }}" class="form-label">Numerical Grade (0-100)</label>
                                                                <input type="number" class="form-control" 
                                                                       id="grade{{ $enrollment->id }}" name="grade" 
                                                                       min="0" max="100" step="0.01" 
                                                                       value="{{ $enrollment->grade ? $enrollment->grade->grade : '' }}" required>
                                                            </div>

                                                            <div class="mb-3">
                                                                <label for="letter_grade{{ $enrollment->id }}" class="form-label">Letter Grade</label>
                                                                <select class="form-control" id="letter_grade{{ $enrollment->id }}" name="letter_grade" required>
                                                                    <option value="">Select Letter Grade</option>
                                                                    <option value="A+" {{ $enrollment->grade && $enrollment->grade->letter_grade == 'A+' ? 'selected' : '' }}>A+</option>
                                                                    <option value="A" {{ $enrollment->grade && $enrollment->grade->letter_grade == 'A' ? 'selected' : '' }}>A</option>
                                                                    <option value="A-" {{ $enrollment->grade && $enrollment->grade->letter_grade == 'A-' ? 'selected' : '' }}>A-</option>
                                                                    <option value="B+" {{ $enrollment->grade && $enrollment->grade->letter_grade == 'B+' ? 'selected' : '' }}>B+</option>
                                                                    <option value="B" {{ $enrollment->grade && $enrollment->grade->letter_grade == 'B' ? 'selected' : '' }}>B</option>
                                                                    <option value="B-" {{ $enrollment->grade && $enrollment->grade->letter_grade == 'B-' ? 'selected' : '' }}>B-</option>
                                                                    <option value="C+" {{ $enrollment->grade && $enrollment->grade->letter_grade == 'C+' ? 'selected' : '' }}>C+</option>
                                                                    <option value="C" {{ $enrollment->grade && $enrollment->grade->letter_grade == 'C' ? 'selected' : '' }}>C</option>
                                                                    <option value="D" {{ $enrollment->grade && $enrollment->grade->letter_grade == 'D' ? 'selected' : '' }}>D</option>
                                                                    <option value="F" {{ $enrollment->grade && $enrollment->grade->letter_grade == 'F' ? 'selected' : '' }}>F</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-primary">Save Grade</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">No approved enrollments found.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection