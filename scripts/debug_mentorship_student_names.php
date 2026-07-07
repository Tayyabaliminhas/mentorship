<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$students = App\Models\Student::query()
    ->select('student_id', 'name', 'program', 'academic_session')
    ->orderBy('program')
    ->orderBy('academic_session')
    ->orderBy('name')
    ->take(40)
    ->get();

echo 'TOTAL_DB_STUDENTS=' . App\Models\Student::count() . PHP_EOL;
echo 'SAMPLE=' . json_encode($students, JSON_PRETTY_PRINT) . PHP_EOL;
