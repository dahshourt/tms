-- Safe ITTools.support Reassignment SQL Script
-- This script safely moves all actions done on int.app.support CRs to ITTools.support user
-- Includes comprehensive validation and error handling

-- Set up error handling
SET @start_time = NOW();
SET @error_occurred = 0;

-- Create error handler
DECLARE EXIT HANDLER FOR SQLEXCEPTION 
BEGIN
    SET @error_occurred = 1;
    ROLLBACK;
    SELECT 'ERROR: Reassignment failed due to SQL exception' as status;
    SELECT ERROR_MESSAGE() as error_message;
END;

-- Start transaction for safety
START TRANSACTION;

-- Step 1: Find ITTools.support user ID dynamically
SELECT 'Step 1: Finding ITTools.support user...' as status;

SET @ittools_user_id = (SELECT id FROM users WHERE email = 'ITTools.support' LIMIT 1);
SET @ittools_email = 'ITTools.support';

-- Verify the user was found
SELECT @ittools_user_id as ittools_user_id;

IF @ittools_user_id IS NULL THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'ITTools.support user not found in database';
END IF;

SELECT '✓ ITTools.support user found' as status;

-- Step 2: Verify app_support column exists
SELECT 'Step 2: Verifying app_support column...' as status;

SET @column_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'applications' 
    AND COLUMN_NAME = 'app_support'
);

IF @column_exists = 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'app_support column does not exist in applications table';
END IF;

SELECT '✓ app_support column verified' as status;

-- Step 3: Find int.app.support applications
SELECT 'Step 3: Finding int.app.support applications...' as status;

CREATE TEMPORARY TABLE temp_int_app_support_apps AS
SELECT id, name 
FROM applications 
WHERE app_support = 1;

SET @app_count = (SELECT COUNT(*) FROM temp_int_app_support_apps);
SELECT @app_count as int_app_support_applications;

IF @app_count = 0 THEN
    DROP TEMPORARY TABLE temp_int_app_support_apps;
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'No applications found with app_support = 1';
END IF;

SELECT '✓ Found int.app.support applications' as status;

-- Step 4: Find related CRs
SELECT 'Step 4: Finding related CRs...' as status;

CREATE TEMPORARY TABLE temp_int_app_support_crs AS
SELECT cr.id, cr.cr_no, cr.title, cr.application_name
FROM change_request cr
INNER JOIN temp_int_app_support_apps apps ON cr.application_id = apps.id;

SET @cr_count = (SELECT COUNT(*) FROM temp_int_app_support_crs);
SELECT @cr_count as related_crs;

IF @cr_count = 0 THEN
    DROP TEMPORARY TABLE temp_int_app_support_apps;
    DROP TEMPORARY TABLE temp_int_app_support_crs;
    SELECT 'INFO: No CRs found related to int.app.support applications' as status;
    SELECT 'No reassignment needed' as result;
    COMMIT;
    SELECT CONCAT('Process completed in ', TIMESTAMPDIFF(SECOND, @start_time, NOW()), ' seconds') as duration;
    LEAVE;
END IF;

SELECT '✓ Found related CRs' as status;

-- Step 5: Pre-reassignment verification
SELECT 'Step 5: Pre-reassignment verification...' as status;

-- Count records that need reassignment
SELECT 
    'Pre-reassignment counts' as phase,
    (SELECT COUNT(*) FROM change_request_statuses WHERE cr_id IN (SELECT id FROM temp_int_app_support_crs) AND user_id != @ittools_user_id) as statuses_to_update,
    (SELECT COUNT(*) FROM logs WHERE cr_id IN (SELECT id FROM temp_int_app_support_crs) AND user_id != @ittools_user_id) as logs_to_update,
    (SELECT COUNT(*) FROM attachements_crs WHERE cr_id IN (SELECT id FROM temp_int_app_support_crs) AND user_id != @ittools_user_id) as attachments_to_update;

SET @total_to_update = (
    (SELECT COUNT(*) FROM change_request_statuses WHERE cr_id IN (SELECT id FROM temp_int_app_support_crs) AND user_id != @ittools_user_id) +
    (SELECT COUNT(*) FROM logs WHERE cr_id IN (SELECT id FROM temp_int_app_support_crs) AND user_id != @ittools_user_id) +
    (SELECT COUNT(*) FROM attachements_crs WHERE cr_id IN (SELECT id FROM temp_int_app_support_crs) AND user_id != @ittools_user_id)
);

IF @total_to_update = 0 THEN
    DROP TEMPORARY TABLE temp_int_app_support_apps;
    DROP TEMPORARY TABLE temp_int_app_support_crs;
    SELECT 'INFO: All records already assigned to ITTools.support' as status;
    SELECT 'No reassignment needed' as result;
    COMMIT;
    SELECT CONCAT('Process completed in ', TIMESTAMPDIFF(SECOND, @start_time, NOW()), ' seconds') as duration;
    LEAVE;
END IF;

SELECT CONCAT('Will update ', @total_to_update, ' records') as status;

-- Step 6: Execute reassignment
SELECT 'Step 6: Executing reassignment...' as status;

-- Update change_request_statuses
UPDATE change_request_statuses 
SET user_id = @ittools_user_id,
    updated_at = NOW()
WHERE cr_id IN (SELECT id FROM temp_int_app_support_crs)
AND user_id != @ittools_user_id;

SET @updated_statuses = ROW_COUNT();
SELECT CONCAT('Updated ', @updated_statuses, ' status actions') as status;

-- Update logs
UPDATE logs 
SET user_id = @ittools_user_id,
    updated_at = NOW()
WHERE cr_id IN (SELECT id FROM temp_int_app_support_crs)
AND user_id != @ittools_user_id;

SET @updated_logs = ROW_COUNT();
SELECT CONCAT('Updated ', @updated_logs, ' log actions') as status;

-- Update attachements_crs
UPDATE attachements_crs 
SET user_id = @ittools_user_id,
    updated_at = NOW()
WHERE cr_id IN (SELECT id FROM temp_int_app_support_crs)
AND user_id != @ittools_user_id;

SET @updated_attachments = ROW_COUNT();
SELECT CONCAT('Updated ', @updated_attachments, ' attachment actions') as status;

-- Update CR assignments
UPDATE change_request 
SET developer_id = @ittools_user_id,
    updated_at = NOW()
WHERE id IN (SELECT id FROM temp_int_app_support_crs)
AND developer_id IS NOT NULL
AND developer_id != @ittools_user_id;

SET @updated_developer = ROW_COUNT();

UPDATE change_request 
SET tester_id = @ittools_user_id,
    updated_at = NOW()
WHERE id IN (SELECT id FROM temp_int_app_support_crs)
AND tester_id IS NOT NULL
AND tester_id != @ittools_user_id;

SET @updated_tester = ROW_COUNT();

UPDATE change_request 
SET designer_id = @ittools_user_id,
    updated_at = NOW()
WHERE id IN (SELECT id FROM temp_int_app_support_crs)
AND designer_id IS NOT NULL
AND designer_id != @ittools_user_id;

SET @updated_designer = ROW_COUNT();

SELECT CONCAT('Updated ', @updated_developer, ' developer assignments') as status;
SELECT CONCAT('Updated ', @updated_tester, ' tester assignments') as status;
SELECT CONCAT('Updated ', @updated_designer, ' designer assignments') as status;

-- Update assignment_user_id in change_request_statuses
UPDATE change_request_statuses 
SET assignment_user_id = @ittools_user_id,
    updated_at = NOW()
WHERE cr_id IN (SELECT id FROM temp_int_app_support_crs)
AND assignment_user_id IS NOT NULL
AND assignment_user_id != @ittools_user_id;

SET @updated_assignment_user = ROW_COUNT();
SELECT CONCAT('Updated ', @updated_assignment_user, ' assignment_user_id fields') as status;

-- Step 7: Post-reassignment verification
SELECT 'Step 7: Post-reassignment verification...' as status;

-- Verify no records remain with other users
SET @remaining_statuses = (SELECT COUNT(*) FROM change_request_statuses WHERE cr_id IN (SELECT id FROM temp_int_app_support_crs) AND user_id != @ittools_user_id);
SET @remaining_logs = (SELECT COUNT(*) FROM logs WHERE cr_id IN (SELECT id FROM temp_int_app_support_crs) AND user_id != @ittools_user_id);
SET @remaining_attachments = (SELECT COUNT(*) FROM attachements_crs WHERE cr_id IN (SELECT id FROM temp_int_app_support_crs) AND user_id != @ittools_user_id);

SET @total_remaining = @remaining_statuses + @remaining_logs + @remaining_attachments;

SELECT 
    'Post-reassignment verification' as phase,
    @remaining_statuses as remaining_statuses,
    @remaining_logs as remaining_logs,
    @remaining_attachments as remaining_attachments,
    @total_remaining as total_remaining;

-- Step 8: Final summary
SELECT 'Step 8: Final summary...' as status;

SET @total_updated = @updated_statuses + @updated_logs + @updated_attachments + @updated_developer + @updated_tester + @updated_designer + @updated_assignment_user;

SELECT 
    'Reassignment Summary' as report_type,
    @ittools_user_id as ittools_user_id,
    @ittools_email as ittools_email,
    @app_count as int_app_support_applications,
    @cr_count as related_crs,
    @total_updated as total_records_updated,
    @total_remaining as records_remaining_with_others,
    CASE 
        WHEN @total_remaining = 0 THEN 'SUCCESS'
        ELSE 'INCOMPLETE'
    END as reassignment_status;

-- Clean up temporary tables
DROP TEMPORARY TABLE temp_int_app_support_apps;
DROP TEMPORARY TABLE temp_int_app_support_crs;

-- Step 9: Commit or rollback based on results
IF @total_remaining = 0 THEN
    COMMIT;
    SELECT '✓ REASSIGNMENT COMPLETED SUCCESSFULLY' as final_status;
    SELECT '✓ All int.app.support actions now assigned to ITTools.support' as result;
ELSE
    ROLLBACK;
    SELECT '✗ REASSIGNMENT FAILED' as final_status;
    SELECT CONCAT('✗ ', @total_remaining, ' records still assigned to other users') as result;
    SET @error_occurred = 1;
END IF;

-- Final status
SELECT 
    CASE 
        WHEN @error_occurred = 0 THEN 'COMPLETED'
        ELSE 'FAILED'
    END as execution_status,
    CONCAT('Process completed in ', TIMESTAMPDIFF(SECOND, @start_time, NOW()), ' seconds') as duration;
