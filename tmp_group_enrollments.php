<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$reg = \App\Models\Regulation::where('name', 'Old System')->first();
$dept = \App\Models\Department::where('name', 'Mathematics')->first();
$level = \App\Models\Level::where('name', 'Level 2')->first();

if (! $reg || ! $dept || ! $level) {
    echo "missing setup\n";
    exit(1);
}

$groups = \App\Models\Group::where('regulation_id', $reg->id)
    ->where('department_id', $dept->id)
    ->where('level_id', $level->id)
    ->get();

foreach ($groups as $group) {
    $enrollCount = $group->enrollments()->where('semester', 'Second Semester')->where('status', 'registered')->count();
    echo $group->id . ' ' . $group->name . ' reg=' . $group->regulation_id . ' dept=' . $group->department_id . ' prog=' . ($group->program_id ?? 'NULL') . ' lvl=' . $group->level_id . ' sem=' . ($group->semester ?? 'NULL') . ' enrollments=' . $enrollCount . "\n";
}

echo 'count=' . count($groups) . "\n";
