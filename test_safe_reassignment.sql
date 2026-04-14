-- Test script for simple_safe_reassignment.sql
-- This validates the logic without committing changes

-- Test 1: Check if ITTools.support user exists
SELECT 'TEST 1: ITTools.support user lookup' as test_name;
SELECT id, username FROM users WHERE username = 'ITTools.support';

-- Test 2: Check if the dynamic user ID lookup works
SET @test_ittools_user_id = (SELECT id FROM users WHERE username = 'ITTools.support' LIMIT 1);
SELECT 'TEST 2: Dynamic user ID result' as test_name;
SELECT @test_ittools_user_id as found_user_id;

-- Test 3: Validate the CR selection logic (dry run)
SELECT 'TEST 3: CRs that would be processed' as test_name;
CREATE TEMPORARY TABLE temp_test_crs AS
SELECT cr.id, cr.developer_id, cr.tester_id, cr.designer_id
FROM change_request cr 
INNER JOIN applications app ON cr.application_id = app.id 
WHERE app.app_support = 1;

SELECT COUNT(*) as total_crs_to_process FROM temp_test_crs;

-- Test 4: Show sample CRs that would be affected
SELECT 'TEST 4: Sample CRs to be updated' as test_name;
SELECT id, developer_id, tester_id, designer_id 
FROM temp_test_crs 
LIMIT 5;

-- Test 5: Check if tables exist and have the expected columns
SELECT 'TEST 5: Table structure validation' as test_name;
SELECT 'change_request_statuses table exists' as status 
FROM information_schema.tables 
WHERE table_schema = DATABASE() AND table_name = 'change_request_statuses';

SELECT 'attachements_crs table exists' as status 
FROM information_schema.tables 
WHERE table_schema = DATABASE() AND table_name = 'attachements_crs';

-- Test 6: Verify foreign key relationships (sample check)
SELECT 'TEST 6: Data integrity check' as test_name;
SELECT COUNT(*) as orphaned_status_actions 
FROM change_request_statuses crs 
LEFT JOIN change_request cr ON crs.cr_id = cr.id 
WHERE cr.id IS NULL;

-- Clean up test temp table
DROP TEMPORARY TABLE IF EXISTS temp_test_crs;

SELECT 'TEST COMPLETED - Review results above' as final_status;
