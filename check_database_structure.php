<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Checking database structure...\n";

try {
    // Check applications table structure
    echo "\n=== Applications Table Structure ===\n";
    $columns = Schema::getColumnListing('applications');
    echo "Columns in applications table:\n";
    foreach ($columns as $column) {
        echo "- {$column}\n";
    }
    
    // Check if app_support column exists
    if (in_array('app_support', $columns)) {
        echo "\napp_support column exists!\n";
        
        $appSupportApps = DB::table('applications')
            ->where('app_support', 1)
            ->get();
        
        echo "Found " . count($appSupportApps) . " applications with app_support=1:\n";
        foreach ($appSupportApps as $app) {
            echo "- ID: {$app->id}, Name: {$app->name}\n";
        }
    } else {
        echo "\napp_support column does not exist.\n";
    }
    
    // Check groups table structure
    echo "\n=== Groups Table Structure ===\n";
    $groupColumns = Schema::getColumnListing('groups');
    echo "Columns in groups table:\n";
    foreach ($groupColumns as $column) {
        echo "- {$column}\n";
    }
    
    // Show all groups
    echo "\n=== All Groups ===\n";
    $allGroups = DB::table('groups')
        ->select('id', 'title', 'head_group_email')
        ->get();
    
    foreach ($allGroups as $group) {
        echo "- ID: {$group->id}, Title: {$group->title}, Email: {$group->head_group_email}\n";
    }
    
    // Check group_applications table
    echo "\n=== Group Applications ===\n";
    $groupApps = DB::table('group_applications')
        ->join('applications', 'group_applications.application_id', '=', 'applications.id')
        ->join('groups', 'group_applications.group_id', '=', 'groups.id')
        ->select('group_applications.group_id', 'groups.title as group_title', 'applications.id as app_id', 'applications.name as app_name')
        ->get();
    
    echo "Group-Application assignments:\n";
    foreach ($groupApps as $groupApp) {
        echo "- Group {$groupApp->group_id} ({$groupApp->group_title}) -> App {$groupApp->app_id} ({$groupApp->app_name})\n";
    }
    
    // Check users table for ITTools.support
    echo "\n=== Users with ITTools/support ===\n";
    $itToolsUsers = DB::table('users')
        ->where('email', 'like', '%ITTools%')
        ->orWhere('email', 'like', '%support%')
        ->get();
    
    foreach ($itToolsUsers as $user) {
        echo "- ID: {$user->id}, Email: {$user->email}, Name: {$user->name}\n";
    }
    
    if ($itToolsUsers->isEmpty()) {
        echo "No users found with ITTools/support in email. Showing sample users:\n";
        $sampleUsers = DB::table('users')
            ->select('id', 'name', 'email')
            ->limit(5)
            ->get();
        
        foreach ($sampleUsers as $user) {
            echo "- ID: {$user->id}, Email: {$user->email}, Name: {$user->name}\n";
        }
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}

echo "\nProcess completed.\n";
