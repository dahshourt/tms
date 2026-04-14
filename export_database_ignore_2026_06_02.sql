-- Database export query to ignore data insertions/updates on 2026-06-02
-- This query exports data while excluding records created or modified on June 2nd, 2026

USE production_tms;

-- Export change_request table (excluding records created/updated on 2026-06-02)
SELECT 
    id, cr_no, title, description, active, developer_id, tester_id, designer_id, 
    requester_id, design_duration, start_design_time, end_design_time, 
    develop_duration, start_develop_time, end_develop_time, test_duration, 
    start_test_time, end_test_time, depend_cr_id, requester_name, requester_email, 
    requester_unit, requester_division_manager, requester_department, application_name, 
    testable, created_at, updated_at, category_id, priority_id, unit_id, 
    department_id, application_id, workflow_type_id, division_manager, 
    creator_mobile_number, calendar, CR_duration, chnage_requester_id, 
    start_CR_time, end_CR_time
FROM change_request 
WHERE DATE(created_at) != '2026-06-02' 
  AND DATE(updated_at) != '2026-06-02'
  AND id NOT IN (
    SELECT cr_id FROM change_request_statuses 
    WHERE DATE(created_at) = '2026-06-02' OR DATE(updated_at) = '2026-06-02'
  );

-- Export change_request_statuses table (excluding records from 2026-06-02)
SELECT 
    id, cr_id, old_status_id, new_status_id, active, created_at, updated_at, 
    assignment_user_id, sla, sla_dif
FROM change_request_statuses 
WHERE DATE(created_at) != '2026-06-02' 
  AND DATE(updated_at) != '2026-06-02';

-- Export change_request_technical_team table (excluding records from 2026-06-02)
SELECT 
    id, cr_id, technical_team_id, created_at, updated_at
FROM change_request_technical_team 
WHERE DATE(created_at) != '2026-06-02' 
  AND DATE(updated_at) != '2026-06-02';

-- Export users table (excluding records from 2026-06-02)
SELECT 
    id, name, email, email_verified_at, password, remember_token, 
    created_at, updated_at, mobile_number, user_type, status, employee_id
FROM users 
WHERE DATE(created_at) != '2026-06-02' 
  AND DATE(updated_at) != '2026-06-02';

-- Export applications table (excluding records from 2026-06-02)
SELECT 
    id, name, created_at, updated_at, workflow_type_id
FROM applications 
WHERE DATE(created_at) != '2026-06-02' 
  AND DATE(updated_at) != '2026-06-02';

-- Export statuses table (excluding records from 2026-06-02)
SELECT 
    id, status_name, created_at, updated_at, workflow_type_id
FROM statuses 
WHERE DATE(created_at) != '2026-06-02' 
  AND DATE(updated_at) != '2026-06-02';

-- Export groups table (excluding records from 2026-06-02)
SELECT 
    id, title, description, created_at, updated_at, workflow_type_id
FROM groups 
WHERE DATE(created_at) != '2026-06-02' 
  AND DATE(updated_at) != '2026-06-02';

-- Export categories table (excluding records from 2026-06-02)
SELECT 
    id, name, created_at, updated_at, workflow_type_id
FROM categories 
WHERE DATE(created_at) != '2026-06-02' 
  AND DATE(updated_at) != '2026-06-02';

-- Export priorities table (excluding records from 2026-06-02)
SELECT 
    id, name, created_at, updated_at, workflow_type_id
FROM priorities 
WHERE DATE(created_at) != '2026-06-02' 
  AND DATE(updated_at) != '2026-06-02';

-- Export attachements_crs table (excluding records from 2026-06-02)
SELECT 
    id, user_id, cr_id, created_at, updated_at, visible, description, 
    attachment, file_name, size
FROM attachements_crs 
WHERE DATE(created_at) != '2026-06-02' 
  AND DATE(updated_at) != '2026-06-02';

-- Export cab_crs table (excluding records from 2026-06-02)
SELECT 
    id, cr_id, created_at, updated_at, status
FROM cab_crs 
WHERE DATE(created_at) != '2026-06-02' 
  AND DATE(updated_at) != '2026-06-02';

-- Export cab_cr_users table (excluding records from 2026-06-02)
SELECT 
    id, user_id, cab_cr_id, created_at, updated_at, status
FROM cab_cr_users 
WHERE DATE(created_at) != '2026-06-02' 
  AND DATE(updated_at) != '2026-06-02';

-- Export defects table (excluding records from 2026-06-02)
SELECT 
    id, cr_id, title, description, created_by, group_id, status_id, 
    created_at, updated_at
FROM defects 
WHERE DATE(created_at) != '2026-06-02' 
  AND DATE(updated_at) != '2026-06-02';

-- Export technical_crs table (excluding records from 2026-06-02)
SELECT 
    id, cr_id, created_at, updated_at
FROM technical_crs 
WHERE DATE(created_at) != '2026-06-02' 
  AND DATE(updated_at) != '2026-06-02';

-- Alternative approach: Using mysqldump command to export entire database with WHERE conditions
/*
-- For complete database export with date filtering, use mysqldump with --where option:
mysqldump --user=your_username --password=your_password --host=localhost production_tms \
  --where="DATE(created_at) != '2026-06-02' AND DATE(updated_at) != '2026-06-02'" \
  change_request change_request_statuses change_request_technical_team users applications \
  statuses groups categories priorities attachements_crs cab_crs cab_cr_users defects technical_crs \
  > tms_export_ignore_2026_06_02.sql

-- For tables without created_at/updated_at columns:
mysqldump --user=your_username --password=your_password --host=localhost production_tms \
  workflow_types units departments deployment_impacts application_impact associated_crs \
  group_statuses > tms_export_static_tables.sql
*/
