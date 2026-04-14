-- Correct Safe ITTools.support Reassignment SQL Script
-- This script safely moves all actions done on int.app.support CRs to ITTools.support user

-- Start transaction for safety
START TRANSACTION;

-- Step 1: Find ITTools.support user ID dynamically
SET @ittools_user_id = (SELECT id FROM users WHERE email = 'ITTools.support' LIMIT 1);
SET @ittools_email = 'ITTools.support';

-- Verify the user was found
SELECT @ittools_user_id as ittools_user_id;

-- Step 2: Find int.app.support applications
CREATE TEMPORARY TABLE temp_int_app_support_apps AS
SELECT id FROM applications WHERE app_support = 1;

-- Step 3: Find related CRs
CREATE TEMPORARY TABLE temp_int_app_support_crs AS
SELECT id FROM change_request WHERE application_id IN (SELECT id FROM temp_int_app_support_apps);

-- Step 4: Pre-reassignment counts
SELECT 'PRE-REASSIGNMENT COUNTS' as phase;
SELECT 
    (SELECT COUNT(*) FROM change_request_statuses WHERE cr_id IN (SELECT id FROM temp_int_app_support_crs) AND user_id != @ittools_user_id) as statuses_to_update,
    (SELECT COUNT(*) FROM logs WHERE cr_id IN (SELECT id FROM temp_int_app_support_crs) AND user_id != @ittools_user_id) as logs_to_update,
    (SELECT COUNT(*) FROM attachements_crs WHERE cr_id IN (SELECT id FROM temp_int_app_support_crs) AND user_id != @ittools_user_id) as attachments_to_update;

-- Step 5: Execute reassignment
SELECT 'EXECUTING REASSIGNMENT' as phase;

-- Update change_request_statuses
UPDATE change_request_statuses 
SET user_id = @ittools_user_id, updated_at = NOW()
WHERE cr_id IN (SELECT id FROM temp_int_app_support_crs)
AND user_id != @ittools_user_id;

-- Update logs
UPDATE logs 
SET user_id = @ittools_user_id, updated_at = NOW()
WHERE cr_id IN (SELECT id FROM temp_int_app_support_crs)
AND user_id != @ittools_user_id;

-- Update attachements_crs
UPDATE attachements_crs 
SET user_id = @ittools_user_id, updated_at = NOW()
WHERE cr_id IN (SELECT id FROM temp_int_app_support_crs)
AND user_id != @ittools_user_id;

-- Update CR assignments
UPDATE change_request 
SET developer_id = @ittools_user_id, updated_at = NOW()
WHERE id IN (SELECT id FROM temp_int_app_support_crs)
AND developer_id IS NOT NULL AND developer_id != @ittools_user_id;

UPDATE change_request 
SET tester_id = @ittools_user_id, updated_at = NOW()
WHERE id IN (SELECT id FROM temp_int_app_support_crs)
AND tester_id IS NOT NULL AND tester_id != @ittools_user_id;

UPDATE change_request 
SET designer_id = @ittools_user_id, updated_at = NOW()
WHERE id IN (SELECT id FROM temp_int_app_support_crs)
AND designer_id IS NOT NULL AND designer_id != @ittools_user_id;

-- Step 6: Post-reassignment verification
SELECT 'POST-REASSIGNMENT VERIFICATION' as phase;
SELECT 
    (SELECT COUNT(*) FROM change_request_statuses WHERE cr_id IN (SELECT id FROM temp_int_app_support_crs) AND user_id != @ittools_user_id) as remaining_statuses,
    (SELECT COUNT(*) FROM logs WHERE cr_id IN (SELECT id FROM temp_int_app_support_crs) AND user_id != @ittools_user_id) as remaining_logs,
    (SELECT COUNT(*) FROM attachements_crs WHERE cr_id IN (SELECT id FROM temp_int_app_support_crs) AND user_id != @ittools_user_id) as remaining_attachments;

-- Step 7: Summary
SELECT 'FINAL SUMMARY' as phase;
SELECT 
    @ittools_user_id as ittools_user_id,
    (SELECT COUNT(*) FROM temp_int_app_support_apps) as int_app_support_applications,
    (SELECT COUNT(*) FROM temp_int_app_support_crs) as related_crs;

-- Clean up temporary tables
DROP TEMPORARY TABLE temp_int_app_support_apps;
DROP TEMPORARY TABLE temp_int_app_support_crs;

-- Commit transaction
COMMIT;

SELECT 'REASSIGNMENT COMPLETED SUCCESSFULLY' as final_status;
