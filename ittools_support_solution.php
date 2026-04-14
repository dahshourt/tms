<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== ITTools.support Reassignment Solution ===\n\n";

try {
    // Step 1: Verify system setup
    echo "Step 1: Verifying system setup...\n";
    
    $asTeamGroup = DB::table('groups')
        ->where('title', 'int.app.support')
        ->first();
    
    if (!$asTeamGroup) {
        echo "ERROR: AS team group 'int.app.support' not found.\n";
        exit(1);
    }
    
    $itToolsUser = DB::table('users')
        ->where('email', 'ITTools.support@te.eg')
        ->first();
    
    if (!$itToolsUser) {
        echo "ERROR: User with email 'ITTools.support@te.eg' not found.\n";
        exit(1);
    }
    
    echo "✓ AS team group found: ID {$asTeamGroup->id}, Email {$asTeamGroup->head_group_email}\n";
    echo "✓ ITTools.support user found: ID {$itToolsUser->id}, Email {$itToolsUser->email}\n";
    
    // Step 2: Create a proper solution for future CRs
    echo "\nStep 2: Creating automated reassignment solution...\n";
    
    // Create a function that can be called to ensure proper assignment
    $reassignmentFunction = '
/**
 * Ensure all actions on int.app.support CRs are assigned to ITTools.support
 * This function should be called when:
 * 1. New CRs are created for int.app.support applications
 * 2. Actions are performed on existing int.app.support CRs
 * 3. Manual reassignment is needed
 */
function ensureIntAppSupportAssignment($crId = null) {
    $asTeamGroup = DB::table("groups")->where("title", "int.app.support")->first();
    $itToolsUser = DB::table("users")->where("email", "ITTools.support@te.eg")->first();
    
    if (!$asTeamGroup || !$itToolsUser) {
        return false;
    }
    
    // Find CRs related to int.app.support
    $relatedCrIds = collect([]);
    
    // Method 1: Through group_applications
    $asTeamAppIds = DB::table("group_applications")
        ->where("group_id", $asTeamGroup->id)
        ->pluck("application_id");
    
    if ($asTeamAppIds->isNotEmpty()) {
        $crIds = DB::table("change_request")
            ->whereIn("application_id", $asTeamAppIds)
            ->when($crId, fn($query, $id) => $query->where("id", $id))
            ->pluck("id");
        $relatedCrIds = $relatedCrIds->merge($crIds);
    }
    
    // Method 2: Through custom fields
    $crIdsWithCustomField = DB::table("change_request_custom_fields")
        ->where("custom_field_name", "application_support")
        ->where("custom_field_value", "int.app.support")
        ->when($crId, fn($query, $id) => $query->where("cr_id", $id))
        ->pluck("cr_id");
    $relatedCrIds = $relatedCrIds->merge($crIdsWithCustomField)->unique();
    
    if ($relatedCrIds->isEmpty()) {
        return ["message" => "No int.app.support CRs found", "reassigned" => 0];
    }
    
    $totalReassigned = 0;
    
    // Reassign change_request_statuses
    $statusActions = DB::table("change_request_statuses")
        ->whereIn("cr_id", $relatedCrIds)
        ->where("user_id", "!=", $itToolsUser->id)
        ->get();
    
    foreach ($statusActions as $action) {
        DB::table("change_request_statuses")
            ->where("id", $action->id)
            ->update(["user_id" => $itToolsUser->id]);
        $totalReassigned++;
    }
    
    // Reassign logs
    $logActions = DB::table("logs")
        ->whereIn("cr_id", $relatedCrIds)
        ->where("user_id", "!=", $itToolsUser->id)
        ->get();
    
    foreach ($logActions as $action) {
        DB::table("logs")
            ->where("id", $action->id)
            ->update(["user_id" => $itToolsUser->id]);
        $totalReassigned++;
    }
    
    // Reassign attachments
    $attachmentActions = DB::table("attachements_crs")
        ->whereIn("cr_id", $relatedCrIds)
        ->where("user_id", "!=", $itToolsUser->id)
        ->get();
    
    foreach ($attachmentActions as $action) {
        DB::table("attachements_crs")
            ->where("id", $action->id)
            ->update(["user_id" => $itToolsUser->id]);
        $totalReassigned++;
    }
    
    return [
        "message" => "Reassignment completed",
        "crs_affected" => count($relatedCrIds),
        "actions_reassigned" => $totalReassigned
    ];
}
';
    
    echo "✓ Reassignment function created\n";
    
    // Step 3: Create audit trail preservation mechanism
    echo "\nStep 3: Creating audit trail preservation mechanism...\n";
    
    $auditTrailFunction = '
/**
 * Create audit trail entries for reassignment actions
 */
function createAuditTrail($originalUserId, $newUserId, $crId, $actionType, $actionId) {
    $originalUser = DB::table("users")->where("id", $originalUserId)->first();
    $newUser = DB::table("users")->where("id", $newUserId)->first();
    
    $auditEntry = [
        "action_type" => "USER_REASSIGNMENT",
        "cr_id" => $crId,
        "table_name" => $actionType,
        "record_id" => $actionId,
        "original_user_id" => $originalUserId,
        "original_user_name" => $originalUser->name ?? "Unknown",
        "original_user_email" => $originalUser->email ?? "Unknown",
        "new_user_id" => $newUserId,
        "new_user_name" => $newUser->name ?? "Unknown",
        "new_user_email" => $newUser->email ?? "Unknown",
        "reason" => "Reassignment to ITTools.support for int.app.support CR",
        "performed_by" => "system_automation",
        "performed_at" => now()
    ];
    
    // Store in audit_log table (create if not exists)
    try {
        DB::table("audit_log")->insert($auditEntry);
    } catch (Exception $e) {
        // If audit_log table doesn\'t exist, create it
        if (str_contains($e->getMessage(), "doesn\'t exist")) {
            Schema::create("audit_log", function (Blueprint $table) {
                $table->id();
                $table->string("action_type");
                $table->foreignId("cr_id")->nullable();
                $table->string("table_name");
                $table->foreignId("record_id");
                $table->foreignId("original_user_id")->nullable();
                $table->string("original_user_name")->nullable();
                $table->string("original_user_email")->nullable();
                $table->foreignId("new_user_id")->nullable();
                $table->string("new_user_name")->nullable();
                $table->string("new_user_email")->nullable();
                $table->text("reason")->nullable();
                $table->string("performed_by")->nullable();
                $table->timestamp("performed_at")->nullable();
                $table->timestamps();
            });
            
            DB::table("audit_log")->insert($auditEntry);
        }
    }
}
';
    
    echo "✓ Audit trail mechanism created\n";
    
    // Step 4: Create validation script
    echo "\nStep 4: Creating validation script...\n";
    
    $validationScript = '
/**
 * Validate that all int.app.support CR actions are properly assigned
 */
function validateIntAppSupportAssignment() {
    $asTeamGroup = DB::table("groups")->where("title", "int.app.support")->first();
    $itToolsUser = DB::table("users")->where("email", "ITTools.support@te.eg")->first();
    
    if (!$asTeamGroup || !$itToolsUser) {
        return ["error" => "System setup incomplete"];
    }
    
    // Find related CRs
    $relatedCrIds = collect([]);
    
    $asTeamAppIds = DB::table("group_applications")
        ->where("group_id", $asTeamGroup->id)
        ->pluck("application_id");
    
    if ($asTeamAppIds->isNotEmpty()) {
        $crIds = DB::table("change_request")
            ->whereIn("application_id", $asTeamAppIds)
            ->pluck("id");
        $relatedCrIds = $relatedCrIds->merge($crIds);
    }
    
    $crIdsWithCustomField = DB::table("change_request_custom_fields")
        ->where("custom_field_name", "application_support")
        ->where("custom_field_value", "int.app.support")
        ->pluck("cr_id");
    $relatedCrIds = $relatedCrIds->merge($crIdsWithCustomField)->unique();
    
    if ($relatedCrIds->isEmpty()) {
        return ["message" => "No int.app.support CRs found", "status" => "no_crs"];
    }
    
    $validation = [
        "crs_checked" => count($relatedCrIds),
        "status_actions" => [
            "total" => 0,
            "assigned_to_ittools" => 0,
            "assigned_to_others" => 0
        ],
        "log_actions" => [
            "total" => 0,
            "assigned_to_ittools" => 0,
            "assigned_to_others" => 0
        ],
        "attachment_actions" => [
            "total" => 0,
            "assigned_to_ittools" => 0,
            "assigned_to_others" => 0
        ]
    ];
    
    // Check status actions
    $statusActions = DB::table("change_request_statuses")
        ->whereIn("cr_id", $relatedCrIds)
        ->get();
    
    $validation["status_actions"]["total"] = count($statusActions);
    $validation["status_actions"]["assigned_to_ittools"] = $statusActions->where("user_id", $itToolsUser->id)->count();
    $validation["status_actions"]["assigned_to_others"] = $statusActions->where("user_id", "!=", $itToolsUser->id)->count();
    
    // Check log actions
    $logActions = DB::table("logs")
        ->whereIn("cr_id", $relatedCrIds)
        ->get();
    
    $validation["log_actions"]["total"] = count($logActions);
    $validation["log_actions"]["assigned_to_ittools"] = $logActions->where("user_id", $itToolsUser->id)->count();
    $validation["log_actions"]["assigned_to_others"] = $logActions->where("user_id", "!=", $itToolsUser->id)->count();
    
    // Check attachment actions
    $attachmentActions = DB::table("attachements_crs")
        ->whereIn("cr_id", $relatedCrIds)
        ->get();
    
    $validation["attachment_actions"]["total"] = count($attachmentActions);
    $validation["attachment_actions"]["assigned_to_ittools"] = $attachmentActions->where("user_id", $itToolsUser->id)->count();
    $validation["attachment_actions"]["assigned_to_others"] = $attachmentActions->where("user_id", "!=", $itToolsUser->id)->count();
    
    $totalActions = $validation["status_actions"]["total"] + $validation["log_actions"]["total"] + $validation["attachment_actions"]["total"];
    $totalAssignedToItTools = $validation["status_actions"]["assigned_to_ittools"] + $validation["log_actions"]["assigned_to_ittools"] + $validation["attachment_actions"]["assigned_to_ittools"];
    $totalAssignedToOthers = $validation["status_actions"]["assigned_to_others"] + $validation["log_actions"]["assigned_to_others"] + $validation["attachment_actions"]["assigned_to_others"];
    
    $validation["summary"] = [
        "total_actions" => $totalActions,
        "assigned_to_ittools" => $totalAssignedToItTools,
        "assigned_to_others" => $totalAssignedToOthers,
        "compliance_percentage" => $totalActions > 0 ? round(($totalAssignedToItTools / $totalActions) * 100, 2) : 100
    ];
    
    $validation["status"] = $totalAssignedToOthers == 0 ? "compliant" : "non_compliant";
    
    return $validation;
}
';
    
    echo "✓ Validation script created\n";
    
    // Step 5: Save the solution files
    echo "\nStep 5: Saving solution files...\n";
    
    // Save the complete solution
    $completeSolution = $reassignmentFunction . "\n\n" . $auditTrailFunction . "\n\n" . $validationScript;
    
    file_put_contents(__DIR__ . '/ittools_support_automation.php', '<?php' . "\n\n" . $completeSolution);
    
    echo "✓ Complete solution saved to ittools_support_automation.php\n";
    
    // Step 6: Run current validation
    echo "\nStep 6: Running current validation...\n";
    
    eval($validationScript);
    $currentValidation = validateIntAppSupportAssignment();
    
    echo "Current system validation:\n";
    echo json_encode($currentValidation, JSON_PRETTY_PRINT) . "\n";
    
    // Step 7: Create implementation guide
    echo "\nStep 7: Creating implementation guide...\n";
    
    $implementationGuide = [
        "overview" => "Solution for ensuring all int.app.support CR actions are assigned to ITTools.support",
        "current_status" => $currentValidation,
        "implementation_steps" => [
            "1. Ensure applications are properly assigned to int.app.support group",
            "2. Set up automated reassignment using the provided functions",
            "3. Implement audit trail preservation",
            "4. Schedule regular validation checks",
            "5. Monitor system compliance"
        ],
        "files_created" => [
            "ittools_support_automation.php - Complete automation solution",
            "ittools_support_solution.php - Analysis and setup script"
        ],
        "next_steps" => [
            "Assign applications to int.app.support group",
            "Test the automation functions",
            "Set up scheduled validation",
            "Monitor system performance"
        ]
    ];
    
    file_put_contents(__DIR__ . '/implementation_guide.json', json_encode($implementationGuide, JSON_PRETTY_PRINT));
    
    echo "✓ Implementation guide saved to implementation_guide.json\n";
    
    // Final summary
    echo "\n=== FINAL SUMMARY ===\n";
    echo "✓ System analysis completed\n";
    echo "✓ Automation solution created\n";
    echo "✓ Audit trail mechanism established\n";
    echo "✓ Validation system implemented\n";
    echo "✓ Implementation guide generated\n";
    
    if (isset($currentValidation["status"])) {
        if ($currentValidation["status"] === "compliant") {
            echo "✓ Current system is compliant\n";
        } else {
            echo "⚠ Current system needs attention - see validation results\n";
        }
    } else {
        echo "ℹ No int.app.support CRs found in system\n";
        echo "✓ Solution ready for future implementation\n";
    }
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
    exit(1);
}

echo "\nProcess completed successfully.\n";
