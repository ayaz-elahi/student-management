@extends('layouts.app')

@section('title', 'Manage Courses')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Manage Courses</h2>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</div>

<!-- Add Course Form -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Add New Course with Sections</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.courses') }}">
                    @csrf
                    
                    <!-- Course Information -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="course_code" class="form-label">Course Code</label>
                                <input type="text" class="form-control @error('course_code') is-invalid @enderror" 
                                       id="course_code" name="course_code" value="{{ old('course_code') }}" required>
                                @error('course_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="course_name" class="form-label">Course Name</label>
                                <input type="text" class="form-control @error('course_name') is-invalid @enderror" 
                                       id="course_name" name="course_name" value="{{ old('course_name') }}" required>
                                @error('course_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="credits" class="form-label">Credits</label>
                                <input type="number" class="form-control @error('credits') is-invalid @enderror" 
                                       id="credits" name="credits" value="{{ old('credits') }}" min="1" max="6" required>
                                @error('credits')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="level" class="form-label">Level</label>
                                <select class="form-control @error('level') is-invalid @enderror" 
                                        id="level" name="level" required>
                                    <option value="">Select Level</option>
                                    <option value="undergraduate" {{ old('level') == 'undergraduate' ? 'selected' : '' }}>
                                        Undergraduate
                                    </option>
                                    <option value="master" {{ old('level') == 'master' ? 'selected' : '' }}>
                                        Master
                                    </option>
                                </select>
                                @error('level')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="1">{{ old('description') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Sections -->
                    <hr>
                    <h6>Course Sections (Add 2 sections)</h6>
                    
                    <!-- Section 1 -->
                    <div class="border p-3 mb-3 rounded">
                        <h6 class="text-primary">Section 1</h6>
                        <div class="row">
                            <div class="col-md-3">
                                <label class="form-label">Section Name</label>
                                <input type="text" class="form-control" name="sections[0][section_name]" 
                                       placeholder="A" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Faculty</label>
                                <select class="form-control" name="sections[0][faculty_id]" required>
                                    <option value="">Select Faculty</option>
                                    @foreach($faculties as $faculty)
                                        <option value="{{ $faculty->id }}">{{ $faculty->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Classroom</label>
                                <select class="form-control" name="sections[0][classroom_id]" required>
                                    <option value="">Select Classroom</option>
                                    @foreach($classrooms as $classroom)
                                        <option value="{{ $classroom->id }}">
                                            {{ $classroom->room_number }} ({{ $classroom->building }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Time Slot</label>
                                <select class="form-control" name="sections[0][time_slot]" required>
                                    <option value="">Select Time</option>
                                    <option value="slot1">10:00 AM - 11:30 AM</option>
                                    <option value="slot2">12:00 PM - 1:30 PM</option>
                                    <option value="slot3">2:00 PM - 3:30 PM</option>
                                    <option value="slot4">6:00 PM - 8:00 PM</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-12">
                                <label class="form-label">Days (Select exactly 2 days)</label>
                                <div class="d-flex flex-wrap">
                                    <div class="form-check me-3">
                                        <input class="form-check-input" type="checkbox" name="sections[0][days][]" value="Monday" id="s0mon">
                                        <label class="form-check-label" for="s0mon">Mon</label>
                                    </div>
                                    <div class="form-check me-3">
                                        <input class="form-check-input" type="checkbox" name="sections[0][days][]" value="Tuesday" id="s0tue">
                                        <label class="form-check-label" for="s0tue">Tue</label>
                                    </div>
                                    <div class="form-check me-3">
                                        <input class="form-check-input" type="checkbox" name="sections[0][days][]" value="Wednesday" id="s0wed">
                                        <label class="form-check-label" for="s0wed">Wed</label>
                                    </div>
                                    <div class="form-check me-3">
                                        <input class="form-check-input" type="checkbox" name="sections[0][days][]" value="Thursday" id="s0thu">
                                        <label class="form-check-label" for="s0thu">Thu</label>
                                    </div>
                                    <div class="form-check me-3">
                                        <input class="form-check-input" type="checkbox" name="sections[0][days][]" value="Friday" id="s0fri">
                                        <label class="form-check-label" for="s0fri">Fri</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="sections[0][days][]" value="Saturday" id="s0sat">
                                        <label class="form-check-label" for="s0sat">Sat</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2 -->
                    <div class="border p-3 mb-3 rounded">
                        <h6 class="text-primary">Section 2</h6>
                        <div class="row">
                            <div class="col-md-3">
                                <label class="form-label">Section Name</label>
                                <input type="text" class="form-control" name="sections[1][section_name]" 
                                       placeholder="B" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Faculty</label>
                                <select class="form-control" name="sections[1][faculty_id]" required>
                                    <option value="">Select Faculty</option>
                                    @foreach($faculties as $faculty)
                                        <option value="{{ $faculty->id }}">{{ $faculty->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Classroom</label>
                                <select class="form-control" name="sections[1][classroom_id]" required>
                                    <option value="">Select Classroom</option>
                                    @foreach($classrooms as $classroom)
                                        <option value="{{ $classroom->id }}">
                                            {{ $classroom->room_number }} ({{ $classroom->building }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Time Slot</label>
                                <select class="form-control" name="sections[1][time_slot]" required>
                                    <option value="">Select Time</option>
                                    <option value="slot1">10:00 AM - 11:30 AM</option>
                                    <option value="slot2">12:00 PM - 1:30 PM</option>
                                    <option value="slot3">2:00 PM - 3:30 PM</option>
                                    <option value="slot4">6:00 PM - 8:00 PM</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-12">
                                <label class="form-label">Days (Select exactly 2 days)</label>
                                <div class="d-flex flex-wrap">
                                    <div class="form-check me-3">
                                        <input class="form-check-input" type="checkbox" name="sections[1][days][]" value="Monday" id="s1mon">
                                        <label class="form-check-label" for="s1mon">Mon</label>
                                    </div>
                                    <div class="form-check me-3">
                                        <input class="form-check-input" type="checkbox" name="sections[1][days][]" value="Tuesday" id="s1tue">
                                        <label class="form-check-label" for="s1tue">Tue</label>
                                    </div>
                                    <div class="form-check me-3">
                                        <input class="form-check-input" type="checkbox" name="sections[1][days][]" value="Wednesday" id="s1wed">
                                        <label class="form-check-label" for="s1wed">Wed</label>
                                    </div>
                                    <div class="form-check me-3">
                                        <input class="form-check-input" type="checkbox" name="sections[1][days][]" value="Thursday" id="s1thu">
                                        <label class="form-check-label" for="s1thu">Thu</label>
                                    </div>
                                    <div class="form-check me-3">
                                        <input class="form-check-input" type="checkbox" name="sections[1][days][]" value="Friday" id="s1fri">
                                        <label class="form-check-label" for="s1fri">Fri</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="sections[1][days][]" value="Saturday" id="s1sat">
                                        <label class="form-check-label" for="s1sat">Sat</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Add Course with Sections</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Existing Courses -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Existing Courses</h5>
            </div>
            <div class="card-body">
                @if($courses->count() > 0)
                    @foreach($courses as $course)
                        <div class="card mb-3">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    {{ $course->course_code }} - {{ $course->course_name }}
                                    <span class="badge bg-info ms-2">{{ ucfirst($course->level) }}</span>
                                    <span class="badge bg-secondary ms-1">{{ $course->credits }} Credits</span>
                                </h6>
                            </div>
                            <div class="card-body">
                                @if($course->description)
                                    <p class="text-muted">{{ $course->description }}</p>
                                @endif
                                
                                <h6>Sections:</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Section</th>
                                                <th>Faculty</th>
                                                <th>Classroom</th>
                                                <th>Time</th>
                                                <th>Days</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($course->sections as $section)
                                            <tr>
                                                <td>{{ $section->section_name }}</td>
                                                <td>{{ $section->faculty->name }}</td>
                                                <td>{{ $section->classroom->room_number }} ({{ $section->classroom->building }})</td>
                                                <td>{{ $section->time_slot_name }}</td>
                                                <td>{{ implode(', ', $section->days) }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted">No courses found.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection