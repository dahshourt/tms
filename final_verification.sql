USE production_tms;

-- Final verification: What exactly exists in database

-- Step 1: Show all statuses with similar names
SELECT 
    id,
    status_name,
    CASE 
        WHEN status_name LIKE '%Sanity%' THEN 'Sanity Check Match'
        WHEN status_name LIKE '%Health%' THEN 'Health Check Match'  
        WHEN status_name LIKE '%Application Support%' THEN 'Application Support Match'
        WHEN status_name LIKE '%Pre-requisite%' THEN 'Pre-requisite Match'
        ELSE 'Other'
    END as match_type
FROM statuses 
WHERE status_name LIKE '%Sanity%' 
   OR status_name LIKE '%Health%'
   OR status_name LIKE '%Application Support%'
   OR status_name LIKE '%Pre-requisite%'
ORDER BY status_name;

-- Step 2: Show current group_statuses for these statuses
SELECT 
    s.id as status_id,
    s.status_name,
    gs.group_id,
    g.title as group_title,
    gs.type
FROM statuses s
LEFT JOIN group_statuses gs ON s.id = gs.status_id AND gs.type = 2
LEFT JOIN groups g ON gs.group_id = g.id
WHERE s.status_name LIKE '%Sanity%' 
   OR s.status_name LIKE '%Health%'
   OR s.status_name LIKE '%Application Support%'
   OR s.status_name LIKE '%Pre-requisite%'
ORDER BY s.status_name, g.title;

-- Step 3: Check what CR 6186 actually uses
SELECT 
    cr.id as cr_id,
    cr.cr_no,
    crs.id as cr_status_id,
    s.status_name as actual_status_name,
    gs.group_id as actual_group_id,
    g.title as actual_group_title
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
LEFT JOIN group_statuses gs ON s.id = gs.status_id AND gs.type = 2
LEFT JOIN groups g ON gs.group_id = g.id
WHERE (cr.id = 31280 OR cr.cr_no = 6186)
ORDER BY crs.id DESC
LIMIT 1;
