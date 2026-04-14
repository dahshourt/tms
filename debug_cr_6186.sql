-- Debug CR 6186 step by step

-- Step 1: Check if CR 6186 exists
SELECT id, cr_no, title, application_id FROM change_request WHERE id = 6186 OR cr_no = 6186;

-- Step 2: Check CR 6186 application
SELECT cr.id, cr.cr_no, app.name as app_name
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
WHERE cr.id = 6186 OR cr.cr_no = 6186;

-- Step 3: Check CR 6186 current status
SELECT cr.id, cr.cr_no, s.status_name
FROM change_request cr
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
WHERE cr.id = 6186 OR cr.cr_no = 6186;

-- Step 4: Check CR 6186 group assignment
SELECT cr.id, cr.cr_no, g.title as group_name
FROM change_request cr
LEFT JOIN change_request_technical_team crt ON cr.id = crt.cr_id
LEFT JOIN groups g ON crt.technical_team_id = g.id
WHERE cr.id = 6186 OR cr.cr_no = 6186;

-- Step 5: Check CR 6186 with all conditions
SELECT cr.id, cr.cr_no, app.name, s.status_name, g.title as group_name
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
LEFT JOIN change_request_technical_team crt ON cr.id = crt.cr_id
LEFT JOIN groups g ON crt.technical_team_id = g.id
WHERE (cr.id = 6186 OR cr.cr_no = 6186)
  AND app.name = 'TMS'
  AND s.status_name IN ('Sanity Check', 'Health Check', 'Application Support Production Deployment Pre -requisites')
  AND g.title = 'int.app.support';
