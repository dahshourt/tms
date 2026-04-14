-- Fix CR 6124 assignment to ITTools.Support if it meets criteria

USE dev_test;

-- Get group IDs
SET @ittools_group_id = (SELECT id FROM groups WHERE title = 'ITTools.Support' LIMIT 1);
SET @intapp_group_id = (SELECT id FROM groups WHERE title = 'int.app.support' LIMIT 1);

-- Check if CR 6124 meets the criteria
SELECT 
    cr.id as cr_id,
    cr.cr_no as cr_number,
    s.status_name as current_status,
    app.name as application_name,
    CASE 
        WHEN s.status_name IN (
            'Sanity Check', 
            'Health Check', 
            'Application Support Production Deployment Pre -requisites',
            'Application Support Production Deployment Pre-requisite'
        ) THEN 'MEETS CRITERIA - WILL BE UPDATED'
        ELSE 'DOES NOT MEET CRITERIA'
    END as action_required
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
WHERE cr.id = 6124 OR cr.cr_no = '6124';

-- Update group_statuses for CR 6124 if it meets criteria
UPDATE group_statuses gs
INNER JOIN statuses s ON gs.status_id = s.id
INNER JOIN groups g ON gs.group_id = g.id
INNER JOIN change_request_statuses crs ON s.id = crs.new_status_id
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
AND crs.cr_id = 6124
AND crs.active = '1';

-- Update technical team assignment for CR 6124
UPDATE change_request_technical_team crt
SET crt.technical_team_id = @ittools_group_id
WHERE crt.cr_id = 6124
AND EXISTS (
    SELECT 1 FROM change_request_statuses crs
    INNER JOIN statuses s ON crs.new_status_id = s.id
    WHERE crs.cr_id = 6124 
    AND crs.active = '1'
    AND s.status_name IN (
        'Sanity Check', 
        'Health Check', 
        'Application Support Production Deployment Pre -requisites',
        'Application Support Production Deployment Pre-requisite'
    )
);

-- If CR 6124 has no technical team assignment, create one
INSERT INTO change_request_technical_team (cr_id, technical_team_id, created_at, updated_at)
SELECT 6124, @ittools_group_id, NOW(), NOW()
WHERE EXISTS (
    SELECT 1 FROM change_request_statuses crs
    INNER JOIN statuses s ON crs.new_status_id = s.id
    WHERE crs.cr_id = 6124 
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
    WHERE crt.cr_id = 6124
);

-- Verify the changes for CR 6124
SELECT 
    cr.id as cr_id,
    cr.cr_no as cr_number,
    s.status_name as current_status,
    gs_view.group_title as viewby_group_assignment,
    crt_tech.group_title as technical_team_assignment,
    'AFTER UPDATE' as status
FROM change_request cr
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
WHERE cr.id = 6124 OR cr.cr_no = '6124';
