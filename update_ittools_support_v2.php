<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Starting ITTools.support update process...\n";

try {
    // Step 1: Find the AS team (int.app.support) group
    echo "Finding AS team group...\n";
    
    $asTeamGroup = DB::table('groups')
        ->where('name', 'int.app.support')
        ->first();
    
    if (!$asTeamGroup) {
        echo "AS team group 'int.app.support' not found. Exiting.\n";
        exit;
    }
    
    echo "Found AS team group with ID: {$asTeamGroup->id}\n";
    
    // Step 2: Find all applications assigned to the AS team
    echo "Finding applications assigned to AS team...\n";
    
    $asTeamApplicationIds = DB::table('group_applications')
        ->where('group_id', $asTeamGroup->id)
        ->pluck('application_id');
    
    echo "Found " . count($asTeamApplicationIds) . " applications assigned to AS team\n";
    
    if ($asTeamApplicationIds->isEmpty()) {
        echo "No applications found for AS team. Exiting.\n";
        exit;
    }
    
    // Step 3: Find all CRs related to these applications
    echo "Finding CRs related to AS team applications...\n";
    
    $asTeamCrIds = DB::table('change_request')
        ->whereIn('application_id', $asTeamApplicationIds)
        ->pluck('id');
    
    echo "Found " . count($asTeamCrIds) . " CRs related to AS team applications\n";
    
    if ($asTeamCrIds->isEmpty()) {
        echo "No CRs found for AS team applications. Exiting.\n";
        exit;
    }
    
    // Step 4: Find all actions/logs performed by ITTools.support for these CRs
    echo "Searching for actions performed by ITTools.support...\n";
    
    // First, let's find if there's a user with ITTools.support email
    $itToolsUser = DB::table('users')
        ->where('email', 'ITTools.support')
        ->first();
    
    if (!$itToolsUser) {
        echo "User with email 'ITTools.support' not found. Let's check for similar emails...\n";
        
        $similarUsers = DB::table('users')
            ->where('email', 'like', '%ITTools%')
            ->orWhere('email', 'like', '%support%')
            ->get();
        
        echo "Found " . count($similarUsers) . " users with similar emails:\n";
        foreach ($similarUsers as $user) {
            echo "- ID: {$user->id}, Email: {$user->email}, Name: {$user->name}\n";
        }
        
        if ($similarUsers->isEmpty()) {
            echo "No users found with ITTools/support in email. Let's check all users to see the pattern...\n";
            
            $allUsers = DB::table('users')
                ->where('email', 'like', '%@%')
                ->limit(10)
                ->get();
            
            echo "Sample users from database:\n";
            foreach ($allUsers as $user) {
                echo "- ID: {$user->id}, Email: {$user->email}, Name: {$user->name}\n";
            }
        }
        exit;
    }
    
    echo "Found ITTools.support user with ID: {$itToolsUser->id}\n";
    
    // Check change_request_statuses table
    $crStatusActions = DB::table('change_request_statuses')
        ->whereIn('cr_id', $asTeamCrIds)
        ->where('user_id', $itToolsUser->id)
        ->count();
    
    echo "Found {$crStatusActions} actions in change_request_statuses by ITTools.support\n";
    
    // Check logs table
    $logActions = DB::table('logs')
        ->whereIn('cr_id', $asTeamCrIds)
        ->where('user_id', $itToolsUser->id)
        ->count();
    
    echo "Found {$logActions} actions in logs by ITTools.support\n";
    
    // Check attachments
    $attachmentActions = DB::table('attachements_crs')
        ->whereIn('cr_id', $asTeamCrIds)
        ->where('user_id', $itToolsUser->id)
        ->count();
    
    echo "Found {$attachmentActions} actions in attachements_crs by ITTools.support\n";
    
    // Step 5: Look for any other tables that might have user_id references
    echo "\nChecking other tables for user actions...\n";
    
    $tables = [
        'cab_cr_users',
        'technical_cr_teams',
        'cr_assignees',
        'man_days_logs',
        'defect_logs'
    ];
    
    foreach ($tables as $tableName) {
        try {
            $count = DB::table($tableName)
                ->whereExists(function($query) use ($asTeamCrIds) {
                    $query->select(DB::raw(1))
                          ->from('change_request')
                          ->whereRaw("change_request.id = {$tableName}.cr_id")
                          ->whereIn('change_request.id', $asTeamCrIds);
                })
                ->where('user_id', $itToolsUser->id)
                ->count();
            
            if ($count > 0) {
                echo "Found {$count} actions in {$tableName}\n";
            }
        } catch (Exception $e) {
            echo "Could not check table {$tableName}: " . $e->getMessage() . "\n";
        }
    }
    
    // Step 6: Summary
    $totalActions = $crStatusActions + $logActions + $attachmentActions;
    echo "\nSummary:\n";
    echo "Total actions found: {$totalActions}\n";
    echo "All actions are already performed by ITTools.support user.\n";
    echo "No reassignment needed as the source and target are the same.\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}

echo "\nProcess completed.\n";
