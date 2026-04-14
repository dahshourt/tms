USE production_tms;

-- Check CR 6186 group assignment in database
SELECT 
    cr.id as cr_id,
    cr.cr_no,
    app.name as app_name,
    s.status_name,
    COALESCE(g.title, 'Unassigned') as db_assigned_group,
    crt.technical_team_id,
    crt.created_at as assignment_date
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
LEFT JOIN change_request_technical_team crt ON cr.id = crt.cr_id
LEFT JOIN groups g ON crt.technical_team_id = g.id
WHERE (cr.id = 6186 OR cr.cr_no = 6186);

-- Check all group assignments for CR 6186 (including inactive)
SELECT 
    crt.id,
    crt.cr_id,
    crt.technical_team_id,
    g.title as group_name,
    crt.created_at,
    crt.updated_at,
    crt.active
FROM change_request_technical_team crt
LEFT JOIN groups g ON crt.technical_team_id = g.id
WHERE crt.cr_id = 6186 OR crt.cr_id = (SELECT id FROM change_request WHERE cr_no = 6186)
ORDER BY crt.created_at DESC;
