USE production_tms;

-- Check if there's a mapping in the constants or config
-- The web might have logic like:
-- if app_support = 0 and tech_team = ITTools.Support, show "int.app.support"

-- Check CR 6158 for comparison
SELECT 
    cr.id as cr_id,
    cr.cr_no,
    cr.title,
    app.id as app_id,
    app.name as app_name,
    app.app_support as app_support_group,
    COALESCE(g.title, 'Unassigned') as tech_team_group
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
LEFT JOIN change_request_technical_team crt ON cr.id = crt.cr_id
LEFT JOIN groups g ON crt.technical_team_id = g.id
WHERE (cr.id = 6158 OR cr.cr_no = 6158);

-- Check if there's a pattern - maybe all TMS apps with ITTools.Support show as int.app.support
SELECT 
    cr.id as cr_id,
    cr.cr_no,
    app.name as app_name,
    app.app_support,
    COALESCE(g.title, 'Unassigned') as tech_team,
    CASE 
        WHEN app.name = 'TMS' AND g.title = 'ITTools.Support' THEN 'Should show int.app.support'
        ELSE 'Different logic'
    END as web_display_logic
FROM change_request cr
INNER JOIN applications app ON cr.application_id = app.id
LEFT JOIN change_request_technical_team crt ON cr.id = crt.cr_id
LEFT JOIN groups g ON crt.technical_team_id = g.id
WHERE cr.id IN (6158, 31280)
ORDER BY cr.id;
