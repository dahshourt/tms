<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Starting ITTools.support update process...\n";

try {
    // Step 1: Find all CRs related to int.app.support
    echo "Finding CRs related to int.app.support...\n";
    
    $intAppSupportCrIds = DB::table('change_request as cr')
        ->join('applications as app', 'cr.application_id', '=', 'app.id')
        ->where('app.app_support', 'int.app.support')
        ->pluck('cr.id');
    
    echo "Found " . count($intAppSupportCrIds) . " CRs related to int.app.support\n";
    
    if ($intAppSupportCrIds->isEmpty()) {
        echo "No CRs found for int.app.support. Exiting.\n";
        exit;
    }
    
    // Step 2: Find all actions/logs performed by ITTools.support for these CRs
    echo "Searching for actions performed by ITTools.support...\n";
    
    // Check change_request_statuses table
    $crStatusActions = DB::table('change_request_statuses')
        ->whereIn('cr_id', $intAppSupportCrIds)
        ->whereHas('user', function($query) {
            $query->where('email', 'ITTools.support');
        })
        ->with(['user', 'changeRequest'])
        ->get();
    
    echo "Found " . count($crStatusActions) . " actions in change_request_statuses\n";
    
    // Check logs table
    $logActions = DB::table('logs')
        ->whereIn('cr_id', $intAppSupportCrIds)
        ->whereHas('user', function($query) {
            $query->where('email', 'ITTools.support');
        })
        ->with(['user', 'changeRequest'])
        ->get();
    
    echo "Found " . count($logActions) . " actions in logs\n";
    
    // Check attachments
    $attachmentActions = DB::table('attachements_crs')
        ->whereIn('cr_id', $intAppSupportCrIds)
        ->whereHas('user', function($query) {
            $query->where('email', 'ITTools.support');
        })
        ->with(['user'])
        ->get();
    
    echo "Found " . count($attachmentActions) . " actions in attachements_crs\n";
    
    // Step 3: Display what we found before making changes
    $totalActions = count($crStatusActions) + count($logActions) + count($attachmentActions);
    echo "\nTotal actions found: $totalActions\n";
    
    if ($totalActions > 0) {
        echo "\nActions breakdown:\n";
        echo "- Change Request Statuses: " . count($crStatusActions) . "\n";
        echo "- Logs: " . count($logActions) . "\n";
        echo "- Attachments: " . count($attachmentActions) . "\n";
        
        echo "\nSample records found:\n";
        
        // Show some sample records
        if (!$crStatusActions->isEmpty()) {
            echo "\nChange Request Status samples:\n";
            foreach ($crStatusActions->take(3) as $action) {
                echo "CR ID: {$action->cr_id}, User: {$action->user->email}, Status ID: {$action->new_status_id}\n";
            }
        }
        
        if (!$logActions->isEmpty()) {
            echo "\nLog samples:\n";
            foreach ($logActions->take(3) as $action) {
                echo "CR ID: {$action->cr_id}, User: {$action->user->email}, Log: " . substr($action->log_text, 0, 50) . "...\n";
            }
        }
        
        echo "\nAll actions are already assigned to ITTools.support (same email).\n";
        echo "No reassignment needed as the source and target are the same.\n";
    } else {
        echo "No actions found for ITTools.support on int.app.support CRs.\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}

echo "\nProcess completed.\n";
