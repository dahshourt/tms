<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Support\Facades\DB;

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== Running Correct Safe SQL Reassignment ===\n\n";

try {
    // Read the SQL file
    $sqlFile = __DIR__ . '/correct_safe_reassignment.sql';
    if (!file_exists($sqlFile)) {
        throw new Exception("SQL file not found: {$sqlFile}");
    }
    
    $sql = file_get_contents($sqlFile);
    
    echo "Executing correct safe SQL reassignment...\n";
    echo str_repeat("=", 50) . "\n";
    
    // Execute the SQL
    $results = DB::statement($sql);
    
    echo "SQL execution completed successfully.\n";
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
    exit(1);
}

echo "\nProcess completed.\n";
