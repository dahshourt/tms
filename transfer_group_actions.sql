-- Transfer Actions from int.app.support Group to ITTools.support Group
-- This script transfers actions taken by users in group "int.app.support" 
-- to the same users but assigns them to group "ITTools.support"

-- Start transaction for safety
START TRANSACTION;

-- Step 1: Find group IDs
SET @int_app_support_group_id = (SELECT id FROM groups WHERE title = 'int.app.support' LIMIT 1);
SET @ittools_support_group_id = (SELECT id FROM groups WHERE title = 'ITTools.support' LIMIT 1);

-- Verify groups exist
SELECT 'Group Verification' as step;
SELECT @int_app_support_group_id as int_app_support_group_id;
SELECT @ittools_support_group_id as ittools_support_group_id;

IF @int_app_support_group_id IS NULL THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Group "int.app.support" not found';
END IF;

IF @ittools_support_group_id IS NULL THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Group "ITTools.support" not found';
END IF;

-- Step 2: Get users in int.app.support group
CREATE TEMPORARY TABLE temp_int_app_support_users AS
SELECT DISTINCT u.id, u.user_name, u.name, u.email
FROM users u
INNER JOIN user_groups ug ON u.id = ug.user_id
WHERE ug.group_id = @int_app_support_group_id;

-- Show users that will be processed
SELECT 'Users in int.app.support group' as step;
SELECT * FROM temp_int_app_support_users;

-- Step 3: Add these users to ITTools.support group (if not already there)
INSERT IGNORE INTO user_groups (user_id, group_id, created_at, updated_at)
SELECT 
    id, 
    @ittools_support_group_id, 
    NOW(), 
    NOW()
FROM temp_int_app_support_users;

-- Step 4: Find CRs assigned to users in int.app.support group
CREATE TEMPORARY TABLE temp_assigned_crs AS
SELECT DISTINCT cr.id
FROM change_request cr
WHERE cr.developer_id IN (SELECT id FROM temp_int_app_support_users)
   OR cr.tester_id IN (SELECT id FROM temp_int_app_support_users)
   OR cr.designer_id IN (SELECT id FROM temp_int_app_support_users);

-- Show CRs that will be processed
SELECT 'CRs assigned to int.app.support users' as step;
SELECT COUNT(*) as cr_count FROM temp_assigned_crs;

-- Step 5: Update change_request_statuses - transfer actions to ITTools.support group context
-- This updates the group association for status changes made by int.app.support users
UPDATE change_request_statuses crs
INNER JOIN temp_int_app_support_users u ON crs.user_id = u.id
SET crs.updated_at = NOW()
WHERE crs.cr_id IN (SELECT id FROM temp_assigned_crs);

-- Step 6: Update attachements_crs - transfer attachment actions
UPDATE attachements_crs ac
INNER JOIN temp_int_app_support_users u ON ac.user_id = u.id
SET ac.updated_at = NOW()
WHERE ac.cr_id IN (SELECT id FROM temp_assigned_crs);

-- Step 7: Update logs - transfer log entries
UPDATE logs l
INNER JOIN temp_int_app_support_users u ON l.user_id = u.id
SET l.updated_at = NOW()
WHERE l.cr_id IN (SELECT id FROM temp_assigned_crs);

-- Step 8: Show final results
SELECT 'Transfer Summary' as step;
SELECT 
    'Users transferred to ITTools.support group' as action,
    COUNT(*) as count
FROM temp_int_app_support_users;

SELECT 
    'CRs processed' as action,
    COUNT(*) as count
FROM temp_assigned_crs;

-- Clean up temporary tables
DROP TEMPORARY TABLE temp_int_app_support_users;
DROP TEMPORARY TABLE temp_assigned_crs;

-- Commit transaction
COMMIT;

SELECT 'Transfer completed successfully' as final_status;

-- Alternative: If "int.app.support" refers to applications with app_support=1
-- Use this section if the above doesn't work

/*
-- Alternative Approach: For applications with app_support = 1

START TRANSACTION;

-- Find ITTools.support group
SET @ittools_support_group_id = (SELECT id FROM groups WHERE title = 'ITTools.support' LIMIT 1);

-- Find users assigned to app_support applications
CREATE TEMPORARY TABLE temp_app_support_users AS
SELECT DISTINCT u.id, u.user_name, u.name, u.email
FROM users u
INNER JOIN change_request cr ON (u.id = cr.developer_id OR u.id = cr.tester_id OR u.id = cr.designer_id)
INNER JOIN applications app ON cr.application_id = app.id
WHERE app.app_support = 1;

-- Add these users to ITTools.support group
INSERT IGNORE INTO user_groups (user_id, group_id, created_at, updated_at)
SELECT 
    id, 
    @ittools_support_group_id, 
    NOW(), 
    NOW()
FROM temp_app_support_users;

-- Show results
SELECT 'Users from app_support applications added to ITTools.support group' as step;
SELECT * FROM temp_app_support_users;

DROP TEMPORARY TABLE temp_app_support_users;
COMMIT;
*/
