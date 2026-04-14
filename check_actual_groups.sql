-- Check what groups are actually assigned to CRs with the specified status
SELECT 
    cr.id as cr_id,
    cr.cr_no,
    app.name as app_name,
    s.status_name,
    COALESCE(g.title, 'Unassigned') as assigned_group
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
LEFT JOIN change_request_technical_team crt ON cr.id = crt.cr_id
LEFT JOIN groups g ON crt.technical_team_id = g.id
WHERE app.name = 'TMS'
  AND s.status_name IN ('Sanity Check', 'Health Check', 'Application Support Production Deployment Pre -requisites')
ORDER BY s.status_name, cr.id;

-- Also check all available groups
SELECT id, title FROM groups ORDER BY title;
