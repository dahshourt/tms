-- Delete data that was inserted or updated on 2026-06-02
-- WARNING: This will permanently delete data. Backup your database before running!

USE production_tms;

-- Start transaction for safety
START TRANSACTION;

-- Delete from child tables first (to maintain referential integrity)

-- Delete from change_request_technical_team (records from 2026-06-02)
DELETE FROM change_request_technical_team 
WHERE DATE(created_at) = '2026-06-02' 
   OR DATE(updated_at) = '2026-06-02';

-- Delete from change_request_statuses (records from 2026-06-02)
DELETE FROM change_request_statuses 
WHERE DATE(created_at) = '2026-06-02' 
   OR DATE(updated_at) = '2026-06-02';

-- Delete from attachements_crs (records from 2026-06-02)
DELETE FROM attachements_crs 
WHERE DATE(created_at) = '2026-06-02' 
   OR DATE(updated_at) = '2026-06-02';

-- Delete from cab_cr_users (records from 2026-06-02)
DELETE FROM cab_cr_users 
WHERE DATE(created_at) = '2026-06-02' 
   OR DATE(updated_at) = '2026-06-02';

-- Delete from cab_crs (records from 2026-06-02)
DELETE FROM cab_crs 
WHERE DATE(created_at) = '2026-06-02' 
   OR DATE(updated_at) = '2026-06-02';

-- Delete from defects (records from 2026-06-02)
DELETE FROM defects 
WHERE DATE(created_at) = '2026-06-02' 
   OR DATE(updated_at) = '2026-06-02';

-- Delete from technical_crs (records from 2026-06-02)
DELETE FROM technical_crs 
WHERE DATE(created_at) = '2026-06-02' 
   OR DATE(updated_at) = '2026-06-02';

-- Delete from application_impact (records from 2026-06-02)
DELETE FROM application_impact 
WHERE DATE(created_at) = '2026-06-02' 
   OR DATE(updated_at) = '2026-06-02';

-- Delete from associated_crs (records from 2026-06-02)
DELETE FROM associated_crs 
WHERE DATE(created_at) = '2026-06-02' 
   OR DATE(updated_at) = '2026-06-02';

-- Delete from group_statuses (records from 2026-06-02)
DELETE FROM group_statuses 
WHERE DATE(created_at) = '2026-06-02' 
   OR DATE(updated_at) = '2026-06-02';

-- Now delete from parent tables

-- Delete from change_request (records from 2026-06-02)
DELETE FROM change_request 
WHERE DATE(created_at) = '2026-06-02' 
   OR DATE(updated_at) = '2026-06-02';

-- Delete from users (records from 2026-06-02)
DELETE FROM users 
WHERE DATE(created_at) = '2026-06-02' 
   OR DATE(updated_at) = '2026-06-02';

-- Delete from applications (records from 2026-06-02)
DELETE FROM applications 
WHERE DATE(created_at) = '2026-06-02' 
   OR DATE(updated_at) = '2026-06-02';

-- Delete from statuses (records from 2026-06-02)
DELETE FROM statuses 
WHERE DATE(created_at) = '2026-06-02' 
   OR DATE(updated_at) = '2026-06-02';

-- Delete from groups (records from 2026-06-02)
DELETE FROM groups 
WHERE DATE(created_at) = '2026-06-02' 
   OR DATE(updated_at) = '2026-06-02';

-- Delete from categories (records from 2026-06-02)
DELETE FROM categories 
WHERE DATE(created_at) = '2026-06-02' 
   OR DATE(updated_at) = '2026-06-02';

-- Delete from priorities (records from 2026-06-02)
DELETE FROM priorities 
WHERE DATE(created_at) = '2026-06-02' 
   OR DATE(updated_at) = '2026-06-02';

-- Delete from workflow_types (records from 2026-06-02)
DELETE FROM workflow_types 
WHERE DATE(created_at) = '2026-06-02' 
   OR DATE(updated_at) = '2026-06-02';

-- Delete from units (records from 2026-06-02)
DELETE FROM units 
WHERE DATE(created_at) = '2026-06-02' 
   OR DATE(updated_at) = '2026-06-02';

-- Delete from departments (records from 2026-06-02)
DELETE FROM departments 
WHERE DATE(created_at) = '2026-06-02' 
   OR DATE(updated_at) = '2026-06-02';

-- Delete from deployment_impacts (records from 2026-06-02)
DELETE FROM deployment_impacts 
WHERE DATE(created_at) = '2026-06-02' 
   OR DATE(updated_at) = '2026-06-02';

-- Show summary of what will be deleted (run this first to preview)
SELECT 'change_request_technical_team' as table_name, COUNT(*) as records_to_delete 
FROM change_request_technical_team 
WHERE DATE(created_at) = '2026-06-02' OR DATE(updated_at) = '2026-06-02'

UNION ALL

SELECT 'change_request_statuses' as table_name, COUNT(*) as records_to_delete 
FROM change_request_statuses 
WHERE DATE(created_at) = '2026-06-02' OR DATE(updated_at) = '2026-06-02'

UNION ALL

SELECT 'change_request' as table_name, COUNT(*) as records_to_delete 
FROM change_request 
WHERE DATE(created_at) = '2026-06-02' OR DATE(updated_at) = '2026-06-02'

UNION ALL

SELECT 'users' as table_name, COUNT(*) as records_to_delete 
FROM users 
WHERE DATE(created_at) = '2026-06-02' OR DATE(updated_at) = '2026-06-02'

UNION ALL

SELECT 'applications' as table_name, COUNT(*) as records_to_delete 
FROM applications 
WHERE DATE(created_at) = '2026-06-02' OR DATE(updated_at) = '2026-06-02';

-- Commit the transaction
-- COMMIT;

-- Or rollback if something goes wrong
-- ROLLBACK;

-- IMPORTANT: 
-- 1. Run the SELECT query first to see what will be deleted
-- 2. Backup your database before running the DELETE statements
-- 3. Uncomment COMMIT when you're ready to execute
-- 4. Use ROLLBACK if you need to undo the changes
