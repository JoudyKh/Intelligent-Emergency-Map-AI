# Users and Roles API Documentation

This document describes the API endpoints for managing users and roles in the application.

## Base URL
All endpoints are prefixed with `/api/v1`

## Authentication
Most endpoints require authentication via Sanctum token. Include the token in the Authorization header:
```
Authorization: Bearer {your_token}
```

## Endpoints

### 1. List Users
**GET** `/users`

Retrieves a paginated list of all users with their roles and basic information.

**Query Parameters:**
- `role` (optional): Filter users by specific role (e.g., `admin`, `citizen`, `responder`)
- `search` (optional): Search users by name or email
- `per_page` (optional): Number of users per page (default: 15)

**Example Request:**
```bash
GET /api/v1/users?role=admin&search=john&per_page=10
```

**Response:**
```json
{
  "success": true,
  "data": {
    "users": [
      {
        "id": 1,
        "name": "John Doe",
        "auth_phone": {
          "id": 1,
          "number": "+1234567890",
          "type": "auth"
        },
        "profile_image": {
          "id": 1,
          "url": "https://example.com/profile.jpg",
          "thumb_url": "https://example.com/profile_thumb.jpg"
        },
        "roles": [
          {
            "id": 1,
            "name": "admin"
          }
        ]
      }
    ],
    "pagination": {
      "current_page": 1,
      "last_page": 5,
      "per_page": 10,
      "total": 50
    }
  }
}
```

### 2. Get Specific User
**GET** `/users/{user_id}`

Retrieves detailed information about a specific user.

**Example Request:**
```bash
GET /api/v1/users/1
```

**Response:**
```json
{
  "success": true,
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "auth_phone": {
        "id": 1,
        "number": "+1234567890",
        "type": "auth"
      },
      "profile_image": {
        "id": 1,
        "url": "https://example.com/profile.jpg",
        "thumb_url": "https://example.com/profile_thumb.jpg"
      },
      "roles": [
        {
          "id": 1,
          "name": "admin"
        }
      ]
    }
  }
}
```

### 3. List Roles
**GET** `/users/roles/list`

Retrieves a list of all available roles in the system.

**Example Request:**
```bash
GET /api/v1/users/roles/list
```

**Response:**
```json
{
  "success": true,
  "data": {
    "roles": [
      {
        "id": 1,
        "name": "admin"
      },
      {
        "id": 2,
        "name": "ai-agent"
      },
      {
        "id": 3,
        "name": "citizen"
      },
      {
        "id": 4,
        "name": "responder"
      },
      {
        "id": 5,
        "name": "coordinator"
      }
    ]
  }
}
```

## Available Roles

The system includes the following predefined roles:

1. **admin** - Full system access and control
2. **ai-agent** - AI assistant capabilities
3. **citizen** - Basic user with report creation abilities
4. **responder** - Emergency response personnel
5. **coordinator** - Manages responders and coordinates responses

## User Data Structure

Each user object contains:

- `id`: Unique user identifier
- `name`: User's display name
- `auth_phone`: Primary phone number for authentication
- `profile_image`: User's profile picture (if available)
- `roles`: Array of roles assigned to the user

## Error Responses

**Unauthorized (401):**
```json
{
  "success": false,
  "message": "Unauthorized - Please log in",
  "errors": {
    "auth": "Authentication required"
  }
}
```

**Forbidden (403):**
```json
{
  "success": false,
  "message": "Forbidden - Insufficient permissions",
  "errors": {
    "roles": "Required roles: admin"
  }
}
```

**Not Found (404):**
```json
{
  "success": false,
  "message": "User not found"
}
```

## Usage Examples

### Filtering Users by Role
```bash
# Get all admin users
GET /api/v1/users?role=admin

# Get all citizens
GET /api/v1/users?role=citizen
```

### Searching Users
```bash
# Search for users with "john" in their name or email
GET /api/v1/users?search=john

# Combine search and role filtering
GET /api/v1/users?search=john&role=admin
```

### Pagination
```bash
# Get first 20 users
GET /api/v1/users?per_page=20

# Get second page with 10 users per page
GET /api/v1/users?per_page=10&page=2
```

## Notes

- The `protected $with = ['roles']` in the User model ensures roles are always loaded
- Profile images are automatically converted to thumbnails and medium sizes
- Phone numbers are validated and formatted according to Syrian phone number standards
- All timestamps are automatically formatted for better readability
