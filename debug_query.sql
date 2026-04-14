-- Debug step 1: Check if TMS application exists
SELECT id, name FROM applications WHERE name = 'TMS';

-- Debug step 2: Check if statuses exist
SELECT id, status_name FROM statuses 
WHERE status_name IN ('Sanity Check', 'Health Check', 'Application Support Production Deployment Pre -requisites');

-- Debug step 3: Check if group exists
SELECT id, title FROM groups WHERE title = 'int.app.support';

-- Debug step 4: Check base data without group filter
SELECT *
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
LEFT JOIN change_request_technical_team crt ON cr.id = crt.cr_id
LEFT JOIN groups g ON crt.technical_team_id = g.id
WHERE app.name = 'TMS'
  AND s.status_name IN ('Sanity Check', 'Health Check', 'Application Support Production Deployment Pre -requisites')
  AND g.title = 'int.app.support';
