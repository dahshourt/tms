<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Support\Facades\DB;

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== Setting up int.app.support Applications ===\n\n";

try {
    // Applications that should be marked as int.app.support
    $intAppSupportApplications = [
        'Mobile application' => 7,
        'SSP mobile App' => 61, 
        'NetworkSupportTool' => 69,
        'WE HR Mobile App' => 96,
        'Data Cleanzing Mobile App' => 97
    ];
    
    echo "Marking applications as int.app.support (app_support = 1):\n";
    echo str_repeat("-", 50) . "\n";
    
    $updatedCount = 0;
    
    foreach ($intAppSupportApplications as $appName => $appId) {
        // Check if application exists
        $app = DB::table('applications')
            ->where('id', $appId)
            ->first();
        
        if ($app) {
            // Update app_support flag
            $updated = DB::table('applications')
                ->where('id', $appId)
                ->update(['app_support' => 1, 'updated_at' => now()]);
            
            if ($updated) {
                echo "✓ Updated: ID {$appId} - {$appName}\n";
                $updatedCount++;
            } else {
                echo "⚠ Already set: ID {$appId} - {$appName}\n";
            }
        } else {
            echo "✗ Not found: ID {$appId} - {$appName}\n";
        }
    }
    
    echo "\nUpdated {$updatedCount} applications\n";
    
    // Verify the setup
    echo "\n=== Verification ===\n";
    echo str_repeat("-", 50) . "\n";
    
    $appSupportApps = DB::table('applications')
        ->where('app_support', 1)
        ->get();
    
    echo "Applications with app_support = 1:\n";
    foreach ($appSupportApps as $app) {
        echo "- ID: {$app->id}, Name: {$app->name}\n";
    }
    
    // Check for related CRs
    $appIds = $appSupportApps->pluck('id');
    $relatedCrs = DB::table('change_request')
        ->whereIn('application_id', $appIds)
        ->get(['id', 'cr_no', 'title', 'application_name']);
    
    echo "\nRelated CRs found: " . count($relatedCrs) . "\n";
    foreach ($relatedCrs as $cr) {
        echo "- CR {$cr->cr_no}: {$cr->title} (App: {$cr->application_name})\n";
    }
    
    echo "\nSetup completed successfully!\n";
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
    exit(1);
}
