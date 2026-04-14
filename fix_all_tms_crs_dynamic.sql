USE production_tms;

-- Comprehensive fix for ALL TMS CRs with specified conditions to show ITTools.Support

-- Step 1: Get group IDs
SET @ittools_group_id = (SELECT id FROM groups WHERE title = 'ITTools.Support' LIMIT 1);
SET @intapp_group_id = (SELECT id FROM groups WHERE title = 'int.app.support' LIMIT 1);

-- Step 2: Update all group_statuses for target statuses
UPDATE group_statuses gs
INNER JOIN statuses s ON gs.status_id = s.id
SET gs.group_id = @ittools_group_id
WHERE gs.type = 2  -- VIEWBY type
AND s.status_name IN (
    'Sanity Check', 
    'Health Check', 
    'Application Support Production Deployment Pre -requisites',
    'Application Support Production Deployment Pre-requisite'
)
AND gs.group_id = @intapp_group_id;  -- Only update those currently mapped to int.app.support

-- Step 3: Show update summary
SELECT 
    'UPDATE SUMMARY' as info,
    @ittools_group_id as ittools_group_id,
    @intapp_group_id as intapp_group_id,
    (SELECT COUNT(*) FROM group_statuses WHERE group_id = @ittools_group_id AND type = 2) as ittools_total_after,
    (SELECT COUNT(*) FROM group_statuses WHERE group_id = @intapp_group_id AND type = 2) as intapp_total_after,
    ROW_COUNT() as records_updated
FROM group_statuses gs
INNER JOIN statuses s ON gs.status_id = s.id
WHERE gs.type = 2
AND s.status_name IN (
    'Sanity Check', 
    'Health Check', 
    'Application Support Production Deployment Pre -requisites',
    'Application Support Production Deployment Pre-requisite'
)
AND gs.group_id = @ittools_group_id;

-- Step 4: Show sample of updated CRs (first 10)
SELECT 
    cr.id as cr_id,
    cr.cr_no as cr_number,
    cr.title as cr_title,
    app.name as application_name,
    s.status_name as current_status,
    g.title as currently_assigned_group,
    cr.created_at as created_date,
    cr.updated_at as updated_date,
    cr.requester_name as created_by,
    cr.requester_email as created_by_email
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
INNER JOIN group_statuses gs ON s.id = gs.status_id AND gs.type = 2
INNER JOIN groups g ON gs.group_id = g.id
WHERE app.name = 'TMS'
AND s.status_name IN (
    'Sanity Check', 
    'Health Check', 
    'Application Support Production Deployment Pre -requisites',
    'Application Support Production Deployment Pre-requisite'
)
ORDER BY s.status_name, cr.created_at DESC
LIMIT 10;
