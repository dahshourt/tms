-- Check all available statuses
SELECT id, status_name FROM statuses ORDER BY status_name;

-- Check for similar status names
SELECT id, status_name FROM statuses 
WHERE status_name LIKE '%Application Support%' 
   OR status_name LIKE '%Production Deployment%'
   OR status_name LIKE '%Pre-requisite%'
   OR status_name LIKE '%Prerequisite%'
ORDER BY status_name;
