USE production_tms;

-- Check current group_applications mapping for TMS
SELECT 
    ga.id,
    ga.group_id,
    ga.application_id,
    app.name as app_name,
    g.title as group_title
FROM group_applications ga
INNER JOIN applications app ON ga.application_id = app.id
INNER JOIN groups g ON ga.group_id = g.id
WHERE app.name = 'TMS';

-- Check if ITTools.Support group exists
SELECT id, title FROM groups WHERE title = 'ITTools.Support';

-- Check what group GetViewGroup() actually returns for CR 6186
-- This simulates the web logic
SELECT 
    cr.id as cr_id,
    cr.cr_no,
    s.id as status_id,
    s.status_name,
    g.title as actual_group_returned
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
INNER JOIN view_by_group_statuses vgs ON s.id = vgs.status_id
INNER JOIN groups g ON vgs.group_id = g.id
INNER JOIN group_applications ga ON g.id = ga.group_id AND ga.application_id = app.id
WHERE (cr.id = 31280 OR cr.cr_no = 6186)
ORDER BY crs.id DESC
LIMIT 1;
