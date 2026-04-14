-- SQL Query to Update Change Requests Assignment to ITTools.Support Group
-- 
-- Conditions:
-- - target_system = 'tms' (application name)
-- - status IN ('Sanity Check', 'Health Check', 'Application Support Production Deployment Pre-requisite', 'Closed')
-- 
-- Action: Assign CR to group 'ITTools.Support'

-- ============================================================================
-- SELECT QUERY: Preview affected rows before updating
-- ============================================================================

-- Preview CRs that will be assigned to ITTools.Support
SELECT 
    cr.id as cr_id,
    cr.cr_no as cr_number,
    cr.title as cr_title,
    app.name as application_name,
    s.status_name as current_status,
    CASE 
        WHEN crt.technical_team_id IS NOT NULL THEN g.title
        ELSE 'Unassigned'
    END as current_group_assignment,
    'WILL BE ASSIGNED TO ITTools.Support' as action
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
LEFT JOIN change_request_technical_team crt ON cr.id = crt.cr_id
LEFT JOIN groups g ON crt.technical_team_id = g.id
WHERE (app.name = 'tms' OR cr.id = 31198)
  AND s.status_name IN (
    'Sanity Check', 
    'Health Check', 
    'Application Support Production Deployment Pre-requisite', 
    'Closed'
  )
ORDER BY cr.id;

-- Count of CRs that will be affected
SELECT 
    COUNT(*) as total_crs_to_update,
    'Change Requests to be assigned to ITTools.Support' as description
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
WHERE (app.name = 'tms' OR cr.id = 31198)
  AND s.status_name IN (
    'Sanity Check', 
    'Health Check', 
    'Application Support Production Deployment Pre-requisite', 
    'Closed'
  );

-- ============================================================================
-- SAFE UPDATE QUERY: Assign CRs to ITTools.Support group
-- ============================================================================

-- Start transaction for safety
START TRANSACTION;

-- Get ITTools.Support group ID
SET @ittools_support_group_id = (SELECT id FROM groups WHERE title = 'ITTools.Support' LIMIT 1);

-- Verify group exists
SELECT @ittools_support_group_id as ittools_support_group_id;

IF @ittools_support_group_id IS NULL THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Group "ITTools.Support" not found';
END IF;

-- Remove existing technical team assignments for these CRs (to avoid duplicates)
DELETE crt FROM change_request_technical_team crt
INNER JOIN change_request cr ON crt.cr_id = cr.id
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
WHERE (app.name = 'tms' OR cr.id = 31198)
  AND s.status_name IN (
    'Sanity Check', 
    'Health Check', 
    'Application Support Production Deployment Pre-requisite', 
    'Closed'
  );

-- Assign CRs to ITTools.Support group
INSERT INTO change_request_technical_team (cr_id, technical_team_id, created_at, updated_at)
SELECT 
    cr.id,
    @ittools_support_group_id,
    NOW(),
    NOW()
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
WHERE (app.name = 'tms' OR cr.id = 31198)
  AND s.status_name IN (
    'Sanity Check', 
    'Health Check', 
    'Application Support Production Deployment Pre-requisite', 
    'Closed'
  );

-- Show assignment results
SELECT 
    COUNT(*) as crs_assigned,
    'CRs successfully assigned to ITTools.Support' as result
FROM change_request_technical_team crt
WHERE crt.technical_team_id = @ittools_support_group_id
  AND crt.created_at >= NOW() - INTERVAL 1 SECOND;

-- Verify the assignments
SELECT 
    cr.id as cr_id,
    cr.cr_no as cr_number,
    cr.title as cr_title,
    app.name as application_name,
    s.status_name as current_status,
    g.title as assigned_group,
    crt.created_at as assignment_date
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
INNER JOIN change_request_technical_team crt ON cr.id = crt.cr_id
INNER JOIN groups g ON crt.technical_team_id = g.id
WHERE (app.name = 'tms' OR cr.id = 31198)
  AND s.status_name IN (
    'Sanity Check', 
    'Health Check', 
    'Application Support Production Deployment Pre-requisite', 
    'Closed'
  )
  AND g.title = 'ITTools.Support'
ORDER BY cr.id;

-- Commit the transaction
COMMIT;

SELECT 'Assignment completed successfully' as final_status;
