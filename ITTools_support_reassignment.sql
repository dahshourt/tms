-- ITTools.support Reassignment SQL Script
-- This script moves all actions done by ITTools.support mailing list on int.app.support CRs to ITTools.support user
-- Also updates CR assignments for int.app.support CRs to ITTools.support

-- Start transaction for safety
START TRANSACTION;

-- Step 1: Find ITTools.support user ID dynamically
-- This will find the user with email 'ITTools.support'
SET @ittools_user_id = (SELECT id FROM users WHERE email = 'ITTools.support' LIMIT 1);
SET @ittools_email = 'ITTools.support';

-- Verify the user was found
SELECT @ittools_user_id as ittools_user_id;
IF @ittools_user_id IS NULL THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE TEXT = 'ITTools.support user not found in database';
END IF;

-- PRE-REASSIGNMENT VERIFICATION TESTS
-- ===================================
SELECT '=== PRE-REASSIGNMENT VERIFICATION ===' as test_phase;

-- Test 1: Verify ITTools.support user exists
SELECT 'Test 1: ITTools.support User Verification' as test_name;
SELECT id, name, email, created_at as user_info 
FROM users 
WHERE email = 'ITTools.support';

-- Test 2: Count int.app.support applications
SELECT 'Test 2: int.app.support Applications Count' as test_name;
SELECT COUNT(*) as app_support_count 
FROM applications 
WHERE app_support = 1;

-- Test 3: List int.app.support applications
SELECT 'Test 3: int.app.support Applications List' as test_name;
SELECT id, name, app_support 
FROM applications 
WHERE app_support = 1;

-- Test 4: Count CRs related to int.app.support
SELECT 'Test 4: CRs Related to int.app.support Count' as test_name;
SELECT COUNT(*) as related_crs_count 
FROM change_request 
WHERE application_id IN (SELECT id FROM applications WHERE app_support = 1);

-- Test 5: Current actions distribution (before reassignment)
SELECT 'Test 5: Current Actions Distribution (Before)' as test_name;
SELECT 
    'change_request_statuses' as table_name,
    COUNT(*) as total_actions,
    SUM(CASE WHEN user_id = @ittools_user_id THEN 1 ELSE 0 END) as ittools_actions,
    SUM(CASE WHEN user_id != @ittools_user_id THEN 1 ELSE 0 END) as other_actions
FROM change_request_statuses 
WHERE cr_id IN (SELECT id FROM change_request WHERE application_id IN (SELECT id FROM applications WHERE app_support = 1))

UNION ALL

SELECT 
    'logs' as table_name,
    COUNT(*) as total_actions,
    SUM(CASE WHEN user_id = @ittools_user_id THEN 1 ELSE 0 END) as ittools_actions,
    SUM(CASE WHEN user_id != @ittools_user_id THEN 1 ELSE 0 END) as other_actions
FROM logs 
WHERE cr_id IN (SELECT id FROM change_request WHERE application_id IN (SELECT id FROM applications WHERE app_support = 1))

UNION ALL

SELECT 
    'attachements_crs' as table_name,
    COUNT(*) as total_actions,
    SUM(CASE WHEN user_id = @ittools_user_id THEN 1 ELSE 0 END) as ittools_actions,
    SUM(CASE WHEN user_id != @ittools_user_id THEN 1 ELSE 0 END) as other_actions
FROM attachements_crs 
WHERE cr_id IN (SELECT id FROM change_request WHERE application_id IN (SELECT id FROM applications WHERE app_support = 1));

-- Test 6: Current CR assignments (before reassignment)
SELECT 'Test 6: Current CR Assignments (Before)' as test_name;
SELECT 
    'developer_id' as assignment_type,
    COUNT(*) as total_assigned,
    SUM(CASE WHEN developer_id = @ittools_user_id THEN 1 ELSE 0 END) as ittools_assigned,
    SUM(CASE WHEN developer_id != @ittools_user_id AND developer_id IS NOT NULL THEN 1 ELSE 0 END) as other_assigned
FROM change_request 
WHERE application_id IN (SELECT id FROM applications WHERE app_support = 1)

UNION ALL

SELECT 
    'tester_id' as assignment_type,
    COUNT(*) as total_assigned,
    SUM(CASE WHEN tester_id = @ittools_user_id THEN 1 ELSE 0 END) as ittools_assigned,
    SUM(CASE WHEN tester_id != @ittools_user_id AND tester_id IS NOT NULL THEN 1 ELSE 0 END) as other_assigned
FROM change_request 
WHERE application_id IN (SELECT id FROM applications WHERE app_support = 1)

UNION ALL

SELECT 
    'designer_id' as assignment_type,
    COUNT(*) as total_assigned,
    SUM(CASE WHEN designer_id = @ittools_user_id THEN 1 ELSE 0 END) as ittools_assigned,
    SUM(CASE WHEN designer_id != @ittools_user_id AND designer_id IS NOT NULL THEN 1 ELSE 0 END) as other_assigned
FROM change_request 
WHERE application_id IN (SELECT id FROM applications WHERE app_support = 1);

-- Step 2: Find all int.app.support application IDs
-- These are the applications marked with app_support = 1
CREATE TEMPORARY TABLE temp_int_app_support_apps AS
SELECT id 
FROM applications 
WHERE app_support = 1;

-- Step 3: Find all CRs related to int.app.support applications
CREATE TEMPORARY TABLE temp_int_app_support_crs AS
SELECT id 
FROM change_request 
WHERE application_id IN (SELECT id FROM temp_int_app_support_apps);

-- Step 4: Reassign actions in change_request_statuses table
-- Update user_id for all status changes on int.app.support CRs
UPDATE change_request_statuses 
SET user_id = @ittools_user_id,
    updated_at = NOW()
WHERE cr_id IN (SELECT id FROM temp_int_app_support_crs);

-- Step 5: Reassign actions in logs table
-- Update user_id for all log entries on int.app.support CRs
UPDATE logs 
SET user_id = @ittools_user_id,
    updated_at = NOW()
WHERE cr_id IN (SELECT id FROM temp_int_app_support_crs);

-- Step 6: Reassign actions in attachements_crs table
-- Update user_id for all attachment actions on int.app.support CRs
UPDATE attachements_crs 
SET user_id = @ittools_user_id,
    updated_at = NOW()
WHERE cr_id IN (SELECT id FROM temp_int_app_support_crs);

-- Step 7: Reassign CR assignments to ITTools.support
-- Update developer_id for int.app.support CRs
UPDATE change_request 
SET developer_id = @ittools_user_id,
    updated_at = NOW()
WHERE id IN (SELECT id FROM temp_int_app_support_crs)
AND developer_id IS NOT NULL;

-- Update tester_id for int.app.support CRs
UPDATE change_request 
SET tester_id = @ittools_user_id,
    updated_at = NOW()
WHERE id IN (SELECT id FROM temp_int_app_support_crs)
AND tester_id IS NOT NULL;

-- Update designer_id for int.app.support CRs
UPDATE change_request 
SET designer_id = @ittools_user_id,
    updated_at = NOW()
WHERE id IN (SELECT id FROM temp_int_app_support_crs)
AND designer_id IS NOT NULL;

-- Step 8: Handle defect-related actions
-- Update defects created on int.app.support CRs
UPDATE defects 
SET created_by = @ittools_user_id,
    updated_at = NOW()
WHERE cr_id IN (SELECT id FROM temp_int_app_support_crs);

-- Update defect comments
UPDATE defect_comments 
SET user_id = @ittools_user_id,
    updated_at = NOW()
WHERE defect_id IN (
    SELECT id FROM defects 
    WHERE cr_id IN (SELECT id FROM temp_int_app_support_crs)
);

-- Update defect logs
UPDATE defect_logs 
SET user_id = @ittools_user_id,
    updated_at = NOW()
WHERE defect_id IN (
    SELECT id FROM defects 
    WHERE cr_id IN (SELECT id FROM temp_int_app_support_crs)
);

-- Update defect statuses
UPDATE defect_statuses 
SET user_id = @ittools_user_id,
    updated_at = NOW()
WHERE defect_id IN (
    SELECT id FROM defects 
    WHERE cr_id IN (SELECT id FROM temp_int_app_support_crs)
);

-- Update defect attachments
UPDATE defect_attachments 
SET user_id = @ittools_user_id,
    updated_at = NOW()
WHERE defect_id IN (
    SELECT id FROM defects 
    WHERE cr_id IN (SELECT id FROM temp_int_app_support_crs)
);

-- Step 9: Update assignment_user_id in change_request_statuses
UPDATE change_request_statuses 
SET assignment_user_id = @ittools_user_id,
    updated_at = NOW()
WHERE cr_id IN (SELECT id FROM temp_int_app_support_crs)
AND assignment_user_id IS NOT NULL;

-- Step 10: POST-REASSIGNMENT VERIFICATION TESTS
-- ============================================
-- Clean up temporary tables first
DROP TEMPORARY TABLE temp_int_app_support_apps;
DROP TEMPORARY TABLE temp_int_app_support_crs;

SELECT '=== POST-REASSIGNMENT VERIFICATION ===' as test_phase;

-- Test 7: Verify all actions now assigned to ITTools.support
SELECT 'Test 7: Actions Distribution (After Reassignment)' as test_name;
SELECT 
    'change_request_statuses' as table_name,
    COUNT(*) as total_actions,
    SUM(CASE WHEN user_id = @ittools_user_id THEN 1 ELSE 0 END) as ittools_actions,
    SUM(CASE WHEN user_id != @ittools_user_id THEN 1 ELSE 0 END) as other_actions,
    CASE WHEN SUM(CASE WHEN user_id != @ittools_user_id THEN 1 ELSE 0 END) = 0 THEN 'PASS' ELSE 'FAIL' END as test_result
FROM change_request_statuses 
WHERE cr_id IN (SELECT id FROM change_request WHERE application_id IN (SELECT id FROM applications WHERE app_support = 1))

UNION ALL

SELECT 
    'logs' as table_name,
    COUNT(*) as total_actions,
    SUM(CASE WHEN user_id = @ittools_user_id THEN 1 ELSE 0 END) as ittools_actions,
    SUM(CASE WHEN user_id != @ittools_user_id THEN 1 ELSE 0 END) as other_actions,
    CASE WHEN SUM(CASE WHEN user_id != @ittools_user_id THEN 1 ELSE 0 END) = 0 THEN 'PASS' ELSE 'FAIL' END as test_result
FROM logs 
WHERE cr_id IN (SELECT id FROM change_request WHERE application_id IN (SELECT id FROM applications WHERE app_support = 1))

UNION ALL

SELECT 
    'attachements_crs' as table_name,
    COUNT(*) as total_actions,
    SUM(CASE WHEN user_id = @ittools_user_id THEN 1 ELSE 0 END) as ittools_actions,
    SUM(CASE WHEN user_id != @ittools_user_id THEN 1 ELSE 0 END) as other_actions,
    CASE WHEN SUM(CASE WHEN user_id != @ittools_user_id THEN 1 ELSE 0 END) = 0 THEN 'PASS' ELSE 'FAIL' END as test_result
FROM attachements_crs 
WHERE cr_id IN (SELECT id FROM change_request WHERE application_id IN (SELECT id FROM applications WHERE app_support = 1));

-- Test 8: Verify CR assignments
SELECT 'Test 8: CR Assignments (After Reassignment)' as test_name;
SELECT 
    'developer_id' as assignment_type,
    COUNT(*) as total_assigned,
    SUM(CASE WHEN developer_id = @ittools_user_id THEN 1 ELSE 0 END) as ittools_assigned,
    SUM(CASE WHEN developer_id != @ittools_user_id AND developer_id IS NOT NULL THEN 1 ELSE 0 END) as other_assigned,
    CASE WHEN SUM(CASE WHEN developer_id != @ittools_user_id AND developer_id IS NOT NULL THEN 1 ELSE 0 END) = 0 THEN 'PASS' ELSE 'FAIL' END as test_result
FROM change_request 
WHERE application_id IN (SELECT id FROM applications WHERE app_support = 1)

UNION ALL

SELECT 
    'tester_id' as assignment_type,
    COUNT(*) as total_assigned,
    SUM(CASE WHEN tester_id = @ittools_user_id THEN 1 ELSE 0 END) as ittools_assigned,
    SUM(CASE WHEN tester_id != @ittools_user_id AND tester_id IS NOT NULL THEN 1 ELSE 0 END) as other_assigned,
    CASE WHEN SUM(CASE WHEN tester_id != @ittools_user_id AND tester_id IS NOT NULL THEN 1 ELSE 0 END) = 0 THEN 'PASS' ELSE 'FAIL' END as test_result
FROM change_request 
WHERE application_id IN (SELECT id FROM applications WHERE app_support = 1)

UNION ALL

SELECT 
    'designer_id' as assignment_type,
    COUNT(*) as total_assigned,
    SUM(CASE WHEN designer_id = @ittools_user_id THEN 1 ELSE 0 END) as ittools_assigned,
    SUM(CASE WHEN designer_id != @ittools_user_id AND designer_id IS NOT NULL THEN 1 ELSE 0 END) as other_assigned,
    CASE WHEN SUM(CASE WHEN designer_id != @ittools_user_id AND designer_id IS NOT NULL THEN 1 ELSE 0 END) = 0 THEN 'PASS' ELSE 'FAIL' END as test_result
FROM change_request 
WHERE application_id IN (SELECT id FROM applications WHERE app_support = 1);

-- Test 9: Verify defect-related actions
SELECT 'Test 9: Defect-Related Actions (After Reassignment)' as test_name;
SELECT 
    'defects' as table_name,
    COUNT(*) as total_records,
    SUM(CASE WHEN created_by = @ittools_user_id THEN 1 ELSE 0 END) as ittools_assigned,
    SUM(CASE WHEN created_by != @ittools_user_id AND created_by IS NOT NULL THEN 1 ELSE 0 END) as other_assigned,
    CASE WHEN SUM(CASE WHEN created_by != @ittools_user_id AND created_by IS NOT NULL THEN 1 ELSE 0 END) = 0 THEN 'PASS' ELSE 'FAIL' END as test_result
FROM defects 
WHERE cr_id IN (SELECT id FROM change_request WHERE application_id IN (SELECT id FROM applications WHERE app_support = 1))

UNION ALL

SELECT 
    'defect_comments' as table_name,
    COUNT(*) as total_records,
    SUM(CASE WHEN user_id = @ittools_user_id THEN 1 ELSE 0 END) as ittools_assigned,
    SUM(CASE WHEN user_id != @ittools_user_id THEN 1 ELSE 0 END) as other_assigned,
    CASE WHEN SUM(CASE WHEN user_id != @ittools_user_id THEN 1 ELSE 0 END) = 0 THEN 'PASS' ELSE 'FAIL' END as test_result
FROM defect_comments 
WHERE defect_id IN (SELECT id FROM defects WHERE cr_id IN (SELECT id FROM change_request WHERE application_id IN (SELECT id FROM applications WHERE app_support = 1)))

UNION ALL

SELECT 
    'defect_logs' as table_name,
    COUNT(*) as total_records,
    SUM(CASE WHEN user_id = @ittools_user_id THEN 1 ELSE 0 END) as ittools_assigned,
    SUM(CASE WHEN user_id != @ittools_user_id THEN 1 ELSE 0 END) as other_assigned,
    CASE WHEN SUM(CASE WHEN user_id != @ittools_user_id THEN 1 ELSE 0 END) = 0 THEN 'PASS' ELSE 'FAIL' END as test_result
FROM defect_logs 
WHERE defect_id IN (SELECT id FROM defects WHERE cr_id IN (SELECT id FROM change_request WHERE application_id IN (SELECT id FROM applications WHERE app_support = 1)));

-- Test 10: Final integrity check
SELECT 'Test 10: Final Integrity Check' as test_name;
SELECT 
    'Total Actions Reassigned' as metric,
    (
        SELECT COUNT(*) FROM change_request_statuses 
        WHERE cr_id IN (SELECT id FROM change_request WHERE application_id IN (SELECT id FROM applications WHERE app_support = 1))
        AND user_id = @ittools_user_id
    ) +
    (
        SELECT COUNT(*) FROM logs 
        WHERE cr_id IN (SELECT id FROM change_request WHERE application_id IN (SELECT id FROM applications WHERE app_support = 1))
        AND user_id = @ittools_user_id
    ) +
    (
        SELECT COUNT(*) FROM attachements_crs 
        WHERE cr_id IN (SELECT id FROM change_request WHERE application_id IN (SELECT id FROM applications WHERE app_support = 1))
        AND user_id = @ittools_user_id
    ) as value,
    'Should be > 0 if actions existed' as expectation,
    CASE WHEN (
        SELECT COUNT(*) FROM change_request_statuses 
        WHERE cr_id IN (SELECT id FROM change_request WHERE application_id IN (SELECT id FROM applications WHERE app_support = 1))
        AND user_id = @ittools_user_id
    ) +
    (
        SELECT COUNT(*) FROM logs 
        WHERE cr_id IN (SELECT id FROM change_request WHERE application_id IN (SELECT id FROM applications WHERE app_support = 1))
        AND user_id = @ittools_user_id
    ) +
    (
        SELECT COUNT(*) FROM attachements_crs 
        WHERE cr_id IN (SELECT id FROM change_request WHERE application_id IN (SELECT id FROM applications WHERE app_support = 1))
        AND user_id = @ittools_user_id
    ) > 0 THEN 'PASS' ELSE 'NO DATA' END as test_result

UNION ALL

SELECT 
    'Zero Non-ITTools Actions' as metric,
    (
        SELECT COUNT(*) FROM change_request_statuses 
        WHERE cr_id IN (SELECT id FROM change_request WHERE application_id IN (SELECT id FROM applications WHERE app_support = 1))
        AND user_id != @ittools_user_id
    ) +
    (
        SELECT COUNT(*) FROM logs 
        WHERE cr_id IN (SELECT id FROM change_request WHERE application_id IN (SELECT id FROM applications WHERE app_support = 1))
        AND user_id != @ittools_user_id
    ) +
    (
        SELECT COUNT(*) FROM attachements_crs 
        WHERE cr_id IN (SELECT id FROM change_request WHERE application_id IN (SELECT id FROM applications WHERE app_support = 1))
        AND user_id != @ittools_user_id
    ) as value,
    'Should be 0' as expectation,
    CASE WHEN (
        SELECT COUNT(*) FROM change_request_statuses 
        WHERE cr_id IN (SELECT id FROM change_request WHERE application_id IN (SELECT id FROM applications WHERE app_support = 1))
        AND user_id != @ittools_user_id
    ) +
    (
        SELECT COUNT(*) FROM logs 
        WHERE cr_id IN (SELECT id FROM change_request WHERE application_id IN (SELECT id FROM applications WHERE app_support = 1))
        AND user_id != @ittools_user_id
    ) +
    (
        SELECT COUNT(*) FROM attachements_crs 
        WHERE cr_id IN (SELECT id FROM change_request WHERE application_id IN (SELECT id FROM applications WHERE app_support = 1))
        AND user_id != @ittools_user_id
    ) = 0 THEN 'PASS' ELSE 'FAIL' END as test_result;

-- Commit the transaction
COMMIT;

-- Summary report
SELECT 'Reassignment Complete' as status, 
       (SELECT COUNT(*) FROM applications WHERE app_support = 1) as int_app_support_applications,
       (SELECT COUNT(*) FROM change_request WHERE application_id IN (SELECT id FROM applications WHERE app_support = 1)) as int_app_support_crs,
       @ittools_user_id as ittools_user_id,
       @ittools_email as ittools_email;
