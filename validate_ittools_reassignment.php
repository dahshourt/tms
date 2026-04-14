<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== ITTools.support Reassignment Validation Tests ===\n\n";

try {
    // Test 1: Verify ITTools.support user exists
    echo "Test 1: ITTools.support User Verification\n";
    echo str_repeat("-", 50) . "\n";
    
    $itToolsUser = DB::table('users')
        ->where('email', 'ITTools.support')
        ->first();
    
    if ($itToolsUser) {
        echo "✓ PASS: ITTools.support user found\n";
        echo "  - ID: {$itToolsUser->id}\n";
        echo "  - Email: {$itToolsUser->email}\n";
        echo "  - Name: " . ($itToolsUser->name ?? 'N/A') . "\n";
        $ittools_user_id = $itToolsUser->id;
    } else {
        echo "✗ FAIL: ITTools.support user not found\n";
        echo "  - Expected email: ITTools.support\n";
        echo "  - Please create this user first\n";
        exit(1);
    }
    
    // Test 2: Check app_support column exists
    echo "\nTest 2: app_support Column Verification\n";
    echo str_repeat("-", 50) . "\n";
    
    $columns = Schema::getColumnListing('applications');
    if (in_array('app_support', $columns)) {
        echo "✓ PASS: app_support column exists in applications table\n";
    } else {
        echo "✗ FAIL: app_support column missing\n";
        echo "  - Run: ALTER TABLE applications ADD COLUMN app_support TINYINT DEFAULT 0;\n";
        exit(1);
    }
    
    // Test 3: Count int.app.support applications
    echo "\nTest 3: int.app.support Applications Count\n";
    echo str_repeat("-", 50) . "\n";
    
    $appSupportApps = DB::table('applications')
        ->where('app_support', 1)
        ->get();
    
    echo "Found " . count($appSupportApps) . " applications with app_support=1:\n";
    foreach ($appSupportApps as $app) {
        echo "  - ID: {$app->id}, Name: {$app->name}\n";
    }
    
    if (count($appSupportApps) === 0) {
        echo "⚠ WARNING: No applications marked as app_support=1\n";
        echo "  - Expected: Mobile application, SSP mobile App, NetworkSupportTool, WE HR Mobile App, Data Cleanzing Mobile App\n";
    }
    
    // Test 4: Find related CRs
    echo "\nTest 4: CRs Related to int.app.support\n";
    echo str_repeat("-", 50) . "\n";
    
    $relatedCrIds = [];
    if (count($appSupportApps) > 0) {
        $appIds = $appSupportApps->pluck('id');
        $relatedCrIds = DB::table('change_request')
            ->whereIn('application_id', $appIds)
            ->pluck('id');
        
        echo "Found " . count($relatedCrIds) . " CRs related to int.app.support applications:\n";
        
        $crDetails = DB::table('change_request')
            ->whereIn('application_id', $appIds)
            ->select('id', 'cr_no', 'title', 'application_name')
            ->get();
        
        foreach ($crDetails as $cr) {
            echo "  - CR {$cr->cr_no}: {$cr->title} (App: {$cr->application_name})\n";
        }
    } else {
        echo "No CRs found (no int.app.support applications)\n";
    }
    
    // Test 5: Current actions distribution
    echo "\nTest 5: Current Actions Distribution (Before Reassignment)\n";
    echo str_repeat("-", 50) . "\n";
    
    $tables = [
        'change_request_statuses' => 'Status Actions',
        'logs' => 'Log Actions', 
        'attachements_crs' => 'Attachment Actions'
    ];
    
    foreach ($tables as $table => $label) {
        if (count($relatedCrIds) > 0) {
            $totalActions = DB::table($table)
                ->whereIn('cr_id', $relatedCrIds)
                ->count();
            
            $itToolsActions = DB::table($table)
                ->whereIn('cr_id', $relatedCrIds)
                ->where('user_id', $ittools_user_id)
                ->count();
            
            $otherActions = $totalActions - $itToolsActions;
            
            echo "{$label}:\n";
            echo "  - Total: {$totalActions}\n";
            echo "  - ITTools.support: {$itToolsActions}\n";
            echo "  - Other users: {$otherActions}\n";
        } else {
            echo "{$label}: No related CRs found\n";
        }
        echo "\n";
    }
    
    // Test 6: Current CR assignments
    echo "Test 6: Current CR Assignments (Before Reassignment)\n";
    echo str_repeat("-", 50) . "\n";
    
    $assignmentTypes = [
        'developer_id' => 'Developer',
        'tester_id' => 'Tester',
        'designer_id' => 'Designer'
    ];
    
    foreach ($assignmentTypes as $field => $label) {
        if (count($relatedCrIds) > 0) {
            $totalAssigned = DB::table('change_request')
                ->whereIn('id', $relatedCrIds)
                ->whereNotNull($field)
                ->count();
            
            $itToolsAssigned = DB::table('change_request')
                ->whereIn('id', $relatedCrIds)
                ->where($field, $ittools_user_id)
                ->count();
            
            $otherAssigned = $totalAssigned - $itToolsAssigned;
            
            echo "{$label} Assignments:\n";
            echo "  - Total assigned: {$totalAssigned}\n";
            echo "  - ITTools.support: {$itToolsAssigned}\n";
            echo "  - Other users: {$otherAssigned}\n";
        } else {
            echo "{$label} Assignments: No related CRs found\n";
        }
        echo "\n";
    }
    
    // Test 7: Defect-related actions
    echo "Test 7: Defect-Related Actions (Before Reassignment)\n";
    echo str_repeat("-", 50) . "\n";
    
    if (count($relatedCrIds) > 0) {
        $defectTables = [
            'defects' => ['created_by', 'Defects'],
            'defect_comments' => ['user_id', 'Defect Comments'],
            'defect_logs' => ['user_id', 'Defect Logs']
        ];
        
        foreach ($defectTables as $table => [$field, $label]) {
            $query = DB::table($table);
            
            if ($table === 'defects') {
                $query->whereIn('cr_id', $relatedCrIds);
            } else {
                $query->whereIn('defect_id', function($q) use ($relatedCrIds) {
                    $q->select('id')->from('defects')->whereIn('cr_id', $relatedCrIds);
                });
            }
            
            $totalRecords = $query->count();
            
            $itToolsCount = DB::table($table);
            if ($table === 'defects') {
                $itToolsCount->whereIn('cr_id', $relatedCrIds)->where($field, $ittools_user_id);
            } else {
                $itToolsCount->whereIn('defect_id', function($q) use ($relatedCrIds) {
                    $q->select('id')->from('defects')->whereIn('cr_id', $relatedCrIds);
                })->where($field, $ittools_user_id);
            }
            $itToolsCount = $itToolsCount->count();
            
            $otherCount = $totalRecords - $itToolsCount;
            
            echo "{$label}:\n";
            echo "  - Total: {$totalRecords}\n";
            echo "  - ITTools.support: {$itToolsCount}\n";
            echo "  - Other users: {$otherCount}\n";
        }
    } else {
        echo "Defect-Related Actions: No related CRs found\n";
    }
    
    // Test 8: Dry run simulation
    echo "\nTest 8: Dry Run Simulation\n";
    echo str_repeat("-", 50) . "\n";
    
    if (count($relatedCrIds) > 0) {
        echo "If reassignment is executed, the following will happen:\n\n";
        
        // Calculate what would be updated
        $tables = ['change_request_statuses', 'logs', 'attachements_crs'];
        $totalUpdates = 0;
        
        foreach ($tables as $table) {
            $wouldUpdate = DB::table($table)
                ->whereIn('cr_id', $relatedCrIds)
                ->where('user_id', '!=', $ittools_user_id)
                ->count();
            
            echo "- {$table}: {$wouldUpdate} records would be updated\n";
            $totalUpdates += $wouldUpdate;
        }
        
        $crAssignments = DB::table('change_request')
            ->whereIn('id', $relatedCrIds)
            ->where(function($q) use ($ittools_user_id) {
                $q->where('developer_id', '!=', $ittools_user_id)
                  ->orWhere('tester_id', '!=', $ittools_user_id)
                  ->orWhere('designer_id', '!=', $ittools_user_id);
            })
            ->count();
        
        echo "- CR assignments: {$crAssignments} assignments would be updated\n";
        $totalUpdates += $crAssignments;
        
        echo "\nTotal records that would be updated: {$totalUpdates}\n";
        
        if ($totalUpdates > 0) {
            echo "⚠ WARNING: This will modify {$totalUpdates} records\n";
        } else {
            echo "✓ INFO: No records need updating (all already assigned to ITTools.support)\n";
        }
    } else {
        echo "No records to update (no related CRs found)\n";
    }
    
    // Test 9: Database integrity check
    echo "\nTest 9: Database Integrity Check\n";
    echo str_repeat("-", 50) . "\n";
    
    // Check for foreign key constraints
    echo "Checking table relationships...\n";
    
    $relationships = [
        'change_request_statuses.cr_id' => 'change_request.id',
        'logs.cr_id' => 'change_request.id',
        'attachements_crs.cr_id' => 'change_request.id',
        'defects.cr_id' => 'change_request.id'
    ];
    
    foreach ($relationships as $from => $to) {
        [$table, $column] = explode('.', $from);
        [$refTable, $refColumn] = explode('.', $to);
        
        $orphaned = DB::table($table)
            ->whereNotExists(function($query) use ($refTable, $refColumn, $table, $column) {
                $query->select(DB::raw(1))
                      ->from($refTable)
                      ->whereRaw("{$refTable}.{$refColumn} = {$table}.{$column}");
            })
            ->count();
        
        if ($orphaned === 0) {
            echo "✓ {$table}.{$column} -> {$refTable}.{$refColumn}: No orphaned records\n";
        } else {
            echo "⚠ {$table}.{$column} -> {$refTable}.{$refColumn}: {$orphaned} orphaned records\n";
        }
    }
    
    // Final summary
    echo "\n=== VALIDATION SUMMARY ===\n";
    echo str_repeat("=", 50) . "\n";
    
    $issues = [];
    
    if (!$itToolsUser) $issues[] = "ITTools.support user missing";
    if (!in_array('app_support', $columns)) $issues[] = "app_support column missing";
    if (count($appSupportApps) === 0) $issues[] = "No int.app.support applications";
    if (count($relatedCrIds) === 0) $issues[] = "No related CRs found";
    
    if (empty($issues)) {
        echo "✓ ALL TESTS PASSED\n";
        echo "✓ System is ready for reassignment\n";
        echo "✓ Found " . count($appSupportApps) . " int.app.support applications\n";
        echo "✓ Found " . count($relatedCrIds) . " related CRs\n";
        echo "\nYou can now safely run the ITTools_support_reassignment.sql script\n";
    } else {
        echo "✗ ISSUES FOUND:\n";
        foreach ($issues as $issue) {
            echo "  - {$issue}\n";
        }
        echo "\nPlease resolve these issues before running the reassignment\n";
    }
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
    exit(1);
}

echo "\nValidation completed.\n";
