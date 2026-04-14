<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Support\Facades\DB;

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== Executing ITTools.support Reassignment ===\n\n";

try {
    // Start transaction
    DB::beginTransaction();
    
    // Step 1: Find ITTools.support user
    echo "Step 1: Finding ITTools.support user...\n";
    $itToolsUser = DB::table('users')
        ->where('email', 'ITTools.support')
        ->first();
    
    if (!$itToolsUser) {
        throw new Exception("ITTools.support user not found");
    }
    
    $ittools_user_id = $itToolsUser->id;
    echo "✓ Found ITTools.support user (ID: {$ittools_user_id})\n";
    
    // Step 2: Find int.app.support applications and CRs
    echo "\nStep 2: Finding int.app.support applications and CRs...\n";
    $appSupportApps = DB::table('applications')
        ->where('app_support', 1)
        ->pluck('id');
    
    $relatedCrIds = DB::table('change_request')
        ->whereIn('application_id', $appSupportApps)
        ->pluck('id');
    
    echo "✓ Found " . count($appSupportApps) . " int.app.support applications\n";
    echo "✓ Found " . count($relatedCrIds) . " related CRs\n";
    
    if ($relatedCrIds->isEmpty()) {
        echo "⚠ No CRs found for reassignment\n";
        DB::rollBack();
        exit(0);
    }
    
    // Step 3: Record current state for verification
    echo "\nStep 3: Recording current state...\n";
    $beforeState = [
        'change_request_statuses' => DB::table('change_request_statuses')
            ->whereIn('cr_id', $relatedCrIds)
            ->where('user_id', '!=', $ittools_user_id)
            ->count(),
        'logs' => DB::table('logs')
            ->whereIn('cr_id', $relatedCrIds)
            ->where('user_id', '!=', $ittools_user_id)
            ->count(),
        'attachements_crs' => DB::table('attachements_crs')
            ->whereIn('cr_id', $relatedCrIds)
            ->where('user_id', '!=', $ittools_user_id)
            ->count()
    ];
    
    $totalToReassign = array_sum($beforeState);
    echo "Records to reassign: {$totalToReassign}\n";
    echo "- change_request_statuses: {$beforeState['change_request_statuses']}\n";
    echo "- logs: {$beforeState['logs']}\n";
    echo "- attachements_crs: {$beforeState['attachements_crs']}\n";
    
    if ($totalToReassign === 0) {
        echo "✓ No records need reassignment (all already assigned to ITTools.support)\n";
        DB::rollBack();
        exit(0);
    }
    
    // Step 4: Execute reassignment
    echo "\nStep 4: Executing reassignment...\n";
    
    // Update change_request_statuses
    $updatedStatuses = DB::table('change_request_statuses')
        ->whereIn('cr_id', $relatedCrIds)
        ->where('user_id', '!=', $ittools_user_id)
        ->update([
            'user_id' => $ittools_user_id,
            'updated_at' => now()
        ]);
    
    echo "✓ Updated {$updatedStatuses} status actions\n";
    
    // Update logs
    $updatedLogs = DB::table('logs')
        ->whereIn('cr_id', $relatedCrIds)
        ->where('user_id', '!=', $ittools_user_id)
        ->update([
            'user_id' => $ittools_user_id,
            'updated_at' => now()
        ]);
    
    echo "✓ Updated {$updatedLogs} log actions\n";
    
    // Update attachements_crs
    $updatedAttachments = DB::table('attachements_crs')
        ->whereIn('cr_id', $relatedCrIds)
        ->where('user_id', '!=', $ittools_user_id)
        ->update([
            'user_id' => $ittools_user_id,
            'updated_at' => now()
        ]);
    
    echo "✓ Updated {$updatedAttachments} attachment actions\n";
    
    // Update CR assignments
    $updatedDeveloper = DB::table('change_request')
        ->whereIn('id', $relatedCrIds)
        ->whereNotNull('developer_id')
        ->where('developer_id', '!=', $ittools_user_id)
        ->update([
            'developer_id' => $ittools_user_id,
            'updated_at' => now()
        ]);
    
    $updatedTester = DB::table('change_request')
        ->whereIn('id', $relatedCrIds)
        ->whereNotNull('tester_id')
        ->where('tester_id', '!=', $ittools_user_id)
        ->update([
            'tester_id' => $ittools_user_id,
            'updated_at' => now()
        ]);
    
    $updatedDesigner = DB::table('change_request')
        ->whereIn('id', $relatedCrIds)
        ->whereNotNull('designer_id')
        ->where('designer_id', '!=', $ittools_user_id)
        ->update([
            'designer_id' => $ittools_user_id,
            'updated_at' => now()
        ]);
    
    echo "✓ Updated {$updatedDeveloper} developer assignments\n";
    echo "✓ Updated {$updatedTester} tester assignments\n";
    echo "✓ Updated {$updatedDesigner} designer assignments\n";
    
    // Update assignment_user_id in change_request_statuses
    $updatedAssignmentUser = DB::table('change_request_statuses')
        ->whereIn('cr_id', $relatedCrIds)
        ->whereNotNull('assignment_user_id')
        ->where('assignment_user_id', '!=', $ittools_user_id)
        ->update([
            'assignment_user_id' => $ittools_user_id,
            'updated_at' => now()
        ]);
    
    echo "✓ Updated {$updatedAssignmentUser} assignment_user_id fields\n";
    
    // Step 5: Verify reassignment
    echo "\nStep 5: Verifying reassignment...\n";
    
    $afterState = [
        'change_request_statuses' => DB::table('change_request_statuses')
            ->whereIn('cr_id', $relatedCrIds)
            ->where('user_id', '!=', $ittools_user_id)
            ->count(),
        'logs' => DB::table('logs')
            ->whereIn('cr_id', $relatedCrIds)
            ->where('user_id', '!=', $ittools_user_id)
            ->count(),
        'attachements_crs' => DB::table('attachements_crs')
            ->whereIn('cr_id', $relatedCrIds)
            ->where('user_id', '!=', $ittools_user_id)
            ->count()
    ];
    
    $totalRemaining = array_sum($afterState);
    
    if ($totalRemaining === 0) {
        echo "✓ SUCCESS: All actions reassigned to ITTools.support\n";
    } else {
        echo "✗ WARNING: {$totalRemaining} actions still assigned to other users\n";
        echo "- change_request_statuses: {$afterState['change_request_statuses']}\n";
        echo "- logs: {$afterState['logs']}\n";
        echo "- attachements_crs: {$afterState['attachements_crs']}\n";
    }
    
    // Step 6: Final summary
    echo "\nStep 6: Final Summary\n";
    echo str_repeat("=", 50) . "\n";
    
    $totalUpdated = $updatedStatuses + $updatedLogs + $updatedAttachments + 
                   $updatedDeveloper + $updatedTester + $updatedDesigner + $updatedAssignmentUser;
    
    echo "Reassignment Summary:\n";
    echo "- ITTools.support User ID: {$ittools_user_id}\n";
    echo "- int.app.support Applications: " . count($appSupportApps) . "\n";
    echo "- Related CRs: " . count($relatedCrIds) . "\n";
    echo "- Records Updated: {$totalUpdated}\n";
    echo "  * Status actions: {$updatedStatuses}\n";
    echo "  * Log actions: {$updatedLogs}\n";
    echo "  * Attachment actions: {$updatedAttachments}\n";
    echo "  * Developer assignments: {$updatedDeveloper}\n";
    echo "  * Tester assignments: {$updatedTester}\n";
    echo "  * Designer assignments: {$updatedDesigner}\n";
    echo "  * Assignment user fields: {$updatedAssignmentUser}\n";
    echo "- Records remaining with other users: {$totalRemaining}\n";
    
    if ($totalRemaining === 0) {
        echo "\n✓ REASSIGNMENT COMPLETED SUCCESSFULLY!\n";
        echo "✓ All int.app.support actions now assigned to ITTools.support\n";
        
        // Commit transaction
        DB::commit();
        echo "✓ Transaction committed\n";
    } else {
        echo "\n⚠ REASSIGNMENT INCOMPLETE\n";
        echo "⚠ Some records still assigned to other users\n";
        
        // Rollback for safety
        DB::rollBack();
        echo "⚠ Transaction rolled back for safety\n";
        exit(1);
    }
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
    
    // Rollback on error
    DB::rollBack();
    echo "Transaction rolled back due to error\n";
    exit(1);
}

echo "\nProcess completed.\n";
