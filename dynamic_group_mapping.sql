USE production_tms;

-- Dynamic solution: Map all TMS-related statuses to ITTools.Support group instead of int.app.support

-- Step 1: Find the ITTools.Support group ID
SET @ittools_group_id = (SELECT id FROM groups WHERE title = 'ITTools.Support' LIMIT 1);

-- Step 2: Find the int.app.support group ID (for reference)
SET @intapp_group_id = (SELECT id FROM groups WHERE title = 'int.app.support' LIMIT 1);

-- Step 3: Update all view_by_group_statuses that currently map to int.app.support
-- but should map to ITTools.Support for TMS application
UPDATE view_by_group_statuses vgs
INNER JOIN statuses s ON vgs.status_id = s.id
INNER JOIN groups g ON vgs.group_id = g.id
SET vgs.group_id = @ittools_group_id
WHERE g.title = 'int.app.support'
AND s.status_name IN (
    'Sanity Check', 
    'Health Check', 
    'Application Support Production Deployment Pre -requisites'
    'Application Support Production Deployment Pre-requisite'
);

-- Step 4: Show what was updated
SELECT 
    'BEFORE' as stage,
    vgs.status_id,
    s.status_name,
    old_group.title as old_group,
    new_group.title as new_group
FROM view_by_group_statuses vgs
INNER JOIN statuses s ON vgs.status_id = s.id
INNER JOIN groups new_group ON vgs.group_id = new_group.id
INNER JOIN groups old_group ON @intapp_group_id
WHERE vgs.status_id IN (
    SELECT status_id FROM change_request_statuses 
    WHERE cr_id = 31280 AND active = '1'
    ORDER BY id DESC LIMIT 1
)
AND new_group.title = 'ITTools.Support'

UNION ALL

SELECT 
    'AFTER' as stage,
    vgs.status_id,
    s.status_name,
    g.title as current_group
FROM view_by_group_statuses vgs
INNER JOIN statuses s ON vgs.status_id = s.id
INNER JOIN groups g ON vgs.group_id = g.id
WHERE vgs.status_id IN (
    SELECT status_id FROM change_request_statuses 
    WHERE cr_id = 31280 AND active = '1'
    ORDER BY id DESC LIMIT 1
)
AND g.title = 'ITTools.Support';

-- Step 5: Verify CR 6186 will now show ITTools.Support
SELECT 
    'FINAL RESULT' as stage,
    cr.id as cr_id,
    cr.cr_no,
    s.status_name,
    g.title as displayed_group
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
INNER JOIN view_by_group_statuses vgs ON s.id = vgs.status_id
INNER JOIN groups g ON vgs.group_id = g.id
WHERE (cr.id = 31280 OR cr.cr_no = 6186)
ORDER BY crs.id DESC
LIMIT 1;
