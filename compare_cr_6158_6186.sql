USE production_tms;

-- Compare CR 6158 and CR 6186 group assignments

-- Check CR 6158
SELECT 
    cr.id as cr_id,
    cr.cr_no,
    cr.title,
    app.id as app_id,
    app.name as app_name,
    app.app_support as app_support_group,
    COALESCE(g.title, 'Unassigned') as tech_team_group
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
LEFT JOIN change_request_technical_team crt ON cr.id = crt.cr_id
LEFT JOIN groups g ON crt.technical_team_id = g.id
WHERE (cr.id = 6158 OR cr.cr_no = 6158);

-- Check CR 6186
SELECT 
    cr.id as cr_id,
    cr.cr_no,
    cr.title,
    app.id as app_id,
    app.name as app_name,
    app.app_support as app_support_group,
    COALESCE(g.title, 'Unassigned') as tech_team_group
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
LEFT JOIN change_request_technical_team crt ON cr.id = crt.cr_id
LEFT JOIN groups g ON crt.technical_team_id = g.id
WHERE (cr.id = 31280 OR cr.cr_no = 6186);

-- Check all group assignments for CR 6158
SELECT 
    crt.id,
    crt.cr_id,
    g.title as group_name,
    crt.created_at
FROM change_request_technical_team crt
LEFT JOIN groups g ON crt.technical_team_id = g.id
WHERE crt.cr_id = 6158 OR crt.cr_id = (SELECT id FROM change_request WHERE cr_no = 6158)
ORDER BY crt.created_at DESC;

-- Check all group assignments for CR 6186
SELECT 
    crt.id,
    crt.cr_id,
    g.title as group_name,
    crt.created_at
FROM change_request_technical_team crt
LEFT JOIN groups g ON crt.technical_team_id = g.id
WHERE crt.cr_id = 31280 OR crt.cr_id = (SELECT id FROM change_request WHERE cr_no = 6186)
ORDER BY crt.created_at DESC;
