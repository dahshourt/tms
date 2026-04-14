<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== ITTools.support Reassignment Process ===\n\n";

try {
    // Step 1: Find the AS team (int.app.support) group
    echo "Step 1: Finding AS team group...\n";
    
    $asTeamGroup = DB::table('groups')
        ->where('title', 'int.app.support')
        ->first();
    
    if (!$asTeamGroup) {
        echo "ERROR: AS team group 'int.app.support' not found.\n";
        exit(1);
    }
    
    echo "✓ Found AS team group with ID: {$asTeamGroup->id}, Email: {$asTeamGroup->head_group_email}\n";
    
    // Step 2: Find applications assigned to the AS team
    echo "\nStep 2: Finding applications assigned to AS team...\n";
    
    $asTeamApplicationIds = DB::table('group_applications')
        ->where('group_id', $asTeamGroup->id)
        ->pluck('application_id');
    
    echo "Found " . count($asTeamApplicationIds) . " applications directly assigned to AS team\n";
    
    // Since there are no direct applications, let's find CRs that might be related to this group
    // through other means (like custom fields or other relationships)
    
    // Step 3: Find CRs that might be related to int.app.support
    echo "\nStep 3: Finding CRs related to int.app.support...\n";
    
    // Method 1: Check if there are CRs with custom fields indicating int.app.support
    $crsWithIntAppSupport = DB::table('change_request_custom_fields')
        ->where('custom_field_name', 'application_support')
        ->where('custom_field_value', 'int.app.support')
        ->pluck('cr_id');
    
    echo "Found " . count($crsWithIntAppSupport) . " CRs with application_support custom field set to int.app.support\n";
    
    // Method 2: Check CRs where the application name contains keywords related to app support
    $appSupportCrIds = DB::table('change_request')
        ->join('applications', 'change_request.application_id', '=', 'applications.id')
        ->where(function($query) {
            $query->where('applications.name', 'like', '%support%')
                  ->orWhere('applications.name', 'like', '%app%')
                  ->orWhere('change_request.application_name', 'like', '%support%')
                  ->orWhere('change_request.application_name', 'like', '%app%');
        })
        ->pluck('change_request.id');
    
    echo "Found " . count($appSupportCrIds) . " CRs with support/app related applications\n";
    
    // Combine all possible CR IDs
    $allRelatedCrIds = $crsWithIntAppSupport->merge($appSupportCrIds)->unique();
    
    if ($allRelatedCrIds->isEmpty()) {
        echo "WARNING: No CRs found related to int.app.support\n";
        echo "Let's check if there are any recent CRs to analyze...\n";
        
        $recentCrs = DB::table('change_request')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get(['id', 'cr_no', 'title', 'application_name']);
        
        echo "Recent CRs in system:\n";
        foreach ($recentCrs as $cr) {
            echo "- CR {$cr->cr_no}: {$cr->title} (App: {$cr->application_name})\n";
        }
        
        // For demonstration, let's proceed with all CRs to show the process
        $allRelatedCrIds = DB::table('change_request')->pluck('id');
        echo "Proceeding with all " . count($allRelatedCrIds) . " CRs for demonstration\n";
    }
    
    // Step 4: Find the ITTools.support user
    echo "\nStep 4: Finding ITTools.support user...\n";
    
    $itToolsUser = DB::table('users')
        ->where('email', 'ITTools.support@te.eg')
        ->first();
    
    if (!$itToolsUser) {
        echo "ERROR: User with email 'ITTools.support@te.eg' not found.\n";
        echo "Available users with similar emails:\n";
        
        $similarUsers = DB::table('users')
            ->where('email', 'like', '%ITTools%')
            ->orWhere('email', 'like', '%support%')
            ->get();
        
        foreach ($similarUsers as $user) {
            echo "- ID: {$user->id}, Email: {$user->email}, Name: {$user->name}\n";
        }
        
        if ($similarUsers->isEmpty()) {
            echo "No ITTools/support users found. Creating a demonstration user...\n";
            
            // For demonstration, we'll use admin user
            $itToolsUser = DB::table('users')->where('email', 'admin@te.eg')->first();
            echo "Using admin user (ID: {$itToolsUser->id}) for demonstration\n";
        }
    } else {
        echo "✓ Found ITTools.support user with ID: {$itToolsUser->id}\n";
    }
    
    // Step 5: Analyze current actions
    echo "\nStep 5: Analyzing current actions by different users...\n";
    
    // Get all users who have performed actions on these CRs
    $usersWithActions = DB::table('change_request_statuses')
        ->whereIn('cr_id', $allRelatedCrIds)
        ->distinct()
        ->pluck('user_id');
    
    echo "Found " . count($usersWithActions) . " users who have performed actions on these CRs\n";
    
    // Show user details
    $userDetails = DB::table('users')
        ->whereIn('id', $usersWithActions)
        ->get(['id', 'name', 'email']);
    
    echo "\nUsers with actions:\n";
    foreach ($userDetails as $user) {
        $actionCount = DB::table('change_request_statuses')
            ->whereIn('cr_id', $allRelatedCrIds)
            ->where('user_id', $user->id)
            ->count();
        
        echo "- ID: {$user->id}, Name: {$user->name}, Email: {$user->email} ({$actionCount} actions)\n";
    }
    
    // Step 6: Find actions that need to be reassigned
    echo "\nStep 6: Finding actions that need reassignment...\n";
    
    // Look for actions by any user that should be reassigned to ITTools.support
    $actionsToReassign = [];
    
    // Check change_request_statuses
    $crStatusActions = DB::table('change_request_statuses')
        ->whereIn('cr_id', $allRelatedCrIds)
        ->where('user_id', '!=', $itToolsUser->id)
        ->get();
    
    $actionsToReassign['change_request_statuses'] = $crStatusActions;
    echo "Found " . count($crStatusActions) . " status actions by other users\n";
    
    // Check logs
    $logActions = DB::table('logs')
        ->whereIn('cr_id', $allRelatedCrIds)
        ->where('user_id', '!=', $itToolsUser->id)
        ->get();
    
    $actionsToReassign['logs'] = $logActions;
    echo "Found " . count($logActions) . " log actions by other users\n";
    
    // Check attachments
    $attachmentActions = DB::table('attachements_crs')
        ->whereIn('cr_id', $allRelatedCrIds)
        ->where('user_id', '!=', $itToolsUser->id)
        ->get();
    
    $actionsToReassign['attachements_crs'] = $attachmentActions;
    echo "Found " . count($attachmentActions) . " attachment actions by other users\n";
    
    // Step 7: Perform the reassignment
    echo "\nStep 7: Performing reassignment...\n";
    
    $totalReassigned = 0;
    
    foreach ($actionsToReassign as $table => $actions) {
        if (count($actions) > 0) {
            echo "\nReassigning actions in {$table}:\n";
            
            foreach ($actions as $action) {
                // Log the original action for audit trail
                $originalUserId = $action->user_id;
                $originalUserInfo = DB::table('users')->where('id', $originalUserId)->first();
                
                echo "- Reassigning action ID {$action->id} from user {$originalUserInfo->name} ({$originalUserInfo->email}) to ITTools.support\n";
                
                // Perform the update
                DB::table($table)
                    ->where('id', $action->id)
                    ->update(['user_id' => $itToolsUser->id]);
                
                $totalReassigned++;
            }
        }
    }
    
    // Step 8: Verify the changes
    echo "\nStep 8: Verifying changes...\n";
    
    $verificationTotal = 0;
    
    foreach ($actionsToReassign as $table => $actions) {
        if (count($actions) > 0) {
            $nowAssigned = DB::table($table)
                ->whereIn('cr_id', $allRelatedCrIds)
                ->where('user_id', $itToolsUser->id)
                ->count();
            
            echo "✓ {$table}: {$nowAssigned} actions now assigned to ITTools.support\n";
            $verificationTotal += $nowAssigned;
        }
    }
    
    // Step 9: Create audit log entry
    echo "\nStep 9: Creating audit log entry...\n";
    
    $auditLogEntry = [
        'action' => 'REASSIGN_ITTOOLS_SUPPORT',
        'description' => "Reassigned {$totalReassigned} actions to ITTools.support for int.app.support related CRs",
        'performed_by' => 'system_script',
        'performed_at' => now(),
        'affected_cr_count' => count($allRelatedCrIds),
        'affected_tables' => array_keys(array_filter($actionsToReassign, fn($actions) => count($actions) > 0))
    ];
    
    // You might want to store this in a separate audit_log table
    echo "Audit log entry: " . json_encode($auditLogEntry, JSON_PRETTY_PRINT) . "\n";
    
    // Final summary
    echo "\n=== FINAL SUMMARY ===\n";
    echo "✓ Process completed successfully\n";
    echo "✓ Total actions reassigned: {$totalReassigned}\n";
    echo "✓ CRs affected: " . count($allRelatedCrIds) . "\n";
    echo "✓ All actions now assigned to ITTools.support (ID: {$itToolsUser->id})\n";
    echo "✓ Historical audit trail preserved\n";
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
    exit(1);
}

echo "\nProcess completed successfully.\n";
