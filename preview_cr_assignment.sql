-- Preview Change Requests that will be assigned to ITTools.Support
-- This query shows all CRs that match the criteria before updating

SELECT 
    cr.id as cr_id,
    cr.cr_no,
    cr.title,
    app.name as application_name,
    s.status_name as current_status,
    cr.created_at,
    cr.updated_at
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id
INNER JOIN statuses s ON crs.new_status_id = s.id
WHERE app.name = 'TMS'
  AND crs.active = '1'
  AND s.status_name IN (
      'Sanity Check', 
      'Health Check', 
      'Application Support Production Deployment Pre-requisite', 
      'Closed'
  )
ORDER BY cr.id;
