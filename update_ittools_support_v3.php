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
    
    // From constants.php, we can see that 'as_team' maps to 'int.app.support' group name
    // Let's check the groups table for this
    $asTeamGroup = DB::table('groups')
        ->where('title', 'int.app.support')
        ->first();
    
    if (!$asTeamGroup) {
        echo "AS team group 'int.app.support' not found in groups table.\n";
        echo "Let's check all available groups:\n";
        
        $allGroups = DB::table('groups')
            ->select('id', 'title', 'head_group_email')
            ->get();
        
        foreach ($allGroups as $group) {
            echo "- ID: {$group->id}, Title: {$group->title}, Email: {$group->head_group_email}\n";
        }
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
        echo "No applications found for AS team. Let's check if there are any applications with app_support=1\n";
        
        $appSupportApps = DB::table('applications')
            ->where('app_support', 1)
            ->get();
        
        echo "Found " . count($appSupportApps) . " applications with app_support=1:\n";
        foreach ($appSupportApps as $app) {
            echo "- ID: {$app->id}, Name: {$app->name}\n";
        }
        
        if ($appSupportApps->isNotEmpty()) {
            $asTeamApplicationIds = $appSupportApps->pluck('id');
            echo "Using these applications for the search.\n";
        } else {
            echo "No applications found for AS team. Exiting.\n";
            exit;
        }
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
            echo "No users found with ITTools/support in email. Let's check some sample users...\n";
            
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
        ->get();
    
    echo "Found " . count($crStatusActions) . " actions in change_request_statuses by ITTools.support\n";
    
    // Check logs table
    $logActions = DB::table('logs')
        ->whereIn('cr_id', $asTeamCrIds)
        ->where('user_id', $itToolsUser->id)
        ->get();
    
    echo "Found " . count($logActions) . " actions in logs by ITTools.support\n";
    
    // Check attachments
    $attachmentActions = DB::table('attachements_crs')
        ->whereIn('cr_id', $asTeamCrIds)
        ->where('user_id', $itToolsUser->id)
        ->get();
    
    echo "Found " . count($attachmentActions) . " actions in attachements_crs by ITTools.support\n";
    
    // Step 5: Look for any other tables that might have user_id references
    echo "\nChecking other tables for user actions...\n";
    
    $tables = [
        'cab_cr_users',
        'technical_cr_teams',
        'cr_assignees',
        'man_days_logs',
        'defect_logs'
    ];
    
    $otherActions = [];
    foreach ($tables as $tableName) {
        try {
            $actions = DB::table($tableName)
                ->whereExists(function($query) use ($asTeamCrIds) {
                    $query->select(DB::raw(1))
                          ->from('change_request')
                          ->whereRaw("change_request.id = {$tableName}.cr_id")
                          ->whereIn('change_request.id', $asTeamCrIds);
                })
                ->where('user_id', $itToolsUser->id)
                ->get();
            
            if (count($actions) > 0) {
                echo "Found " . count($actions) . " actions in {$tableName}\n";
                $otherActions[$tableName] = $actions;
            }
        } catch (Exception $e) {
            echo "Could not check table {$tableName}: " . $e->getMessage() . "\n";
        }
    }
    
    // Step 6: Display detailed information about what we found
    $totalActions = count($crStatusActions) + count($logActions) + count($attachmentActions);
    foreach ($otherActions as $actions) {
        $totalActions += count($actions);
    }
    
    echo "\nDetailed Summary:\n";
    echo "Total actions found: {$totalActions}\n";
    echo "- Change Request Statuses: " . count($crStatusActions) . "\n";
    echo "- Logs: " . count($logActions) . "\n";
    echo "- Attachments: " . count($attachmentActions) . "\n";
    
    foreach ($otherActions as $tableName => $actions) {
        echo "- {$tableName}: " . count($actions) . "\n";
    }
    
    if ($totalActions > 0) {
        echo "\nSample records:\n";
        
        if (!$crStatusActions->isEmpty()) {
            echo "\nChange Request Status samples:\n";
            foreach ($crStatusActions->take(3) as $action) {
                echo "CR ID: {$action->cr_id}, User ID: {$action->user_id}, Status ID: {$action->new_status_id}\n";
            }
        }
        
        if (!$logActions->isEmpty()) {
            echo "\nLog samples:\n";
            foreach ($logActions->take(3) as $action) {
                echo "CR ID: {$action->cr_id}, User ID: {$action->user_id}, Log: " . substr($action->log_text, 0, 50) . "...\n";
            }
        }
        
        echo "\nAll actions are already performed by ITTools.support (same user ID: {$itToolsUser->id}).\n";
        echo "No reassignment needed as the source and target are the same.\n";
    } else {
        echo "No actions found for ITTools.support on int.app.support CRs.\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}

echo "\nProcess completed.\n";
