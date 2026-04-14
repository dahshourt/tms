USE production_tms;

-- Debug GetViewGroup logic step by step for CR 6186

-- Step 1: Get current status for CR 6186
SELECT 
    crs.id,
    crs.cr_id,
    crs.new_status_id,
    s.status_name
FROM change_request_statuses crs
INNER JOIN statuses s ON crs.new_status_id = s.id
WHERE crs.cr_id = 31280 AND crs.active = '1'
ORDER BY crs.id DESC
LIMIT 1;

-- Step 2: Check view_by_group_statuses for this status
SELECT 
    vgs.id,
    vgs.status_id,
    vgs.group_id,
    g.title as group_title
FROM view_by_group_statuses vgs
INNER JOIN groups g ON vgs.group_id = g.id
WHERE vgs.status_id = (SELECT new_status_id FROM change_request_statuses WHERE cr_id = 31280 AND active = '1' ORDER BY id DESC LIMIT 1);

-- Step 3: Check group_applications filtering
SELECT 
    ga.id,
    ga.group_id,
    ga.application_id,
    app.name as app_name,
    g.title as final_group_title
FROM group_applications ga
INNER JOIN applications app ON ga.application_id = app.id
INNER JOIN groups g ON ga.group_id = g.id
WHERE app.name = 'TMS' AND ga.group_id IN (
    SELECT vgs.group_id 
    FROM view_by_group_statuses vgs 
    WHERE vgs.status_id = (SELECT new_status_id FROM change_request_statuses WHERE cr_id = 31280 AND active = '1' ORDER BY id DESC LIMIT 1)
);

-- Step 4: Direct test - what should GetViewGroup(88) return?
SELECT 
    vgs.status_id,
    vgs.group_id,
    g.title as group_title,
    ga.application_id,
    app.name as app_name
FROM view_by_group_statuses vgs
INNER JOIN groups g ON vgs.group_id = g.id
LEFT JOIN group_applications ga ON g.id = ga.group_id
LEFT JOIN applications app ON ga.application_id = app.id
WHERE vgs.status_id = (SELECT new_status_id FROM change_request_statuses WHERE cr_id = 31280 AND active = '1' ORDER BY id DESC LIMIT 1)
  AND (ga.application_id IS NULL OR ga.application_id = 88);
