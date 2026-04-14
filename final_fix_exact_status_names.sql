USE production_tms;

-- Final fix: Use EXACT status names from database

-- Step 1: Update status 223 to map to ITTools.Support
UPDATE group_statuses 
SET group_id = 118
WHERE status_id = 223 AND type = 2;

-- Step 2: Update status 48 to map to ITTools.Support  
UPDATE group_statuses 
SET group_id = 118
WHERE status_id = 48 AND type = 2;

-- Step 3: Update status 21 to map to ITTools.Support
UPDATE group_statuses 
SET group_id = 118
WHERE status_id = 21 AND type = 2;

-- Step 4: Update status 194 to map to ITTools.Support
UPDATE group_statuses 
SET group_id = 118
WHERE status_id = 194 AND type = 2;

-- Step 5: Show all target statuses after updates
SELECT 
    s.id as status_id,
    s.status_name,
    gs.group_id,
    g.title as group_title,
    gs.type
FROM statuses s
LEFT JOIN group_statuses gs ON s.id = gs.status_id AND gs.type = 2
LEFT JOIN groups g ON gs.group_id = g.id
WHERE s.id IN (83, 223, 48, 21, 194)
ORDER BY s.status_name, g.title;

-- Step 6: Test CR 6186 result
SELECT 
    'FINAL TEST' as step,
    cr.id as cr_id,
    cr.cr_no,
    s.status_name as actual_status_name,
    g.title as displayed_group
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
INNER JOIN group_statuses gs ON s.id = gs.status_id AND gs.type = 2
INNER JOIN groups g ON gs.group_id = g.id
WHERE (cr.id = 31280 OR cr.cr_no = 6186)
ORDER BY crs.id DESC
LIMIT 1;
