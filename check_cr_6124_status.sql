-- Diagnostic query for CR 6124
-- Check current assignments and status for CR 6124

USE dev_test;

-- Check CR 6124 basic info and current status
SELECT 
    cr.id as cr_id,
    cr.cr_no as cr_number,
    cr.title as cr_title,
    app.name as application_name,
    s.status_name as current_status,
    cr.created_at as created_date,
    cr.updated_at as updated_date
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
WHERE cr.id = 6124 OR cr.cr_no = '6124';

-- Check group_statuses assignment for CR 6124's current status
SELECT 
    cr.id as cr_id,
    cr.cr_no as cr_number,
    s.status_name as current_status,
    gs.type as assignment_type,
    g.title as assigned_group,
    CASE 
        WHEN gs.type = 2 THEN 'VIEWBY assignment'
        WHEN gs.type = 1 THEN 'APPROVAL assignment'
        ELSE 'Other assignment'
    END as assignment_description
FROM change_request cr
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
LEFT JOIN group_statuses gs ON s.id = gs.status_id
LEFT JOIN groups g ON gs.group_id = g.id
WHERE cr.id = 6124 OR cr.cr_no = '6124';

-- Check change_request_technical_team assignment for CR 6124
SELECT 
    cr.id as cr_id,
    cr.cr_no as cr_number,
    s.status_name as current_status,
    g.title as technical_team_assigned,
    crt.created_at as assignment_date,
    crt.updated_at as last_updated
FROM change_request cr
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
LEFT JOIN change_request_technical_team crt ON cr.id = crt.cr_id
LEFT JOIN groups g ON crt.technical_team_id = g.id
WHERE cr.id = 6124 OR cr.cr_no = '6124';

-- Check if CR 6124 should be updated based on our criteria
SELECT 
    cr.id as cr_id,
    cr.cr_no as cr_number,
    s.status_name as current_status,
    CASE 
        WHEN s.status_name IN (
            'Sanity Check', 
            'Health Check', 
            'Application Support Production Deployment Pre -requisites',
            'Application Support Production Deployment Pre-requisite'
        ) THEN 'SHOULD BE UPDATED'
        ELSE 'DOES NOT MEET CRITERIA'
    END as update_required,
    app.name as application_name
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
WHERE cr.id = 6124 OR cr.cr_no = '6124';
