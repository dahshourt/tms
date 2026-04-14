-- Update CR 6000 to assign group IT.BSS-Ebilling
USE dev_test;

-- Get group IDs
SET @ebilling_group_id = (SELECT id FROM groups WHERE title = 'IT.BSS-Ebilling' LIMIT 1);

-- Check current status of CR 6000 before update
SELECT 
    cr.id as cr_id,
    cr.cr_no as cr_number,
    cr.title as cr_title,
    s.status_name as current_status,
    gs_view.group_title as current_viewby_group,
    crt_tech.group_title as current_technical_team,
    'BEFORE UPDATE' as status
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
WHERE cr.id = 6000 OR cr.cr_no = '6000';

-- Update group_statuses for CR 6000 - assign to IT.BSS-Ebilling for VIEWBY type
UPDATE group_statuses gs
INNER JOIN statuses s ON gs.status_id = s.id
INNER JOIN change_request_statuses crs ON s.id = crs.new_status_id
SET gs.group_id = @ebilling_group_id
WHERE 
    gs.type = 2  -- VIEWBY type
    AND crs.cr_id = 6000
    AND crs.active = '1';

-- Update technical team assignment for CR 6000
UPDATE change_request_technical_team crt
SET crt.technical_team_id = @ebilling_group_id
WHERE crt.cr_id = 6000;

-- If CR 6000 has no technical team assignment, create one
INSERT INTO change_request_technical_team (cr_id, technical_team_id, created_at, updated_at)
SELECT 6000, @ebilling_group_id, NOW(), NOW()
WHERE NOT EXISTS (
    SELECT 1 FROM change_request_technical_team crt
    WHERE crt.cr_id = 6000
);

-- Verify the changes for CR 6000 after update
SELECT 
    cr.id as cr_id,
    cr.cr_no as cr_number,
    cr.title as cr_title,
    s.status_name as current_status,
    gs_view.group_title as updated_viewby_group,
    crt_tech.group_title as updated_technical_team,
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
WHERE cr.id = 6000 OR cr.cr_no = '6000';
