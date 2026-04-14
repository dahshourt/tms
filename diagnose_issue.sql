USE production_tms;

-- Diagnose why the update didn't work

-- Step 1: Check if groups exist
SELECT 'GROUPS CHECK' as step, id, title FROM groups WHERE title IN ('ITTools.Support', 'int.app.support');

-- Step 2: Check if statuses exist
SELECT 'STATUSES CHECK' as step, id, status_name FROM statuses 
WHERE status_name IN (
    'Sanity Check', 
    'Health Check', 
    'Application Support Production Deployment Pre -requisites',
    'Application Support Production Deployment Pre-requisite'
);

-- Step 3: Check current group_statuses records
SELECT 
    'CURRENT GROUP_STATUSES' as step,
    gs.id,
    gs.status_id,
    gs.group_id,
    gs.type,
    s.status_name,
    g.title as group_title
FROM group_statuses gs
INNER JOIN statuses s ON gs.status_id = s.id
INNER JOIN groups g ON gs.group_id = g.id
WHERE gs.type = 2
AND s.status_name IN (
    'Sanity Check', 
    'Health Check', 
    'Application Support Production Deployment Pre -requisites',
    'Application Support Production Deployment Pre-requisite'
)
ORDER BY s.status_name, g.title;

-- Step 4: Check CR 6186 specific path
SELECT 
    'CR 6186 PATH' as step,
    cr.id,
    cr.cr_no,
    crs.id as cr_status_id,
    s.status_name,
    gs.group_id as current_gs_group_id,
    g.title as current_group_title
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
LEFT JOIN group_statuses gs ON s.id = gs.status_id AND gs.type = 2
LEFT JOIN groups g ON gs.group_id = g.id
WHERE (cr.id = 31280 OR cr.cr_no = 6186)
ORDER BY crs.id DESC;

-- Step 5: Manual update test
SELECT 'MANUAL UPDATE TEST' as step;
UPDATE group_statuses 
SET group_id = (SELECT id FROM groups WHERE title = 'ITTools.Support' LIMIT 1)
WHERE status_id = (SELECT new_status_id FROM change_request_statuses WHERE cr_id = 31280 AND active = '1' ORDER BY id DESC LIMIT 1)
AND type = 2;
