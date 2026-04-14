<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Support\Facades\DB;

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== Step-by-Step Safe Reassignment ===\n\n";

try {
    // Start transaction
    DB::beginTransaction();
    
    echo "Step 1: Finding ITTools.support user...\n";
    $itToolsUser = DB::table('users')
        ->where('email', 'ITTools.support')
        ->first();
    
    if (!$itToolsUser) {
        throw new Exception("ITTools.support user not found");
    }
    
    $ittools_user_id = $itToolsUser->id;
    echo "✓ Found ITTools.support user (ID: {$ittools_user_id})\n";
    
    echo "\nStep 2: Finding int.app.support CRs...\n";
    $relatedCrIds = DB::table('change_request as cr')
        ->join('applications as app', 'cr.application_id', '=', 'app.id')
        ->where('app.app_support', 1)
        ->pluck('cr.id');
    
    echo "✓ Found " . count($relatedCrIds) . " related CRs\n";
    
    if ($relatedCrIds->isEmpty()) {
        echo "⚠ No CRs found for reassignment\n";
        DB::rollBack();
        exit(0);
    }
    
    echo "\nStep 3: Counting records to update...\n";
    
    $statusCount = DB::table('change_request_statuses')
        ->whereIn('cr_id', $relatedCrIds)
        ->where('user_id', '!=', $ittools_user_id)
        ->count();
    
    $attachmentCount = DB::table('attachements_crs')
        ->whereIn('cr_id', $relatedCrIds)
        ->where('user_id', '!=', $ittools_user_id)
        ->count();
    
    $totalToReassign = $statusCount + $attachmentCount;
    
    echo "Records to reassign: {$totalToReassign}\n";
    echo "- Status actions: {$statusCount}\n";
    echo "- Attachment actions: {$attachmentCount}\n";
    echo "- Log actions: SKIPPED (as requested)\n";
    
    if ($totalToReassign === 0) {
        echo "✓ All records already assigned to ITTools.support\n";
        DB::rollBack();
        exit(0);
    }
    
    echo "\nStep 4: Executing reassignment...\n";
    
    // Update change_request_statuses
    if ($statusCount > 0) {
        $updated = DB::table('change_request_statuses')
            ->whereIn('cr_id', $relatedCrIds)
            ->where('user_id', '!=', $ittools_user_id)
            ->update([
                'user_id' => $ittools_user_id,
                'updated_at' => now()
            ]);
        echo "✓ Updated {$updated} status actions\n";
    }
    
    // Update logs
    if ($logCount > 0) {
        $updated = DB::table('logs')
            ->whereIn('cr_id', $relatedCrIds)
            ->where('user_id', '!=', $ittools_user_id)
            ->update([
                'user_id' => $ittools_user_id,
                'updated_at' => now()
            ]);
        echo "✓ Updated {$updated} log actions\n";
    }
    
    // Update attachements_crs
    if ($attachmentCount > 0) {
        $updated = DB::table('attachements_crs')
            ->whereIn('cr_id', $relatedCrIds)
            ->where('user_id', '!=', $ittools_user_id)
            ->update([
                'user_id' => $ittools_user_id,
                'updated_at' => now()
            ]);
        echo "✓ Updated {$updated} attachment actions\n";
    }
    
    echo "- Log actions: SKIPPED (as requested)\n";
    
    // Update CR assignments
    $devUpdated = DB::table('change_request')
        ->whereIn('id', $relatedCrIds)
        ->whereNotNull('developer_id')
        ->where('developer_id', '!=', $ittools_user_id)
        ->update([
            'developer_id' => $ittools_user_id,
            'updated_at' => now()
        ]);
    
    $testUpdated = DB::table('change_request')
        ->whereIn('id', $relatedCrIds)
        ->whereNotNull('tester_id')
        ->where('tester_id', '!=', $ittools_user_id)
        ->update([
            'tester_id' => $ittools_user_id,
            'updated_at' => now()
        ]);
    
    $designUpdated = DB::table('change_request')
        ->whereIn('id', $relatedCrIds)
        ->whereNotNull('designer_id')
        ->where('designer_id', '!=', $ittools_user_id)
        ->update([
            'designer_id' => $ittools_user_id,
            'updated_at' => now()
        ]);
    
    echo "✓ Updated {$devUpdated} developer assignments\n";
    echo "✓ Updated {$testUpdated} tester assignments\n";
    echo "✓ Updated {$designUpdated} designer assignments\n";
    
    echo "\nStep 5: Verification...\n";
    
    $remainingStatus = DB::table('change_request_statuses')
        ->whereIn('cr_id', $relatedCrIds)
        ->where('user_id', '!=', $ittools_user_id)
        ->count();
    
    $remainingAttachments = DB::table('attachements_crs')
        ->whereIn('cr_id', $relatedCrIds)
        ->where('user_id', '!=', $ittools_user_id)
        ->count();
    
    $totalRemaining = $remainingStatus + $remainingAttachments;
    
    echo "- Log verification: SKIPPED (as requested)\n";
    
    if ($totalRemaining === 0) {
        echo "✓ SUCCESS: All records reassigned to ITTools.support\n";
        DB::commit();
        echo "✓ Transaction committed\n";
    } else {
        echo "✗ FAILED: {$totalRemaining} records still assigned to other users\n";
        DB::rollBack();
        echo "✗ Transaction rolled back\n";
        exit(1);
    }
    
    echo "\n=== FINAL SUMMARY ===\n";
    echo "ITTools.support User ID: {$ittools_user_id}\n";
    echo "Related CRs: " . count($relatedCrIds) . "\n";
    echo "Total Records Updated: " . ($statusCount + $attachmentCount + $devUpdated + $testUpdated + $designUpdated) . "\n";
    echo "Records Remaining with Others: {$totalRemaining}\n";
    echo "Status: SUCCESS\n";
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    DB::rollBack();
    echo "Transaction rolled back due to error\n";
    exit(1);
}

echo "\nProcess completed successfully.\n";
