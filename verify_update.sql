USE production_tms;

-- Verify that the update was applied correctly

-- Step 1: Check current mapping for CR 6186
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

-- Step 2: Check if group_statuses was updated
SELECT 
    'STATUS 2599 MAPPING' as info,
    gs.group_id,
    g.title as group_title
FROM group_statuses gs
INNER JOIN groups g ON gs.group_id = g.id
WHERE gs.status_id = 2599 AND gs.type = 2;

-- Step 3: Clear Laravel cache commands (run these in terminal)
SELECT 'RUN THESE COMMANDS IN TERMINAL:' as instruction
UNION ALL
SELECT 'cd c:\xampp20\htdocs\TMS'
UNION ALL  
SELECT 'php artisan cache:clear'
UNION ALL
SELECT 'php artisan config:clear'
UNION ALL
SELECT 'php artisan view:clear';
