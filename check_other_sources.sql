USE production_tms;

-- Check if there's a groups table with different naming
SELECT id, title, name FROM groups WHERE title LIKE '%int%' OR title LIKE '%app%' OR title LIKE '%support%' ORDER BY title;

-- Check if there are other tables that might store group assignments
SHOW TABLES LIKE '%group%';
SHOW TABLES LIKE '%team%';
SHOW TABLES LIKE '%assignment%';

-- Check if there's a user assignment instead of group assignment
SELECT 
    cr.id as cr_id,
    cr.cr_no,
    u.name as assigned_user,
    u.email as user_email
FROM change_request cr
LEFT JOIN users u ON cr.assigned_user_id = u.id
WHERE (cr.id = 31280 OR cr.cr_no = 6186);

-- Check if there's a different assignment logic in change_request table
DESCRIBE change_request;

-- Check if there are any custom fields that might store group info
SELECT * FROM change_request_custom_fields WHERE cr_id = 31280 OR cr_id = (SELECT id FROM change_request WHERE cr_no = 6186);
