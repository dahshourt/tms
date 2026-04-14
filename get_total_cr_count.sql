-- Query to get total number of Change Requests (CRs)
-- This returns the count of all CRs in the system

USE production_tms;

-- Basic count of all CRs
SELECT COUNT(*) as total_cr_count
FROM change_request;

-- Alternative: Count with additional details
SELECT 
    COUNT(*) as total_cr_count,
    MIN(created_at) as earliest_cr_created,
    MAX(created_at) as latest_cr_created,
    COUNT(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 1 END) as crs_last_30_days,
    COUNT(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) THEN 1 END) as crs_last_7_days
FROM change_request;

-- Count by current status
SELECT 
    s.status_name,
    COUNT(*) as cr_count
FROM change_request cr
INNER JOIN change_request_statuses crs ON cr.id = crs.cr_id AND crs.active = '1'
INNER JOIN statuses s ON crs.new_status_id = s.id
GROUP BY s.status_name
ORDER BY cr_count DESC;
