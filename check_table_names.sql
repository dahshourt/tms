USE production_tms;

-- Show all tables that might contain status-group mappings
SHOW TABLES LIKE '%group%status%';
SHOW TABLES LIKE '%view%group%';
SHOW TABLES LIKE '%status%group%';

-- Check the actual table structure from Status.php model
DESCRIBE view_by_group_statuses;

-- If that doesn't exist, check similar tables
SHOW TABLES LIKE '%group%';
