USE production_tms;

-- Comprehensive solution: Update ALL TMS CRs with specified conditions to show ITTools.Support

-- Step 1: Find the ITTools.Support and int.app.support group IDs
SET @ittools_group_id = (SELECT id FROM groups WHERE title = 'ITTools.Support' LIMIT 1);
SET @intapp_group_id = (SELECT id FROM groups WHERE title = 'int.app.support' LIMIT 1);

-- Step 2: Update ALL view_by_group_statuses for TMS-related statuses
UPDATE view_by_group_statuses vgs
INNER JOIN statuses s ON vgs.status_id = s.id
INNER JOIN groups g ON vgs.group_id = g.id
SET vgs.group_id = @ittools_group_id
WHERE g.title = 'int.app.support'
AND s.status_name IN (
    'Sanity Check', 
    'Health Check', 
    'Application Support Production Deployment Pre -requisites',
    'Application Support Production Deployment Pre-requisite'
);

-- Step 3: Show affected CRs count
SELECT 
    COUNT(DISTINCT cr.id) as total_affected_crs,
    'TMS CRs with specified statuses' as description
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
WHERE app.name = 'TMS'
AND s.status_name IN (
    'Sanity Check', 
    'Health Check', 
    'Application Support Production Deployment Pre -requisites',
    'Application Support Production Deployment Pre-requisite'
);

-- Step 4: Show sample of affected CRs (first 10)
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
INNER JOIN view_by_group_statuses vgs ON s.id = vgs.status_id
INNER JOIN groups g ON vgs.group_id = g.id
WHERE app.name = 'TMS'
AND s.status_name IN (
    'Sanity Check', 
    'Health Check', 
    'Application Support Production Deployment Pre -requisites',
    'Application Support Production Deployment Pre-requisite'
)
AND g.title = 'ITTools.Support'
ORDER BY s.status_name, cr.created_at DESC
LIMIT 10;

-- Step 5: Summary of changes made
SELECT 
    'SUMMARY' as info,
    @ittools_group_id as ittools_group_id,
    @intapp_group_id as intapp_group_id,
    (SELECT COUNT(*) FROM view_by_group_statuses WHERE group_id = @ittools_group_id) as records_updated_to_ittools,
    (SELECT COUNT(*) FROM view_by_group_statuses WHERE group_id = @intapp_group_id) as records_still_intapp;
