<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Department;
use App\Models\Program;
use App\Models\Level;
use App\Models\Room;
use App\Models\Course;
use App\Models\User;

echo "=== DATABASE SEEDING SUMMARY ===\n";
echo "Departments: " . Department::count() . "\n";
echo "Programs: " . Program::count() . "\n";
echo "Levels: " . Level::count() . "\n";
echo "Rooms: " . Room::count() . "\n";
echo "Courses: " . Course::count() . "\n";
echo "Doctors: " . User::where('role', 'doctor')->count() . "\n";
echo "Total Users: " . User::count() . "\n";
echo "\n=== SAMPLE DATA ===\n";
echo "First Department: " . (Department::first()->name ?? 'NONE') . "\n";
echo "First Program: " . (Program::first()->name ?? 'NONE') . "\n";
echo "First Course: " . (Course::first()->name ?? 'NONE') . "\n";
echo "First Room: " . (Room::first()->name ?? 'NONE') . "\n";
