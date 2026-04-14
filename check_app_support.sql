USE production_tms;

-- Check the applications table structure for app_support field
DESCRIBE applications;

-- Check CR 6186's application and app_support value
SELECT 
    cr.id as cr_id,
    cr.cr_no,
    cr.title,
    app.id as app_id,
    app.name as app_name,
    app.app_support
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
WHERE (cr.id = 31280 OR cr.cr_no = 6186);

-- Check all applications with app_support = 'int.app.support'
SELECT id, name, app_support FROM applications WHERE app_support = 'int.app.support';

-- This is likely the logic the web interface uses:
SELECT 
    cr.id as cr_id,
    cr.cr_no,
    cr.title,
    app.name as application_name,
    app.app_support as currently_assigned_group
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
WHERE (cr.id = 31280 OR cr.cr_no = 6186);
