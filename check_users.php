<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Checking for users with ITTools or support in email:\n";
$users = DB::table('users')
    ->where('email', 'like', '%ITTools%')
    ->orWhere('email', 'like', '%support%')
    ->get();

foreach ($users as $user) {
    echo "ID: {$user->id}, Email: {$user->email}, Name: " . ($user->name ?? 'N/A') . "\n";
}

if ($users->isEmpty()) {
    echo "\nNo ITTools/support users found. Checking sample users:\n";
    $sample = DB::table('users')
        ->select('id', 'name', 'email')
        ->limit(5)
        ->get();
    
    foreach ($sample as $user) {
        echo "ID: {$user->id}, Email: {$user->email}, Name: " . ($user->name ?? 'N/A') . "\n";
    }
}
