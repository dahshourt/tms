USE production_tms;

-- Comprehensive diagnostic: Why CR 6186 still shows wrong group

-- Step 1: Check ALL group_statuses records for status 2599
SELECT 
    gs.id,
    gs.status_id,
    gs.group_id,
    gs.type,
    g.title as group_title
FROM group_statuses gs
INNER JOIN groups g ON gs.group_id = g.id
WHERE gs.status_id = 2599
ORDER BY gs.type;

-- Step 2: Check if there are multiple mappings for the same status
SELECT 
    'MULTIPLE MAPPINGS CHECK' as info,
    COUNT(*) as total_mappings,
    GROUP_CONCAT(DISTINCT gs.group_id) as group_ids,
    GROUP_CONCAT(DISTINCT g.title) as group_titles
FROM group_statuses gs
INNER JOIN groups g ON gs.group_id = g.id
WHERE gs.status_id = 2599 AND gs.type = 2;

-- Step 3: Check what the PHP GetViewGroup method would actually return
-- This simulates the exact logic from Status.php
SELECT 
    'GETVIEWGROUP SIMULATION' as step,
    s.id as status_id,
    s.status_name,
    gs.group_id,
    g.title as group_title,
    CASE 
        WHEN ga.application_id IS NOT NULL THEN 'MATCHES TMS'
        ELSE 'NO APPLICATION MATCH'
    END as app_match
FROM statuses s
INNER JOIN group_statuses gs ON s.id = gs.status_id AND gs.type = 2
INNER JOIN groups g ON gs.group_id = g.id
LEFT JOIN group_applications ga ON g.id = ga.group_id AND ga.application_id = 88
WHERE s.id = 2599
ORDER BY CASE WHEN ga.application_id IS NOT NULL THEN 0 ELSE 1 END;

-- Step 4: Force update all records for status 2599
UPDATE group_statuses 
SET group_id = 118
WHERE status_id = 2599;

-- Step 5: Verify the forced update
SELECT 
    'AFTER FORCED UPDATE' as step,
    gs.group_id,
    g.title as group_title
FROM group_statuses gs
INNER JOIN groups g ON gs.group_id = g.id
WHERE gs.status_id = 2599 AND gs.type = 2;
