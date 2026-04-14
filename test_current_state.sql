USE production_tms;

-- Test current state: What CR 6186 shows right now
SELECT 
    cr.id as cr_id,
    cr.cr_no,
    s.status_name,
    gs.group_id,
    g.title as current_group_displayed
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
INNER JOIN group_statuses gs ON s.id = gs.status_id AND gs.type = 2
INNER JOIN groups g ON gs.group_id = g.id
WHERE (cr.id = 31280 OR cr.cr_no = 6186)
ORDER BY crs.id DESC
LIMIT 1;

-- Check if our target groups exist
SELECT 'ITTools.Support' as group_name, id, title FROM groups WHERE title = 'ITTools.Support'
UNION ALL
SELECT 'int.app.support' as group_name, id, title FROM groups WHERE title = 'int.app.support';

-- Check what needs to be updated in group_statuses
SELECT 
    gs.id,
    gs.status_id,
    s.status_name,
    gs.group_id as current_group_id,
    g.title as current_group_title,
    CASE WHEN g.title = 'ITTools.Support' THEN 'NO CHANGE NEEDED' ELSE 'NEEDS UPDATE' END as action_required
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
AND g.title = 'int.app.support';
