<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id', 'section_name', 'faculty_id', 'classroom_id', 
        'time_slot', 'days', 'max_students'
    ];

    protected $casts = ['days' => 'array'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function getTimeSlotNameAttribute()
    {
        $slots = [
            'slot1' => '10:00 AM - 11:30 AM',
            'slot2' => '12:00 PM - 1:30 PM',
            'slot3' => '2:00 PM - 3:30 PM',
            'slot4' => '6:00 PM - 8:00 PM'
        ];
        return $slots[$this->time_slot] ?? '';
    }
}
