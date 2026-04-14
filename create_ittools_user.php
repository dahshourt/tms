<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== Creating ITTools.support User ===\n\n";

try {
    // Check if user already exists
    $existingUser = DB::table('users')
        ->where('email', 'ITTools.support@te.eg')
        ->first();
    
    if ($existingUser) {
        echo "✓ ITTools.support user already exists:\n";
        echo "- ID: {$existingUser->id}\n";
        echo "- Name: {$existingUser->name}\n";
        echo "- Email: {$existingUser->email}\n";
        exit(0);
    }
    
    echo "ITTools.support user not found. Creating user...\n";
    
    // Get the next available ID
    $maxId = DB::table('users')->max('id') ?? 0;
    $newUserId = $maxId + 1;
    
    // Create the user
    $userData = [
        'id' => $newUserId,
        'name' => 'ITTools Support',
        'user_name' => 'ITTools.support',
        'email' => 'ITTools.support@te.eg',
        'password' => Hash::make('ITTools@2026'), // Default password
        'active' => 1,
        'created_at' => now(),
        'updated_at' => now()
    ];
    
    // Check what columns exist in users table
    $columns = Schema::getColumnListing('users');
    echo "Available columns in users table:\n";
    foreach ($columns as $column) {
        echo "- {$column}\n";
    }
    
    // Filter user data to only include existing columns
    $filteredUserData = array_intersect_key($userData, array_flip($columns));
    
    // Insert the user
    $inserted = DB::table('users')->insert($filteredUserData);
    
    if ($inserted) {
        echo "✓ ITTools.support user created successfully:\n";
        echo "- ID: {$newUserId}\n";
        echo "- Name: ITTools Support\n";
        echo "- Email: ITTools.support@te.eg\n";
        echo "- Default password: ITTools@2026\n";
        
        // Verify the user was created
        $createdUser = DB::table('users')
            ->where('email', 'ITTools.support@te.eg')
            ->first();
        
        if ($createdUser) {
            echo "✓ User verification successful\n";
        } else {
            echo "⚠ User creation verification failed\n";
        }
    } else {
        echo "✗ Failed to create ITTools.support user\n";
    }
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
    exit(1);
}

echo "\nProcess completed.\n";
