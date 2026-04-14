USE production_tms;

-- Quick test: What CR 6186 shows right now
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

-- Quick fix: Update status 2599 to ITTools.Support
UPDATE group_statuses 
SET group_id = 118
WHERE status_id = 2599 AND type = 2;

-- Verify the fix
SELECT 
    'AFTER FIX' as status,
    gs.group_id,
    g.title 
FROM group_statuses gs
INNER JOIN groups g ON gs.group_id = g.id
WHERE gs.status_id = 2599 AND gs.type = 2;
