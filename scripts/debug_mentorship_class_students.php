<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$controller = app(App\Http\Controllers\MentorshipClassController::class);

$classesRequest = Illuminate\Http\Request::create('/api/mentorship-classes/options', 'GET');
$classesResponse = $controller->options($classesRequest);
$classesPayload = json_decode($classesResponse->getContent(), true);
$firstClass = $classesPayload['data'][0]['value'] ?? null;

echo "FIRST_CLASS=" . ($firstClass ?? 'null') . PHP_EOL;

if ($firstClass) {
    $request = Illuminate\Http\Request::create('/api/mentorship-classes/students', 'GET', [
        'classes' => $firstClass,
    ]);

    $start = microtime(true);
    $response = $controller->students($request);
    $duration = microtime(true) - $start;

    $payload = json_decode($response->getContent(), true);
    echo "DURATION=" . round($duration, 3) . PHP_EOL;
    echo "COUNT=" . count($payload['data'] ?? []) . PHP_EOL;
    echo "SAMPLE=" . json_encode(array_slice($payload['data'] ?? [], 0, 3), JSON_PRETTY_PRINT) . PHP_EOL;
}
