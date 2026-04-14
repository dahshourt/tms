-- Query to get all users in group "ITTools.support"
-- Note: Based on the database structure, "ITTools.support" appears to be a user, not a group
-- This query will work if a group named "ITTools.support" exists

-- Method 1: Direct group lookup (if ITTools.support exists as a group)
SELECT 
    u.id,
    u.user_name,
    u.name,
    u.email,
    g.title as group_name,
    ug.created_at as member_since
FROM users u
INNER JOIN user_groups ug ON u.id = ug.user_id
INNER JOIN groups g ON ug.group_id = g.id
WHERE g.title = 'ITTools.support'
ORDER BY u.name;

-- Method 2: If ITTools.support is a user, show users in the same groups as ITTools.support
SELECT 
    u.id,
    u.user_name,
    u.name,
    u.email,
    g.title as group_name,
    ug.created_at as member_since
FROM users u
INNER JOIN user_groups ug ON u.id = ug.user_id
INNER JOIN groups g ON ug.group_id = g.id
WHERE ug.group_id IN (
    SELECT group_id 
    FROM user_groups 
    WHERE user_id = (SELECT id FROM users WHERE user_name = 'ITTools.support' LIMIT 1)
)
AND u.user_name != 'ITTools.support'
ORDER BY g.title, u.name;

-- Method 3: Show all groups and their members (for reference)
SELECT 
    g.title as group_name,
    u.id,
    u.user_name,
    u.name,
    u.email,
    ug.created_at as member_since
FROM groups g
LEFT JOIN user_groups ug ON g.id = ug.group_id
LEFT JOIN users u ON ug.user_id = u.id
ORDER BY g.title, u.name;

-- Method 4: Check if ITTools.support exists and show its group memberships
SELECT 
    'ITTools.support User Info' as info,
    u.id,
    u.user_name,
    u.name,
    u.email,
    u.created_at
FROM users u
WHERE u.user_name = 'ITTools.support' OR u.email = 'ITTools.support';

-- Show groups that ITTools.support belongs to
SELECT 
    'ITTools.support Group Memberships' as info,
    g.title as group_name,
    g.description,
    ug.created_at as member_since
FROM users u
INNER JOIN user_groups ug ON u.id = ug.user_id
INNER JOIN groups g ON ug.group_id = g.id
WHERE u.user_name = 'ITTools.support' OR u.email = 'ITTools.support';
