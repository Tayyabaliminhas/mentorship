<?php

use App\Models\Leave;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = User::find(2);
Auth::login($user);

echo "User ID: " . Auth::id() . "\n";
echo "User Roles: " . implode(', ', $user->getRoleNames()->toArray()) . "\n";

$query = Leave::query()
    ->with(['leaveType', 'files', 'user.department', 'user.designation']);

$query->whereIn('status', [
    Leave::STATUS_PENDING_HOD,
    Leave::STATUS_PENDING_HR, 
    'pending'
]);

$results = $query->get();
echo "Results Count: " . $results->count() . "\n";
echo json_encode($results, JSON_PRETTY_PRINT);
