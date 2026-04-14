-- Simple Safe ITTools.support Reassignment SQL Script
-- Execute this directly in MySQL/MariaDB

-- Start transaction
START TRANSACTION;

-- Find ITTools.support user dynamically
SET @ittools_user_id = (SELECT id FROM users WHERE user_name = 'ITTools.support' LIMIT 1);

-- Create temporary table for int.app.support CRs
CREATE TEMPORARY TABLE temp_reassign_crs AS
SELECT cr.id 
FROM change_request cr 
INNER JOIN applications app ON cr.application_id = app.id 
WHERE app.app_support = 1;

-- Show what will be updated
SELECT 'REASSIGNMENT SUMMARY' as info;
SELECT COUNT(*) as crs_to_process FROM temp_reassign_crs;

-- Update status actions
UPDATE change_request_statuses 
SET user_id = @ittools_user_id, updated_at = NOW()
WHERE cr_id IN (SELECT id FROM temp_reassign_crs);

-- Update attachment actions
UPDATE attachements_crs 
SET user_id = @ittools_user_id, updated_at = NOW()
WHERE cr_id IN (SELECT id FROM temp_reassign_crs);

-- Update CR assignments
UPDATE change_request 
SET developer_id = @ittools_user_id, updated_at = NOW()
WHERE id IN (SELECT id FROM temp_reassign_crs) 
AND developer_id IS NOT NULL AND developer_id != @ittools_user_id;

UPDATE change_request 
SET tester_id = @ittools_user_id, updated_at = NOW()
WHERE id IN (SELECT id FROM temp_reassign_crs) 
AND tester_id IS NOT NULL AND tester_id != @ittools_user_id;

UPDATE change_request 
SET designer_id = @ittools_user_id, updated_at = NOW()
WHERE id IN (SELECT id FROM temp_reassign_crs) 
AND designer_id IS NOT NULL AND designer_id != @ittools_user_id;

-- Clean up
DROP TEMPORARY TABLE temp_reassign_crs;

-- Commit
COMMIT;

SELECT 'REASSIGNMENT COMPLETED' as status;
