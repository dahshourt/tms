-- Quick auto-assignment script for ITTools.support
-- Simplified version for regular execution

-- Set variables
SET @ittools_support_group_id = (SELECT id FROM groups WHERE title = 'ITTools.support' LIMIT 1);
SET @tms_application_id = (SELECT id FROM applications WHERE name = 'TMS' LIMIT 1);
SET @assignment_user_id = (SELECT u.id FROM users u INNER JOIN user_groups ug ON u.id = ug.user_id WHERE ug.group_id = @ittools_support_group_id LIMIT 1);

-- Auto-assign CRs meeting criteria
UPDATE change_request cr
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id
INNER JOIN statuses s ON crs.new_status_id = s.id
SET 
    cr.developer_id = @assignment_user_id,
    cr.tester_id = @assignment_user_id,
    cr.designer_id = @assignment_user_id,
    cr.updated_at = NOW()
WHERE cr.application_id = @tms_application_id
  AND crs.active = '1'
  AND s.status_name IN ('Sanity Check', 'Health Check', 'Application Support Production Deployment Pre -requisites', 'Closed')
  AND s.id IN (21, 48, 83, 49)
  AND cr.developer_id != @assignment_user_id;  -- Only update if not already assigned

-- Create technical team assignments
INSERT IGNORE INTO change_request_technical_team (cr_id, technical_team_id, created_at, updated_at)
SELECT DISTINCT cr.id, @ittools_support_group_id, NOW(), NOW()
FROM change_request cr
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id
INNER JOIN statuses s ON crs.new_status_id = s.id
WHERE cr.application_id = @tms_application_id
  AND crs.active = '1'
  AND s.status_name IN ('Sanity Check', 'Health Check', 'Application Support Production Deployment Pre -requisites', 'Closed')
  AND s.id IN (21, 48, 83, 49);

-- Show count of affected CRs
SELECT COUNT(*) as crs_assigned FROM change_request cr
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id
INNER JOIN statuses s ON crs.new_status_id = s.id
WHERE cr.application_id = @tms_application_id
  AND crs.active = '1'
  AND s.status_name IN ('Sanity Check', 'Health Check', 'Application Support Production Deployment Pre -requisites', 'Closed')
  AND s.id IN (21, 48, 83, 49)
  AND cr.developer_id = @assignment_user_id;
