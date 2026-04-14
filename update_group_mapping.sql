USE production_tms;

-- Check current mapping for TMS application
SELECT 
    ga.id,
    ga.group_id,
    ga.application_id,
    app.name as app_name,
    g.title as group_title
FROM group_applications ga
INNER JOIN applications app ON ga.application_id = app.id
INNER JOIN groups g ON ga.group_id = g.id
WHERE app.name = 'TMS';

-- Find ITTools.Support group ID
SELECT id, title FROM groups WHERE title = 'ITTools.Support';

-- Update group_applications to map TMS to ITTools.Support group instead of int.app.support
-- First, find the ITTools.Support group ID
SET @ittools_group_id = (SELECT id FROM groups WHERE title = 'ITTools.Support' LIMIT 1);

-- Update the mapping
UPDATE group_applications 
SET group_id = @ittools_group_id
WHERE application_id = (SELECT id FROM applications WHERE name = 'TMS' LIMIT 1);

-- Verify the update
SELECT 
    ga.id,
    ga.group_id,
    ga.application_id,
    app.name as app_name,
    g.title as group_title
FROM group_applications ga
INNER JOIN applications app ON ga.application_id = app.id
INNER JOIN groups g ON ga.group_id = g.id
WHERE app.name = 'TMS';
