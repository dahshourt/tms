<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Support\Facades\DB;

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== FINAL ITTools.support REASSIGNMENT STATUS REPORT ===\n\n";

try {
    // Get ITTools.support user
    $itToolsUser = DB::table('users')
        ->where('email', 'ITTools.support')
        ->first();
    
    if (!$itToolsUser) {
        echo "ERROR: ITTools.support user not found\n";
        exit(1);
    }
    
    $ittools_user_id = $itToolsUser->id;
    
    // Get int.app.support applications and CRs
    $appSupportApps = DB::table('applications')
        ->where('app_support', 1)
        ->pluck('id');
    
    $relatedCrIds = DB::table('change_request')
        ->whereIn('application_id', $appSupportApps)
        ->pluck('id');
    
    echo "SYSTEM CONFIGURATION:\n";
    echo str_repeat("-", 50) . "\n";
    echo "ITTools.support User ID: {$ittools_user_id}\n";
    echo "ITTools.support Email: {$itToolsUser->email}\n";
    echo "int.app.support Applications: " . count($appSupportApps) . "\n";
    echo "Related CRs: " . count($relatedCrIds) . "\n\n";
    
    if ($relatedCrIds->isEmpty()) {
        echo "STATUS: No CRs found related to int.app.support\n";
        echo "RESULT: No reassignment needed\n";
        exit(0);
    }
    
    echo "CURRENT ASSIGNMENT STATUS:\n";
    echo str_repeat("-", 50) . "\n";
    
    // Status actions
    $totalStatuses = DB::table('change_request_statuses')
        ->whereIn('cr_id', $relatedCrIds)
        ->count();
    
    $itToolsStatuses = DB::table('change_request_statuses')
        ->whereIn('cr_id', $relatedCrIds)
        ->where('user_id', $ittools_user_id)
        ->count();
    
    echo "Change Request Statuses:\n";
    echo "  Total: {$totalStatuses}\n";
    echo "  ITTools.support: {$itToolsStatuses}\n";
    echo "  Other users: " . ($totalStatuses - $itToolsStatuses) . "\n";
    echo "  Status: " . (($totalStatuses - $itToolsStatuses) == 0 ? "✅ COMPLETE" : "⚠ NEEDS REASSIGNMENT") . "\n\n";
    
    // Log actions (excluded from reassignment)
    $totalLogs = DB::table('logs')
        ->whereIn('cr_id', $relatedCrIds)
        ->count();
    
    $itToolsLogs = DB::table('logs')
        ->whereIn('cr_id', $relatedCrIds)
        ->where('user_id', $ittools_user_id)
        ->count();
    
    echo "Log Actions (EXCLUDED from reassignment):\n";
    echo "  Total: {$totalLogs}\n";
    echo "  ITTools.support: {$itToolsLogs}\n";
    echo "  Other users: " . ($totalLogs - $itToolsLogs) . "\n";
    echo "  Status: 🚫 EXCLUDED (as requested)\n\n";
    
    // Attachment actions
    $totalAttachments = DB::table('attachements_crs')
        ->whereIn('cr_id', $relatedCrIds)
        ->count();
    
    $itToolsAttachments = DB::table('attachements_crs')
        ->whereIn('cr_id', $relatedCrIds)
        ->where('user_id', $ittools_user_id)
        ->count();
    
    echo "Attachment Actions:\n";
    echo "  Total: {$totalAttachments}\n";
    echo "  ITTools.support: {$itToolsAttachments}\n";
    echo "  Other users: " . ($totalAttachments - $itToolsAttachments) . "\n";
    echo "  Status: " . (($totalAttachments - $itToolsAttachments) == 0 ? "✅ COMPLETE" : "⚠ NEEDS REASSIGNMENT") . "\n\n";
    
    // CR assignments
    $assignments = [
        'developer_id' => 'Developer',
        'tester_id' => 'Tester', 
        'designer_id' => 'Designer'
    ];
    
    foreach ($assignments as $field => $label) {
        $totalAssigned = DB::table('change_request')
            ->whereIn('id', $relatedCrIds)
            ->whereNotNull($field)
            ->count();
        
        $itToolsAssigned = DB::table('change_request')
            ->whereIn('id', $relatedCrIds)
            ->where($field, $ittools_user_id)
            ->count();
        
        echo "{$label} Assignments:\n";
        echo "  Total: {$totalAssigned}\n";
        echo "  ITTools.support: {$itToolsAssigned}\n";
        echo "  Other users: " . ($totalAssigned - $itToolsAssigned) . "\n";
        echo "  Status: " . (($totalAssigned - $itToolsAssigned) == 0 ? "✅ COMPLETE" : "⚠ NEEDS REASSIGNMENT") . "\n\n";
    }
    
    // Overall summary
    $needsReassignment = 
        ($totalStatuses - $itToolsStatuses) > 0 ||
        ($totalAttachments - $itToolsAttachments) > 0 ||
        (DB::table('change_request')
            ->whereIn('id', $relatedCrIds)
            ->where(function($q) use ($ittools_user_id) {
                $q->where('developer_id', '!=', $ittools_user_id)
                  ->orWhere('tester_id', '!=', $ittools_user_id)
                  ->orWhere('designer_id', '!=', $ittools_user_id);
            })
            ->count() > 0);
    
    echo "=== OVERALL STATUS ===\n";
    echo str_repeat("=", 50) . "\n";
    
    if ($needsReassignment) {
        echo "⚠ REASSIGNMENT NEEDED\n";
        echo "Some actions are still assigned to other users\n";
        echo "Run: php execute_step_by_step.php\n";
    } else {
        echo "✅ REASSIGNMENT COMPLETE\n";
        echo "All eligible actions are assigned to ITTools.support\n";
        echo "Log table preserved as requested\n";
    }
    
    echo "\nREASSIGNMENT SCOPE:\n";
    echo "- ✅ Change Request Statuses: Included\n";
    echo "- 🚫 Logs: Excluded (as requested)\n";
    echo "- ✅ Attachments: Included\n";
    echo "- ✅ CR Assignments: Included\n";
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\nReport completed.\n";
