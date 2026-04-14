-- Query to get Number of CRs Per Status where workflow type name is "In-House"
-- This shows the breakdown of CRs by status for the "In-House" workflow type

USE production_tms;

-- Count of CRs per status for "In-House" workflow type
SELECT 
    s.status_name,
    COUNT(*) as cr_count,
    ROUND(COUNT(*) * 100.0 / SUM(COUNT(*)) OVER(), 2) as percentage
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN workflow_types wt ON cr.workflow_type_id = wt.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
WHERE wt.name = 'In-House'
GROUP BY s.status_name
ORDER BY cr_count DESC;

-- Detailed breakdown with additional information
SELECT 
    s.status_name,
    COUNT(*) as cr_count,
    MIN(cr.created_at) as earliest_cr,
    MAX(cr.created_at) as latest_cr,
    COUNT(CASE WHEN cr.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 1 END) as crs_last_30_days,
    COUNT(CASE WHEN cr.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) THEN 1 END) as crs_last_7_days,
    ROUND(AVG(DATEDIFF(NOW(), cr.created_at)), 1) as avg_age_days
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN workflow_types wt ON cr.workflow_type_id = wt.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
WHERE wt.name = 'In-House'
GROUP BY s.status_name
ORDER BY cr_count DESC;

-- Total CRs in "In-House" workflow type
SELECT 
    wt.name as workflow_type,
    COUNT(*) as total_cr_count,
    COUNT(DISTINCT s.status_name) as unique_statuses
FROM change_request cr
INNER JOIN workflow_types wt ON cr.workflow_type_id = wt.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
WHERE wt.name = 'In-House'
GROUP BY wt.name;

-- Alternative: Case-insensitive search for workflow type
SELECT 
    s.status_name,
    COUNT(*) as cr_count
FROM change_request cr
INNER JOIN workflow_types wt ON cr.workflow_type_id = wt.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
WHERE LOWER(wt.name) = 'in-house'
GROUP BY s.status_name
ORDER BY cr_count DESC;

-- CRs per status with application breakdown for "In-House" workflow
SELECT 
    s.status_name,
    app.name as application_name,
    COUNT(*) as cr_count
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
INNER JOIN workflow_types wt ON cr.workflow_type_id = wt.id
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
WHERE wt.name = 'In-House'
GROUP BY s.status_name, app.name
ORDER BY s.status_name, cr_count DESC;
