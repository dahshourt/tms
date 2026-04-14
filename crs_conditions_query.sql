-- Query to return CRS Conditions with specified criteria
-- target_system = 'tms' (application name)
-- status IN ('Sanity Check', 'Health Check', 'Application Support Production Deployment Pre-requisite')
-- currently assigned_group = 'int.app.support'

SELECT 
    cr.id as cr_id,
    cr.cr_no as cr_number,
    cr.title as cr_title,
    app.name as application_name,
    s.status_name as current_status,
    CASE 
        WHEN crt.technical_team_id IS NOT NULL THEN g.title
        ELSE 'Unassigned'
    END as currently_assigned_group,
    cr.created_at as created_date,
    cr.updated_at as updated_date,
    cr.requester_name as created_by,
    cr.requester_email as created_by_email
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
LEFT JOIN change_request_technical_team crt ON cr.id = crt.cr_id
LEFT JOIN groups g ON crt.technical_team_id = g.id
WHERE app.name = 'TMS'
  AND s.status_name IN ('Sanity Check', 'Health Check', 'Application Support Production Deployment Pre -requisites')
  AND (g.title = 'int.app.support' OR g.title IS NULL)
ORDER BY 
    s.status_name,
    cr.created_at DESC;
