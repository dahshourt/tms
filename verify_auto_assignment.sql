-- Verification script for auto-assignment to ITTools.support
-- Run this after executing auto_assign_ittools_support.sql

-- Step 1: Verify the setup
SELECT '=== SETUP VERIFICATION ===' as verification_step;

-- Check ITTools.support group
SELECT 
    'ITTools.support Group' as check_type,
    g.id as group_id,
    g.title as group_name,
    COUNT(ug.user_id) as user_count
FROM groups g
LEFT JOIN user_groups ug ON g.id = ug.group_id
WHERE g.title = 'ITTools.support'
GROUP BY g.id, g.title;

-- Check TMS application
SELECT 
    'TMS Application' as check_type,
    a.id as application_id,
    a.name as application_name,
    COUNT(cr.id) as cr_count
FROM applications a
LEFT JOIN change_request cr ON a.id = cr.application_id
WHERE a.name = 'TMS'
GROUP BY a.id, a.name;

-- Step 2: Check current assignments for target statuses
SELECT '=== TARGET STATUS CRs VERIFICATION ===' as verification_step;

-- Find CRs with target statuses and TMS application
SELECT 
    'CRs with Target Statuses' as check_type,
    cr.id as cr_id,
    cr.title as cr_title,
    s.status_name as current_status,
    app.name as application_name,
    CASE 
        WHEN cr.developer_id IS NOT NULL THEN 'Assigned'
        ELSE 'Unassigned'
    END as developer_status,
    CASE 
        WHEN cr.tester_id IS NOT NULL THEN 'Assigned'
        ELSE 'Unassigned'
    END as tester_status,
    CASE 
        WHEN cr.designer_id IS NOT NULL THEN 'Assigned'
        ELSE 'Unassigned'
    END as designer_status
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
WHERE app.name = 'TMS'
  AND s.status_name IN ('Sanity Check', 'Health Check', 'Application Support Production Deployment Pre -requisites', 'Closed')
  AND s.id IN (21, 48, 83, 49)
ORDER BY cr.id;

-- Step 3: Check ITTools.support user assignments
SELECT '=== ITTools.SUPPORT USER ASSIGNMENTS ===' as verification_step;

-- Show CRs assigned to ITTools.support users
SELECT 
    'CRs Assigned to ITTools.support Users' as check_type,
    cr.id as cr_id,
    cr.title as cr_title,
    s.status_name as current_status,
    dev.user_name as developer,
    tester.user_name as tester,
    designer.user_name as designer,
    cr.updated_at as last_updated
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
LEFT JOIN users dev ON cr.developer_id = dev.id
LEFT JOIN users tester ON cr.tester_id = tester.id
LEFT JOIN users designer ON cr.designer_id = designer.id
INNER JOIN user_groups ug_dev ON cr.developer_id = ug_dev.user_id
INNER JOIN groups g_dev ON ug_dev.group_id = g_dev.id
WHERE app.name = 'TMS'
  AND s.status_name IN ('Sanity Check', 'Health Check', 'Application Support Production Deployment Pre -requisites', 'Closed')
  AND g_dev.title = 'ITTools.support'
ORDER BY cr.id;

-- Step 4: Check technical team assignments
SELECT '=== TECHNICAL TEAM ASSIGNMENTS ===' as verification_step;

-- Show technical team assignments for ITTools.support
SELECT 
    'Technical Team Assignments' as check_type,
    crt.cr_id as cr_id,
    cr.title as cr_title,
    g.title as assigned_team,
    crt.created_at as assignment_date
FROM change_request_technical_team crt
INNER JOIN change_request cr ON crt.cr_id = cr.id
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN groups g ON crt.technical_team_id = g.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
WHERE app.name = 'TMS'
  AND s.status_name IN ('Sanity Check', 'Health Check', 'Application Support Production Deployment Pre -requisites', 'Closed')
  AND g.title = 'ITTools.support'
ORDER BY cr.id;

-- Step 5: Summary counts
SELECT '=== SUMMARY COUNTS ===' as verification_step;

-- Count CRs by status for TMS application
SELECT 
    'CR Count by Status (TMS Application)' as summary_type,
    s.status_name,
    COUNT(cr.id) as cr_count,
    COUNT(CASE WHEN cr.developer_id IN (SELECT ug.user_id FROM user_groups ug INNER JOIN groups g ON ug.group_id = g.id WHERE g.title = 'ITTools.support') THEN 1 END) as ittools_assigned_count
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
WHERE app.name = 'TMS'
  AND s.status_name IN ('Sanity Check', 'Health Check', 'Application Support Production Deployment Pre -requisites', 'Closed')
  AND s.id IN (21, 48, 83, 49)
GROUP BY s.status_name
ORDER BY s.status_name;

-- Total summary
SELECT 
    'Total Assignment Summary' as summary_type,
    COUNT(DISTINCT cr.id) as total_target_crs,
    COUNT(CASE WHEN cr.developer_id IN (SELECT ug.user_id FROM user_groups ug INNER JOIN groups g ON ug.group_id = g.id WHERE g.title = 'ITTools.support') THEN 1 END) as ittools_assigned_crs,
    CONCAT(
        ROUND(
            (COUNT(CASE WHEN cr.developer_id IN (SELECT ug.user_id FROM user_groups ug INNER JOIN groups g ON ug.group_id = g.id WHERE g.title = 'ITTools.support') THEN 1 END) * 100.0) / 
            NULLIF(COUNT(DISTINCT cr.id), 0), 
            2
        ), 
        '%'
    ) as assignment_percentage
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
WHERE app.name = 'TMS'
  AND s.status_name IN ('Sanity Check', 'Health Check', 'Application Support Production Deployment Pre -requisites', 'Closed')
  AND s.id IN (21, 48, 83, 49);

-- Step 6: Check for any issues
SELECT '=== POTENTIAL ISSUES ===' as verification_step;

-- Check for CRs with target statuses that are not assigned to ITTools.support
SELECT 
    'Unassigned Target CRs' as issue_type,
    cr.id as cr_id,
    cr.title as cr_title,
    s.status_name as current_status,
    'Should be assigned to ITTools.support' as recommendation
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
WHERE app.name = 'TMS'
  AND s.status_name IN ('Sanity Check', 'Health Check', 'Application Support Production Deployment Pre -requisites', 'Closed')
  AND s.id IN (21, 48, 83, 49)
  AND cr.developer_id NOT IN (SELECT ug.user_id FROM user_groups ug INNER JOIN groups g ON ug.group_id = g.id WHERE g.title = 'ITTools.support')
ORDER BY cr.id;

SELECT '=== VERIFICATION COMPLETE ===' as final_step;
