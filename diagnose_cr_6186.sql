-- Diagnostic query for CR 31280 assignment issue
-- This will help identify why CR 31280 was not assigned to ITTools.support

-- Step 1: Check basic CR information
SELECT '=== CR 31280 Basic Info ===' as diagnostic_step;
SELECT 
    cr.id as cr_id,
    cr.title as cr_title,
    cr.application_id,
    app.name as application_name,
    cr.developer_id,
    cr.tester_id,
    cr.designer_id,
    cr.updated_at
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
WHERE cr.id = 31280;

-- Step 2: Check current status of CR 31280
SELECT '=== CR 31280 Current Status ===' as diagnostic_step;
SELECT 
    cr.id as cr_id,
    crs.new_status_id,
    s.status_name as current_status,
    s.id as status_id,
    crs.active as status_active,
    crs.created_at as status_date
FROM change_request cr
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id
INNER JOIN statuses s ON crs.new_status_id = s.id
WHERE cr.id = 31280
  AND crs.active = '1'
ORDER BY crs.created_at DESC;

-- Step 3: Check if status matches target criteria
SELECT '=== Status Criteria Check ===' as diagnostic_step;
SELECT 
    cr.id as cr_id,
    s.status_name,
    s.id as status_id,
    CASE 
        WHEN s.status_name IN ('Sanity Check', 'Health Check', 'Application Support Production Deployment Pre -requisites', 'Closed') 
             AND s.id IN (21, 48, 83, 49) 
        THEN 'MATCHES TARGET STATUS'
        ELSE 'DOES NOT MATCH TARGET STATUS'
    END as status_check,
    CASE 
        WHEN s.status_name = 'Sanity Check' THEN 'Status ID should be 21'
        WHEN s.status_name = 'Health Check' THEN 'Status ID should be 48'
        WHEN s.status_name = 'Application Support Production Deployment Pre -requisites' THEN 'Status ID should be 83'
        WHEN s.status_name = 'Closed' THEN 'Status ID should be 49'
        ELSE 'Not a target status'
    END as expected_id
FROM change_request cr
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
WHERE cr.id = 31280;

-- Step 4: Check application criteria
SELECT '=== Application Criteria Check ===' as diagnostic_step;
SELECT 
    cr.id as cr_id,
    app.name as application_name,
    app.id as application_id,
    CASE 
        WHEN app.name = 'TMS' THEN 'MATCHES TARGET APPLICATION'
        ELSE 'DOES NOT MATCH TARGET APPLICATION (should be TMS)'
    END as application_check
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
WHERE cr.id = 31280;

-- Step 5: Check ITTools.support group and user setup
SELECT '=== ITTools.support Setup Check ===' as diagnostic_step;
SELECT 
    'ITTools.support Group' as check_type,
    g.id as group_id,
    g.title as group_name,
    COUNT(ug.user_id) as user_count,
    CASE 
        WHEN COUNT(ug.user_id) > 0 THEN 'GROUP HAS USERS'
        ELSE 'GROUP HAS NO USERS - ASSIGNMENT WILL FAIL'
    END as group_status
FROM groups g
LEFT JOIN user_groups ug ON g.id = ug.group_id
WHERE g.title = 'ITTools.support'
GROUP BY g.id, g.title;

-- Show ITTools.support users
SELECT 
    'ITTools.support Users' as check_type,
    u.id as user_id,
    u.user_name,
    u.name,
    u.email,
    ug.created_at as member_since
FROM users u
INNER JOIN user_groups ug ON u.id = ug.user_id
INNER JOIN groups g ON ug.group_id = g.id
WHERE g.title = 'ITTools.support'
ORDER BY u.user_name;

-- Step 6: Check if CR is already assigned to ITTools.support user
SELECT '=== Assignment Check ===' as diagnostic_step;
SELECT 
    cr.id as cr_id,
    cr.developer_id,
    cr.tester_id,
    cr.designer_id,
    dev.user_name as developer_name,
    tester.user_name as tester_name,
    designer.user_name as designer_name,
    CASE 
        WHEN cr.developer_id IN (SELECT ug.user_id FROM user_groups ug INNER JOIN groups g ON ug.group_id = g.id WHERE g.title = 'ITTools.support')
        THEN 'DEVELOPER ALREADY IN ITTools.support'
        ELSE 'DEVELOPER NOT IN ITTools.support'
    END as dev_check,
    CASE 
        WHEN cr.tester_id IN (SELECT ug.user_id FROM user_groups ug INNER JOIN groups g ON ug.group_id = g.id WHERE g.title = 'ITTools.support')
        THEN 'TESTER ALREADY IN ITTools.support'
        ELSE 'TESTER NOT IN ITTools.support'
    END as tester_check,
    CASE 
        WHEN cr.designer_id IN (SELECT ug.user_id FROM user_groups ug INNER JOIN groups g ON ug.group_id = g.id WHERE g.title = 'ITTools.support')
        THEN 'DESIGNER ALREADY IN ITTools.support'
        ELSE 'DESIGNER NOT IN ITTools.support'
    END as designer_check
FROM change_request cr
LEFT JOIN users dev ON cr.developer_id = dev.id
LEFT JOIN users tester ON cr.tester_id = tester.id
LEFT JOIN users designer ON cr.designer_id = designer.id
WHERE cr.id = 31280;

-- Step 7: Simulate the assignment query for CR 31280
SELECT '=== Assignment Simulation ===' as diagnostic_step;
SELECT 
    cr.id as cr_id,
    s.status_name,
    app.name as application_name,
    crs.active as status_active,
    @ittools_support_group_id as target_group_id,
    @tms_application_id as target_app_id,
    @assignment_user_id as assignment_user_id,
    CASE 
        WHEN app.name = 'TMS' 
             AND s.status_name IN ('Sanity Check', 'Health Check', 'Application Support Production Deployment Pre -requisites', 'Closed') 
             AND s.id IN (21, 48, 83, 49) 
             AND crs.active = '1'
             AND cr.developer_id != @assignment_user_id
        THEN 'CR MEETS ALL CRITERIA FOR ASSIGNMENT'
        ELSE 'CR DOES NOT MEET CRITERIA'
    END as assignment_eligible
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id
INNER JOIN statuses s ON crs.new_status_id = s.id,
     (SELECT @ittools_support_group_id := (SELECT id FROM groups WHERE title = 'ITTools.support' LIMIT 1)) as vars1,
     (SELECT @tms_application_id := (SELECT id FROM applications WHERE name = 'TMS' LIMIT 1)) as vars2,
     (SELECT @assignment_user_id := (SELECT u.id FROM users u INNER JOIN user_groups ug ON u.id = ug.user_id WHERE ug.group_id = @ittools_support_group_id LIMIT 1)) as vars3
WHERE cr.id = 31280
  AND crs.active = '1';

SELECT '=== DIAGNOSTIC COMPLETE ===' as final_step;
