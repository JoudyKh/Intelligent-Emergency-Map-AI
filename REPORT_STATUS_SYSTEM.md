# Report Status System

This document describes the comprehensive status system implemented for reports in the application.

## Overview

The report status system allows users with different roles to update report statuses according to predefined rules and permissions. Each status change is tracked with a timestamp and the user who made the change.

## Status Types

The system includes the following statuses:

- **SUBMITTED** - Initial status when a report is created
- **WAITING_FOR_RESPONSE** - Report is waiting for a response
- **ASSIGNED** - Report has been assigned to a support team
- **IN_RESOLVE** - Report is being actively resolved
- **RESOLVED** - Report has been resolved
- **CLOSED** - Report has been closed
- **DELETED** - Report has been deleted

## Role Hierarchy & Permissions

### Role Structure
```
Admin (Highest Authority)
    ↓
Coordinator (Manages Responders)
    ↓
Responder (Handles Assigned Reports)
    ↓
Citizen (Creates Reports)
```

### Citizen Role
- Can view: SUBMITTED, WAITING_FOR_RESPONSE, RESOLVED, CLOSED
- Can transition from:
  - SUBMITTED → WAITING_FOR_RESPONSE
  - WAITING_FOR_RESPONSE → RESOLVED, CLOSED
  - RESOLVED → CLOSED

### Admin Role
- Can view: All statuses
- Can transition to any status from any current status
- Has full control over the report lifecycle

### Responder Role
- Can view: ASSIGNED, IN_RESOLVE, RESOLVED, CLOSED
- Can transition from:
  - ASSIGNED → IN_RESOLVE, RESOLVED, CLOSED
  - IN_RESOLVE → RESOLVED, CLOSED
  - RESOLVED → CLOSED

### Coordinator Role
- Can view: SUBMITTED, WAITING_FOR_RESPONSE, ASSIGNED, IN_RESOLVE, RESOLVED, CLOSED
- Can transition from:
  - SUBMITTED → WAITING_FOR_RESPONSE, ASSIGNED
  - WAITING_FOR_RESPONSE → ASSIGNED, RESOLVED, CLOSED
  - ASSIGNED → IN_RESOLVE, RESOLVED, CLOSED
  - IN_RESOLVE → RESOLVED, CLOSED
  - RESOLVED → CLOSED
- **Role**: Manages and supervises Responders, acts as bridge between Responders and higher authorities
- **Responsibilities**:
  - Reviews submitted reports and assigns them to appropriate Responders
  - Monitors report progress and ensures timely resolution
  - Escalates complex issues to Admin level when necessary
  - Coordinates between multiple Responders on related reports
  - Provides oversight and quality control for report resolution

## API Endpoints

### Create Report Status
```
POST /api/v1/reports/{report}/status
```

**Request Body:**
```json
{
    "status": "assigned",
    "notes": "Report assigned to support team"
}
```

**Response:**
```json
{
    "message": "Status updated successfully",
    "data": {
        "id": 1,
        "status": "assigned",
        "status_display": "Assigned",
        "status_color": "purple",
        "notes": "Report assigned to support team",
        "created_by": {
            "id": 1,
            "name": "Admin User"
        },
        "created_at": "2024-01-01T00:00:00.000000Z"
    }
}
```

### Get Reports with Status Filtering
```
GET /api/v1/reports?filter[statuses][]=assigned&filter[statuses][]=in_resolve
```

**Query Parameters:**
- `filter[statuses][]` - Array of statuses to filter by (default: all)
- `filter[statuses][]=all` - Include all statuses

## Database Structure

### report_statuses Table
- `id` - Primary key
- `report_id` - Foreign key to reports table
- `status` - Status enum value
- `created_by` - Foreign key to users table
- `notes` - Optional notes about the status change
- `created_at` - Timestamp of status creation
- `updated_at` - Timestamp of last update

## Usage Examples

### Adding Initial Status to Reports
```bash
php artisan reports:add-initial-statuses
```

### Seeding Database
```bash
php artisan db:seed --class=ReportSeeder
```

### Running Tests
```bash
php artisan test tests/Feature/ReportStatusTest.php
```

## Implementation Details

### Models
- `Report` - Main report model with status relationships and one conversation
- `ReportStatus` - Status history model
- `Conversation` - Single conversation per report for all communication
- `Participant` - Users participating in report conversations
- `Message` - Individual messages within conversations

### Services
- `ReportService` - Main report operations
- `ReportStatusService` - Status-specific operations

### Controllers
- `ReportController` - Main report endpoints
- `ReportStatusController` - Status management endpoints

### Resources
- `ReportResource` - Report data transformation
- `ReportStatusResource` - Status data transformation
- `ReportResourceCollection` - Collection transformation

### Validation
- `StoreReportStatusRequest` - Status creation validation with role-based authorization

## Status Transitions

The system enforces valid status transitions based on user roles. Invalid transitions will result in a 403 Forbidden response.

## Filtering

Reports can be filtered by status using the `filter[statuses]` parameter. This allows users to view reports in specific states, such as only showing assigned reports or reports in progress.

## Notes

Each status change can include optional notes to provide context about why the status was changed. This is useful for audit trails and communication between team members.

## Chat & Communication

### Message Permissions

The system allows different roles to send messages in report conversations based on their access level:

#### Citizen Role
- Can send messages in conversations related to their own reports
- Full access to all conversations they initiated

#### Coordinator Role
- Can send messages in any report conversation
- Has oversight and can communicate with all parties
- Can coordinate between citizens and responders

#### Responder Role
- Can send messages only in conversations for reports assigned to them
- Access limited to reports with status: `ASSIGNED` or `IN_RESOLVE`
- Cannot access conversations for unassigned reports

#### Admin Role
- Full access to all conversations and can send messages anywhere
- Can override any restrictions if needed

### Conversation Structure

Each report has exactly **one conversation** where all communication takes place. This ensures:
- **Single Thread**: All messages related to a report are in one place
- **Easy Tracking**: Simple to follow the complete communication history
- **Clear Context**: No confusion about which conversation to use

### Conversation Access Rules

1. **Report Initiator**: Always has access to their own report conversation
2. **Role-Based Access**: Coordinators and responders have conditional access based on report status
3. **Status Validation**: Responders can only access conversations for reports in their assigned status range
4. **Security**: All message access is validated through the `StoreMessageRequest` authorization logic

### Example Scenarios

- **New Report**: Only citizen and coordinator can send messages
- **Assigned Report**: Citizen, coordinator, and assigned responder can send messages
- **In Progress**: All participants can communicate during active resolution
- **Resolved/Closed**: Communication continues for follow-up and closure
