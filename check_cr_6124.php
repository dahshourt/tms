<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Check CR 6124
$cr = \App\Models\Change_request::where('id', 6124)->orWhere('cr_no', 6124)->first();

if ($cr) {
    echo "Found CR: " . $cr->id . " (CR No: " . $cr->cr_no . ")\n";
    echo "Application ID: " . $cr->application_id . "\n";
    echo "Workflow Type ID: " . $cr->workflow_type_id . "\n";
    echo "Division Manager: " . $cr->division_manager . "\n";
    
    // Get application details
    if ($cr->application_id) {
        $app = \App\Models\Application::find($cr->application_id);
        if ($app) {
            echo "Application Name: " . $app->name . "\n";
        }
    }
    
    // Check current status
    $currentStatus = \App\Models\Change_request_statuse::where('cr_id', $cr->id)->where('active', '1')->first();
    if ($currentStatus) {
        echo "Current Status ID: " . $currentStatus->new_status_id . "\n";
        $status = \App\Models\Statuses::find($currentStatus->new_status_id);
        if ($status) {
            echo "Current Status Name: " . $status->name . "\n";
        }
    }
    
    // Check which groups this CR belongs to
    echo "\nChecking group assignments...\n";
    
    // Check custom fields for tech_group_id
    $techGroupField = \App\Models\ChangeRequestCustomField::where('cr_id', $cr->id)
        ->where('custom_field_name', 'tech_group_id')
        ->first();
    
    if ($techGroupField) {
        echo "Tech Group ID from custom field: " . $techGroupField->custom_field_value . "\n";
        $techGroup = \App\Models\Group::find($techGroupField->custom_field_value);
        if ($techGroup) {
            echo "Tech Group Name: " . $techGroup->name . "\n";
        }
    }
    
    // Check application support group
    $appSupportGroup = \App\Models\Group::where('name', 'Application support')->first();
    if ($appSupportGroup) {
        echo "\nApplication Support Group ID: " . $appSupportGroup->id . "\n";
        
        // Check if this application is assigned to Application support group
        $groupApp = \App\Models\GroupApplication::where('group_id', $appSupportGroup->id)
            ->where('application_id', $cr->application_id)
            ->first();
            
        if ($groupApp) {
            echo "Application " . $cr->application_id . " is assigned to Application support group\n";
        } else {
            echo "Application " . $cr->application_id . " is NOT assigned to Application support group\n";
        }
    }
    
} else {
    echo "CR 6124 not found\n";
}
