@extends('layouts.app')

@section('title', 'Free Classrooms')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Free Classrooms</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('free.classrooms') }}">
                    <div class="mb-3">
                        <label for="time_slot" class="form-label">Select Time Slot</label>
                        <select class="form-control" id="time_slot" name="time_slot" onchange="this.form.submit()">
                            <option value="">Choose a time slot...</option>
                            @foreach($timeSlots as $key => $slot)
                                <option value="{{ $key }}" {{ request('time_slot') == $key ? 'selected' : '' }}>
                                    {{ $slot }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </form>

                @if(request('time_slot') && $freeRooms->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Room Number</th>
                                    <th>Building</th>
                                    <th>Capacity</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($freeRooms as $room)
                                <tr>
                                    <td>{{ $room->room_number }}</td>
                                    <td>{{ $room->building }}</td>
                                    <td>{{ $room->capacity }} students</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @elseif(request('time_slot'))
                    <div class="alert alert-info">No free classrooms available for this time slot.</div>
                @endif

                <div class="mt-3">
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection