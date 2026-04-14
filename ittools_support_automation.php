<?php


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
        // If audit_log table doesn't exist, create it
        if (str_contains($e->getMessage(), "doesn't exist")) {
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
