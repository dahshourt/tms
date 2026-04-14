USE production_tms;

-- Check if CR 6186 has multiple group assignments
SELECT 
    cr.id as cr_id,
    cr.cr_no,
    COUNT(crt.id) as total_assignments
FROM change_request cr
LEFT JOIN change_request_technical_team crt ON cr.id = crt.cr_id
WHERE (cr.id = 31280 OR cr.cr_no = 6186)
GROUP BY cr.id, cr.cr_no;

-- Check all group assignments for CR 6186 with details
SELECT 
    crt.id,
    crt.cr_id,
    crt.technical_team_id,
    g.title as group_name,
    crt.created_at,
    crt.updated_at
FROM change_request_technical_team crt
LEFT JOIN groups g ON crt.technical_team_id = g.id
WHERE crt.cr_id = 31280 OR crt.cr_id = (SELECT id FROM change_request WHERE cr_no = 6186)
ORDER BY crt.created_at DESC;

-- Check the most recent assignment (web might show this)
SELECT 
    cr.id as cr_id,
    cr.cr_no,
    g.title as most_recent_group,
    crt.created_at as assignment_date
FROM change_request cr
LEFT JOIN change_request_technical_team crt ON cr.id = crt.cr_id
LEFT JOIN groups g ON crt.technical_team_id = g.id
WHERE (cr.id = 31280 OR cr.cr_no = 6186)
ORDER BY crt.created_at DESC
LIMIT 1;
