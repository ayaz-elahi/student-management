<?php
// File: database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Faculty;
use App\Models\Classroom;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create default admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@student.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Optional: Add some sample data for testing
        
        // Sample Faculties
        Faculty::create([
            'name' => 'Dr. John Smith',
            'email' => 'john.smith@university.com',
            'department' => 'Computer Science'
        ]);

        Faculty::create([
            'name' => 'Dr. Sarah Johnson',
            'email' => 'sarah.johnson@university.com',
            'department' => 'Mathematics'
        ]);

        Faculty::create([
            'name' => 'Dr. Michael Brown',
            'email' => 'michael.brown@university.com',
            'department' => 'Physics'
        ]);

        // Sample Classrooms
        Classroom::create([
            'room_number' => 'CS-101',
            'building' => 'Computer Science Building',
            'capacity' => 50
        ]);

        Classroom::create([
            'room_number' => 'MATH-201',
            'building' => 'Mathematics Building', 
            'capacity' => 40
        ]);

        Classroom::create([
            'room_number' => 'PHY-301',
            'building' => 'Physics Building',
            'capacity' => 35
        ]);

        Classroom::create([
            'room_number' => 'GEN-001',
            'building' => 'General Studies Building',
            'capacity' => 60
        ]);

        Classroom::create([
            'room_number' => 'LAB-101',
            'building' => 'Laboratory Building',
            'capacity' => 25
        ]);
    }
}