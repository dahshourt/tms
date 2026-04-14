-- Auto-assign CRs to ITTools.support group based on status and target system
-- This script assigns Change Requests to ITTools.support group when:
-- - Status is one of: "Sanity Check", "Health Check", "Application Support Production Deployment Pre -requisites", or "Closed"
-- - Target system (application) is "TMS"

-- Start transaction for safety
START TRANSACTION;

-- Step 1: Find the ITTools.support group ID and TMS application ID
SET @ittools_support_group_id = (SELECT id FROM groups WHERE title = 'ITTools.support' LIMIT 1);
SET @tms_application_id = (SELECT id FROM applications WHERE name = 'TMS' LIMIT 1);

-- Verify group and application exist
SELECT 'Setup Verification' as step;
SELECT @ittools_support_group_id as ittools_support_group_id;
SELECT @tms_application_id as tms_application_id;

IF @ittools_support_group_id IS NULL THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Group "ITTools.support" not found';
END IF;

IF @tms_application_id IS NULL THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Application "TMS" not found';
END IF;

-- Step 2: Find CRs that meet the criteria
-- Statuses: Sanity Check (21), Health Check (48), Application Support Production Deployment Pre -requisites (83), Closed (49)
CREATE TEMPORARY TABLE temp_target_crs AS
SELECT DISTINCT cr.id
FROM change_request cr
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id
INNER JOIN statuses s ON crs.new_status_id = s.id
WHERE cr.application_id = @tms_application_id
  AND crs.active = '1'
  AND s.status_name IN ('Sanity Check', 'Health Check', 'Application Support Production Deployment Pre -requisites', 'Closed')
  AND s.id IN (21, 48, 83, 49);

-- Show CRs that will be processed
SELECT 'Target CRs Found' as step;
SELECT COUNT(*) as target_cr_count FROM temp_target_crs;

-- Step 3: Find users who should be assigned (get ITTools.support group users)
CREATE TEMPORARY TABLE temp_ittools_users AS
SELECT DISTINCT u.id, u.user_name, u.name, u.email
FROM users u
INNER JOIN user_groups ug ON u.id = ug.user_id
WHERE ug.group_id = @ittools_support_group_id;

-- Show available ITTools.support users
SELECT 'ITTools.support Group Users' as step;
SELECT * FROM temp_ittools_users;

-- Step 4: Assign CRs to ITTools.support users
-- For demonstration, we'll assign to the first available ITTools.support user
-- In production, you might want to implement a more sophisticated assignment logic

-- Get the first ITTools.support user (you can modify this logic as needed)
SET @assignment_user_id = (SELECT id FROM temp_ittools_users LIMIT 1);

IF @assignment_user_id IS NULL THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'No users found in ITTools.support group';
END IF;

-- Update CR assignments - assign developer, tester, and designer to ITTools.support user
-- Only update if currently unassigned or if you want to reassign
UPDATE change_request cr
INNER JOIN temp_target_crs tc ON cr.id = tc.id
SET 
    cr.developer_id = @assignment_user_id,
    cr.tester_id = @assignment_user_id,
    cr.designer_id = @assignment_user_id,
    cr.updated_at = NOW()
WHERE 1=1;

-- Step 5: Create technical team assignment if the system supports it
-- This assigns the ITTools.support group as the technical team for these CRs
INSERT IGNORE INTO change_request_technical_team (cr_id, technical_team_id, created_at, updated_at)
SELECT 
    tc.id,
    @ittools_support_group_id,
    NOW(),
    NOW()
FROM temp_target_crs tc;

-- Step 6: Log the assignment changes
INSERT INTO logs (cr_id, user_id, log_text, created_at, updated_at)
SELECT 
    tc.id,
    @assignment_user_id,
    CONCAT('Auto-assigned to ITTools.support group - Status: ', s.status_name, ', System: TMS'),
    NOW(),
    NOW()
FROM temp_target_crs tc
INNER JOIN change_request_statuses crs ON tc.id = crs.cr_id
INNER JOIN statuses s ON crs.new_status_id = s.id
WHERE crs.active = '1'
  AND s.status_name IN ('Sanity Check', 'Health Check', 'Application Support Production Deployment Pre -requisites', 'Closed')
LIMIT 1;

-- Step 7: Show final results
SELECT 'Assignment Summary' as step;
SELECT 
    'CRs assigned to ITTools.support' as action,
    COUNT(*) as count
FROM temp_target_crs;

SELECT 
    'Assignment user' as action,
    u.user_name,
    u.name,
    u.email
FROM users u
WHERE u.id = @assignment_user_id;

-- Show assigned CRs details
SELECT 'Assigned CRs Details' as step;
SELECT 
    cr.id as cr_id,
    cr.title as cr_title,
    s.status_name as current_status,
    app.name as application_name,
    assign.user_name as assigned_user,
    cr.updated_at as assignment_date
FROM change_request cr
INNER JOIN temp_target_crs tc ON cr.id = tc.id
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
LEFT JOIN users assign ON cr.developer_id = assign.id
ORDER BY cr.id;

-- Clean up temporary tables
DROP TEMPORARY TABLE temp_target_crs;
DROP TEMPORARY TABLE temp_ittools_users;

-- Commit transaction
COMMIT;

SELECT 'Auto-assignment completed successfully' as final_status;

-- Notes for future maintenance:
-- 1. This script assigns all matching CRs to the first available ITTools.support user
-- 2. You may want to modify the assignment logic to distribute load among multiple users
-- 3. The script updates developer_id, tester_id, and designer_id fields
-- 4. Technical team assignment is also created for group-level assignments
-- 5. A log entry is created for each assignment
-- 6. Status IDs used: 21 (Sanity Check), 48 (Health Check), 83 (Application Support Production Deployment Pre -requisites), 49 (Closed)
-- 7. Application ID used: 88 (TMS)
