-- Verification Script for Transfer Results
-- Run this after executing transfer_group_actions.sql

-- Step 1: Verify group memberships
SELECT '=== GROUP MEMBERSHIP VERIFICATION ===' as verification_step;

-- Check ITTools.support group members
SELECT 
    'ITTools.support Group Members' as check_type,
    g.title as group_name,
    u.id,
    u.user_name,
    u.name,
    u.email,
    ug.created_at as member_since
FROM groups g
INNER JOIN user_groups ug ON g.id = ug.group_id
INNER JOIN users u ON ug.user_id = u.id
WHERE g.title = 'ITTools.support'
ORDER BY u.user_name;

-- Check if int.app.support group still exists and its members
SELECT 
    'int.app.support Group Members (if exists)' as check_type,
    g.title as group_name,
    u.id,
    u.user_name,
    u.name,
    u.email,
    ug.created_at as member_since
FROM groups g
INNER JOIN user_groups ug ON g.id = ug.group_id
INNER JOIN users u ON ug.user_id = u.id
WHERE g.title = 'int.app.support'
ORDER BY u.user_name;

-- Step 2: Verify CR assignments
SELECT '=== CR ASSIGNMENT VERIFICATION ===' as verification_step;

-- Show CRs assigned to users who are now in ITTools.support group
SELECT 
    'CRs Assigned to ITTools.support Group Users' as check_type,
    cr.id as cr_id,
    cr.title as cr_title,
    app.name as application_name,
    dev.user_name as developer,
    tester.user_name as tester,
    designer.user_name as designer
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
LEFT JOIN users dev ON cr.developer_id = dev.id
LEFT JOIN users tester ON cr.tester_id = tester.id
LEFT JOIN users designer ON cr.designer_id = designer.id
WHERE (cr.developer_id IN (SELECT ug.user_id FROM user_groups ug INNER JOIN groups g ON ug.group_id = g.id WHERE g.title = 'ITTools.support')
    OR cr.tester_id IN (SELECT ug.user_id FROM user_groups ug INNER JOIN groups g ON ug.group_id = g.id WHERE g.title = 'ITTools.support')
    OR cr.designer_id IN (SELECT ug.user_id FROM user_groups ug INNER JOIN groups g ON ug.group_id = g.id WHERE g.title = 'ITTools.support'))
ORDER BY cr.id;

-- Step 3: Verify action history
SELECT '=== ACTION HISTORY VERIFICATION ===' as verification_step;

-- Check change_request_statuses for actions by transferred users
SELECT 
    'Status Actions by Transferred Users' as check_type,
    crs.cr_id,
    u.user_name as action_user,
    crs.old_status,
    crs.new_status,
    crs.created_at as action_date
FROM change_request_statuses crs
INNER JOIN users u ON crs.user_id = u.id
INNER JOIN user_groups ug ON u.id = ug.user_id
INNER JOIN groups g ON ug.group_id = g.id
WHERE g.title = 'ITTools.support'
ORDER BY crs.cr_id, crs.created_at;

-- Check attachment actions by transferred users
SELECT 
    'Attachment Actions by Transferred Users' as check_type,
    ac.cr_id,
    u.user_name as action_user,
    ac.file_name,
    ac.created_at as action_date
FROM attachements_crs ac
INNER JOIN users u ON ac.user_id = u.id
INNER JOIN user_groups ug ON u.id = ug.user_id
INNER JOIN groups g ON ug.group_id = g.id
WHERE g.title = 'ITTools.support'
ORDER BY ac.cr_id, ac.created_at;

-- Check log entries by transferred users
SELECT 
    'Log Actions by Transferred Users' as check_type,
    l.cr_id,
    u.user_name as action_user,
    l.action_type,
    l.description,
    l.created_at as action_date
FROM logs l
INNER JOIN users u ON l.user_id = u.id
INNER JOIN user_groups ug ON u.id = ug.user_id
INNER JOIN groups g ON ug.group_id = g.id
WHERE g.title = 'ITTools.support'
ORDER BY l.cr_id, l.created_at;

-- Step 4: Summary counts
SELECT '=== SUMMARY COUNTS ===' as verification_step;

-- Count users in each group
SELECT 
    'User Count by Group' as summary_type,
    g.title as group_name,
    COUNT(DISTINCT u.id) as user_count
FROM groups g
LEFT JOIN user_groups ug ON g.id = ug.group_id
LEFT JOIN users u ON ug.user_id = u.id
WHERE g.title IN ('ITTools.support', 'int.app.support')
GROUP BY g.id, g.title;

-- Count CRs affected
SELECT 
    'CRs with ITTools.support Group Assignments' as summary_type,
    COUNT(DISTINCT cr.id) as cr_count
FROM change_request cr
WHERE (cr.developer_id IN (SELECT ug.user_id FROM user_groups ug INNER JOIN groups g ON ug.group_id = g.id WHERE g.title = 'ITTools.support')
    OR cr.tester_id IN (SELECT ug.user_id FROM user_groups ug INNER JOIN groups g ON ug.group_id = g.id WHERE g.title = 'ITTools.support')
    OR cr.designer_id IN (SELECT ug.user_id FROM user_groups ug INNER JOIN groups g ON ug.group_id = g.id WHERE g.title = 'ITTools.support'));

-- Step 5: Data integrity checks
SELECT '=== DATA INTEGRITY CHECKS ===' as verification_step;

-- Check for any orphaned user assignments (users assigned to CRs but not in any group)
SELECT 
    'Orphaned User Assignments' as check_type,
    cr.id as cr_id,
    cr.developer_id,
    cr.tester_id,
    cr.designer_id,
    'Check if these users exist in user_groups table' as note
FROM change_request cr
WHERE (cr.developer_id IS NOT NULL AND cr.developer_id NOT IN (SELECT DISTINCT user_id FROM user_groups))
   OR (cr.tester_id IS NOT NULL AND cr.tester_id NOT IN (SELECT DISTINCT user_id FROM user_groups))
   OR (cr.designer_id IS NOT NULL AND cr.designer_id NOT IN (SELECT DISTINCT user_id FROM user_groups))
LIMIT 10;

SELECT '=== VERIFICATION COMPLETE ===' as final_step;
