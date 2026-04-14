# ITTools.Support Auto-Assignment Implementation

## Overview
This implementation automatically assigns Change Requests (CRs) to the "ITTools.support" group when specific criteria are met:
- Status is one of: "Sanity Check", "Health Check", "Application Support Production Deployment Pre -requisites", or "Closed"
- Target system (application) is "TMS"

## Files Created

### 1. `auto_assign_ittools_support.sql`
**Purpose**: Main script for comprehensive auto-assignment with detailed logging and verification.

**Features**:
- Transaction-based execution for safety
- Detailed verification of setup
- Assignment of developer, tester, and designer roles
- Technical team assignment
- Log entry creation
- Comprehensive result reporting

**Usage**:
```sql
-- Execute the main script
SOURCE auto_assign_ittools_support.sql;
```

### 2. `quick_auto_assign.sql`
**Purpose**: Simplified script for regular execution (e.g., scheduled jobs).

**Features**:
- Direct assignment without extensive logging
- Optimized for performance
- Updates only unassigned CRs
- Returns count of affected CRs

**Usage**:
```sql
-- Execute quick assignment
SOURCE quick_auto_assign.sql;
```

### 3. `verify_auto_assignment.sql`
**Purpose**: Verification script to check assignment results.

**Features**:
- Setup verification
- Assignment status checking
- Technical team verification
- Summary statistics
- Issue identification

**Usage**:
```sql
-- Verify assignments
SOURCE verify_auto_assignment.sql;
```

## Implementation Details

### Target Criteria
- **Statuses**:
  - "Sanity Check" (ID: 21)
  - "Health Check" (ID: 48)
  - "Application Support Production Deployment Pre -requisites" (ID: 83)
  - "Closed" (ID: 49)
- **Application**: "TMS" (ID: 88)
- **Target Group**: "ITTools.support"

### Assignment Logic
1. **User Assignment**: Assigns CR to the first available user in ITTools.support group
2. **Role Assignment**: Updates developer_id, tester_id, and designer_id fields
3. **Technical Team**: Creates technical team assignment for group-level access
4. **Logging**: Creates log entries for audit trail

### Database Tables Affected
- `change_request` - Main CR assignments (developer_id, tester_id, designer_id)
- `change_request_technical_team` - Group-level assignments
- `logs` - Audit trail entries

## Deployment Instructions

### Prerequisites
1. Ensure "ITTools.support" group exists in `groups` table
2. Ensure "TMS" application exists in `applications` table
3. Ensure ITTools.support group has at least one active user
4. Verify target statuses exist in `statuses` table

### Initial Setup
1. Run the main script to perform initial assignment:
   ```sql
   SOURCE auto_assign_ittools_support.sql;
   ```

2. Verify results:
   ```sql
   SOURCE verify_auto_assignment.sql;
   ```

### Regular Maintenance
1. Schedule the quick script to run periodically (e.g., daily):
   ```sql
   SOURCE quick_auto_assign.sql;
   ```

2. Periodically verify assignments:
   ```sql
   SOURCE verify_auto_assignment.sql;
   ```

## Customization Options

### Assignment Strategy
Current implementation assigns all matching CRs to the first available ITTools.support user. You can modify this to:
- Distribute load among multiple users
- Assign based on user workload
- Use round-robin assignment
- Assign based on user expertise

### Status Criteria
To modify target statuses, update the status lists in the scripts:
```sql
-- In WHERE clauses, change:
s.status_name IN ('Sanity Check', 'Health Check', 'Application Support Production Deployment Pre -requisites', 'Closed')
AND s.id IN (21, 48, 83, 49)
```

### Application Scope
To include other applications beyond TMS, modify the application filter:
```sql
-- Change from:
WHERE app.name = 'TMS'
-- To:
WHERE app.name IN ('TMS', 'OtherApp', 'AnotherApp')
```

## Monitoring and Maintenance

### Key Metrics to Monitor
- Number of CRs auto-assigned
- Assignment success rate
- User workload distribution
- Processing time

### Troubleshooting
1. **No assignments made**: Check if ITTools.support group has users
2. **Wrong CRs assigned**: Verify status and application criteria
3. **Performance issues**: Use the quick script for regular runs
4. **Missing assignments**: Check if CRs already assigned to other users

## Security Considerations
- Scripts use appropriate permissions for database operations
- Transaction-based execution prevents partial updates
- Log entries provide audit trail
- Verify script permissions before deployment

## Future Enhancements
1. **Load Balancing**: Implement intelligent user selection
2. **Notification System**: Alert users of new assignments
3. **Dashboard**: Create monitoring interface
4. **API Integration**: Allow external system triggers
5. **Rule Engine**: Make criteria configurable via database

## Support
For issues or questions:
1. Check the verification script output
2. Review database logs
3. Verify group and application setup
4. Test with individual CR assignments
