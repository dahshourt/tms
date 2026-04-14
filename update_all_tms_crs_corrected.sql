USE dev_test;

-- Corrected solution: Update ALL TMS CRs with specified conditions to show ITTools.Support
-- Using correct table name: group_statuses

-- Step 1: Find the ITTools.Support and int.app.support group IDs
SET @ittools_group_id = (SELECT id FROM groups WHERE title = 'ITTools.Support' LIMIT 1);
SET @intapp_group_id = (SELECT id FROM groups WHERE title = 'int.app.support' LIMIT 1);

-- Step 2: Update group_statuses for TMS-related statuses - reassign from int.app.support to ITTools.support
UPDATE group_statuses gs
INNER JOIN statuses s ON gs.status_id = s.id
INNER JOIN groups g ON gs.group_id = g.id
SET gs.group_id = @ittools_group_id
WHERE 
gs.type = 2  -- VIEWBY type
AND g.title = 'int.app.support'  -- Only reassign from int.app.support
AND s.status_name IN (
    'Sanity Check', 
    'Health Check', 
    'Application Support Production Deployment Pre -requisites',
    'Application Support Production Deployment Pre-requisite'
)
AND EXISTS (
    SELECT 1 FROM change_request_statuses crs
    INNER JOIN change_request cr ON crs.cr_id = cr.id
    INNER JOIN applications app ON cr.application_id = app.id
    WHERE crs.new_status_id = s.id 
    AND (app.name = 'TMS' OR cr.id = 31198)
    AND crs.active = '1'
);

-- Step 2b: Additional check for CR 31198 - Update technical team assignment if needed
-- Check if CR 31198 exists and has the specified status
UPDATE change_request_technical_team crt
SET crt.technical_team_id = @ittools_group_id
WHERE crt.cr_id = 31198
AND EXISTS (
    SELECT 1 FROM change_request_statuses crs
    INNER JOIN statuses s ON crs.new_status_id = s.id
    WHERE crs.cr_id = 31198 
    AND crs.active = '1'
    AND s.status_name IN (
        'Sanity Check', 
        'Health Check', 
        'Application Support Production Deployment Pre -requisites',
        'Application Support Production Deployment Pre-requisite'
    )
);

-- If CR 31198 has no technical team assignment, create one
INSERT INTO change_request_technical_team (cr_id, technical_team_id, created_at, updated_at)
SELECT 31198, @ittools_group_id, NOW(), NOW()
WHERE EXISTS (
    SELECT 1 FROM change_request_statuses crs
    INNER JOIN statuses s ON crs.new_status_id = s.id
    WHERE crs.cr_id = 31198 
    AND crs.active = '1'
    AND s.status_name IN (
        'Sanity Check', 
        'Health Check', 
        'Application Support Production Deployment Pre -requisites',
        'Application Support Production Deployment Pre-requisite'
    )
)
AND NOT EXISTS (
    SELECT 1 FROM change_request_technical_team crt
    WHERE crt.cr_id = 31198
);

-- Step 3: Show affected CRs count
SELECT 
    COUNT(DISTINCT cr.id) as total_affected_crs,
    'TMS CRs with specified statuses' as description
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
WHERE (app.name = 'TMS' OR cr.id = 31198)
AND s.status_name IN (
    'Sanity Check', 
    'Health Check', 
    'Application Support Production Deployment Pre -requisites',
    'Application Support Production Deployment Pre-requisite'
);

-- Step 4: Show sample of reassigned CRs (first 10) - those moved from int.app.support to ITTools.support
SELECT 
    cr.id as cr_id,
    cr.cr_no as cr_number,
    cr.title as cr_title,
    app.name as application_name,
    s.status_name as current_status,
    'ITTools.Support' as newly_assigned_group,
    'int.app.support' as previously_assigned_group,
    cr.created_at as created_date,
    cr.updated_at as updated_date,
    cr.requester_name as created_by,
    cr.requester_email as created_by_email
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
INNER JOIN group_statuses gs ON s.id = gs.status_id AND gs.type = 2
INNER JOIN groups g ON gs.group_id = g.id
WHERE app.name = 'TMS'
AND s.status_name IN (
    'Sanity Check', 
    'Health Check', 
    'Application Support Production Deployment Pre -requisites',
    'Application Support Production Deployment Pre-requisite'
)
AND g.title = 'ITTools.Support'
ORDER BY s.status_name, cr.created_at DESC
LIMIT 10;

-- Step 5: Summary of changes made
SELECT 
    'SUMMARY' as info,
    @ittools_group_id as ittools_group_id,
    @intapp_group_id as intapp_group_id,
    (SELECT COUNT(*) FROM group_statuses WHERE group_id = @ittools_group_id AND type = 2) as total_ittools_assignments,
    (SELECT COUNT(*) FROM group_statuses WHERE group_id = @intapp_group_id AND type = 2) as remaining_intapp_assignments,
    'TMS CRs with specified statuses reassigned from int.app.support to ITTools.support' as action_performed;

-- Step 6: Specific verification for CR 31198
SELECT 
    cr.id as cr_id,
    cr.cr_no as cr_number,
    cr.title as cr_title,
    app.name as application_name,
    s.status_name as current_status,
    gs_view.group_title as viewby_group_assignment,
    crt_tech.group_title as technical_team_assignment
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
LEFT JOIN (
    SELECT gs.status_id, g.title as group_title
    FROM group_statuses gs
    INNER JOIN groups g ON gs.group_id = g.id
    WHERE gs.type = 2
) gs_view ON s.id = gs_view.status_id
LEFT JOIN (
    SELECT crt.cr_id, g.title as group_title
    FROM change_request_technical_team crt
    INNER JOIN groups g ON crt.technical_team_id = g.id
) crt_tech ON cr.id = crt_tech.cr_id
WHERE cr.id = 31198;
