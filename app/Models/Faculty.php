<?php
// File: app/Models/Faculty.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'department'];

    public function courseSections()
    {
        return $this->hasMany(CourseSection::class);
    }
}
