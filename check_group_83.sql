USE production_tms;

-- Check what group ID 83 actually is
SELECT id, title FROM groups WHERE id = 83;

-- Check all groups with 'int.app.support' in title
SELECT id, title FROM groups WHERE title LIKE '%int.app.support%';

-- Check view_by_group_statuses for status ID 2599
SELECT 
    vgs.id,
    vgs.status_id,
    vgs.group_id,
    g.title as group_title
FROM view_by_group_statuses vgs
INNER JOIN groups g ON vgs.group_id = g.id
WHERE vgs.status_id = 2599;

-- The issue: Status 2599 maps to group 83 (not 118)
-- Need to update view_by_group_statuses to map to group 118 (ITTools.Support)
UPDATE view_by_group_statuses 
SET group_id = 118 
WHERE status_id = 2599;

-- Verify the update
SELECT 
    vgs.id,
    vgs.status_id,
    vgs.group_id,
    g.title as group_title
FROM view_by_group_statuses vgs
INNER JOIN groups g ON vgs.group_id = g.id
WHERE vgs.status_id = 2599;
