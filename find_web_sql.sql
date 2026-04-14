-- This is a guide to find the SQL query used by the web interface
-- You'll need to search in the PHP application files

-- Look for these patterns in the PHP code:
-- 1. Search for files that handle CR display/search
-- 2. Look for SQL queries that join with groups table
-- 3. Check for any hardcoded group name mapping

-- Common file locations to check:
-- - controllers/SearchController.php
-- - models/ChangeRequest.php  
-- - views/search/result.php
-- - Any files with "search" or "change_request" in the name

-- SQL patterns to look for in PHP files:
-- SELECT * FROM change_request WHERE ...
-- LEFT JOIN groups ON ...
-- WHERE groups.title = ...
-- int.app.support
-- ITTools.Support

-- The web interface likely uses one of these approaches:
-- 1. Direct database query (like our queries)
-- 2. Cached data in session
-- 3. Hardcoded group mapping in PHP code
-- 4. Different database connection

-- To find the exact query, search the PHP files for:
-- grep -r "int.app.support" /path/to/tms/
-- grep -r "groups.*title" /path/to/tms/
-- grep -r "change_request.*group" /path/to/tms/
