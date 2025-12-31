# Scenario Management API - Complete Documentation

## 📁 Project Structure (Following Clean Architecture)

The Scenario API follows the same clean architecture pattern as the Game API.

---

## File Organization

### 1. **Requests** - `app/Http/Requests/Api/V1/`

#### `StoreScenarioRequest.php`
- **Namespace**: `App\Http\Requests\Api\V1`
- **Validation Rules**:
  - `name`: required, string, max 255 chars, unique
  - `active`: optional, boolean
  - `role_ids`: optional, array of role IDs
  - `role_ids.*`: integer, must exist in roles table

#### `UpdateScenarioRequest.php`
- **Namespace**: `App\Http\Requests\Api\V1`
- **Validation Rules**: Same as Store but all fields optional (sometimes)
- **Features**: Unique validation excludes current scenario ID

---

### 2. **Resources** - `app/Http/Resources/V1/`

#### `ScenarioResource.php`
- **Namespace**: `App\Http\Resources\V1`
- **Response Format**:
```json
{
  "id": 1,
  "name": "Classic Mafia",
  "active": true,
  "roles": [
    {
      "id": 1,
      "name": "Godfather",
      "type": "mafia",
      "description": "Mafia leader"
    }
  ],
  "created_at": "2025-12-31T10:00:00.000000Z",
  "updated_at": "2025-12-31T10:00:00.000000Z"
}
```

#### `RoleResource.php`
- **Namespace**: `App\Http\Resources\V1`
- **Used for**: Transforming role data within scenarios

---

### 3. **Services** - `app/Http/Services/`

#### `ScenarioService.php`
- **Namespace**: `App\Http\Services`
- **Methods**:
  - `getAllScenarios(int $perPage = 15)` - Get all scenarios with pagination
  - `getActiveScenarios(int $perPage = 15)` - Get only active scenarios
  - `getScenarioById(int $id)` - Get single scenario with roles
  - `createScenario(array $data)` - Create new scenario
  - `updateScenario(Scenario $scenario, array $data)` - Update scenario
  - `deleteScenario(Scenario $scenario)` - Delete scenario
  - `attachRoles(Scenario $scenario, array $roleIds)` - Sync roles to scenario

---

### 4. **Controllers** - `app/Http/Controllers/Api/V1/`

#### `ScenarioController.php`
- **Namespace**: `App\Http\Controllers\Api\V1`
- **Features**:
  - Constructor injection of ScenarioService
  - Filter active scenarios with query parameter
  - Handles role attachment/detachment
  - Uses helper functions (`api_success`, `api_error`)
  - Eager loads roles relationship

**Methods**:
- `index()` - List scenarios (supports active_only filter)
- `show($id)` - Get single scenario with roles
- `store(StoreScenarioRequest)` - Create new scenario
- `update(UpdateScenarioRequest, $id)` - Update scenario
- `destroy($id)` - Delete scenario

---

### 5. **Routes** - `routes/api/v1.php`

All routes are prefixed with `/api/v1/` and protected with `auth:sanctum`

#### Scenario Routes
```
GET    /api/v1/scenarios               - List all scenarios (paginated)
GET    /api/v1/scenarios?active_only=1 - List only active scenarios
POST   /api/v1/scenarios               - Create new scenario
GET    /api/v1/scenarios/{id}          - Get scenario details with roles
PUT    /api/v1/scenarios/{id}          - Update scenario
PATCH  /api/v1/scenarios/{id}          - Partial update scenario
DELETE /api/v1/scenarios/{id}          - Delete scenario
```

---

## API Response Format

### Success Response (List)
```json
{
  "status": true,
  "data": {
    "scenarios": [
      {
        "id": 1,
        "name": "Classic Mafia",
        "active": true,
        "roles": [...],
        "created_at": "2025-12-31T10:00:00.000000Z",
        "updated_at": "2025-12-31T10:00:00.000000Z"
      }
    ],
    "pagination": {
      "current_page": 1,
      "last_page": 3,
      "per_page": 15,
      "total": 45
    }
  },
  "error": null
}
```

### Success Response (Single)
```json
{
  "status": true,
  "data": {
    "scenario": {
      "id": 1,
      "name": "Classic Mafia",
      "active": true,
      "roles": [
        {
          "id": 1,
          "name": "Godfather",
          "type": "mafia",
          "description": "Mafia leader"
        }
      ],
      "created_at": "2025-12-31T10:00:00.000000Z",
      "updated_at": "2025-12-31T10:00:00.000000Z"
    }
  },
  "error": null
}
```

### Error Response
```json
{
  "status": false,
  "data": null,
  "error": {
    "code": "SCENARIO_NOT_FOUND",
    "message": "Scenario not found"
  }
}
```

---

## Usage Examples

### 1. Get All Scenarios
```bash
GET /api/v1/scenarios
Authorization: Bearer {token}
```

### 2. Get Only Active Scenarios
```bash
GET /api/v1/scenarios?active_only=1
Authorization: Bearer {token}
```

### 3. Get Scenarios with Custom Pagination
```bash
GET /api/v1/scenarios?per_page=20&active_only=1
Authorization: Bearer {token}
```

### 4. Get Single Scenario
```bash
GET /api/v1/scenarios/1
Authorization: Bearer {token}
```

### 5. Create Scenario
```bash
POST /api/v1/scenarios
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Classic Mafia",
  "active": true,
  "role_ids": [1, 2, 3, 4, 5]
}
```

### 6. Create Scenario Without Roles
```bash
POST /api/v1/scenarios
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Custom Scenario",
  "active": false
}
```

### 7. Update Scenario (Full)
```bash
PUT /api/v1/scenarios/1
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Updated Classic Mafia",
  "active": true,
  "role_ids": [1, 2, 3, 4, 5, 6]
}
```

### 8. Update Scenario (Partial - Name Only)
```bash
PATCH /api/v1/scenarios/1
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Renamed Scenario"
}
```

### 9. Update Scenario (Partial - Active Status Only)
```bash
PATCH /api/v1/scenarios/1
Authorization: Bearer {token}
Content-Type: application/json

{
  "active": false
}
```

### 10. Update Scenario Roles Only
```bash
PATCH /api/v1/scenarios/1
Authorization: Bearer {token}
Content-Type: application/json

{
  "role_ids": [1, 3, 5, 7]
}
```

### 11. Delete Scenario
```bash
DELETE /api/v1/scenarios/1
Authorization: Bearer {token}
```

---

## Key Features

✅ **Relationship Management** - Handles many-to-many relationship with roles
✅ **Eager Loading** - Automatically loads roles to avoid N+1 queries
✅ **Active Filter** - Filter active scenarios with query parameter
✅ **Flexible Updates** - Update name, active status, and roles independently
✅ **Role Sync** - Uses Laravel's `sync()` for efficient role management
✅ **Validation** - Comprehensive validation with custom messages
✅ **Clean Architecture** - Follows SOLID principles
✅ **Authentication** - All routes protected with Sanctum

---

## Request Flow

```
Client Request
    ↓
Route (api/v1.php)
    ↓
Controller (ScenarioController)
    ↓
FormRequest Validation (StoreScenarioRequest/UpdateScenarioRequest)
    ↓
Service (ScenarioService) - Business Logic
    ↓
Model (Scenario) - Database Interaction & Relationships
    ↓
Resource (ScenarioResource) - Data Transformation
    ↓
Helper Function (api_success/api_error)
    ↓
JSON Response to Client
```

---

## Clean Architecture Benefits

🎯 **Single Responsibility** - Each class has one clear purpose
🔄 **Reusability** - Service layer can be used across multiple controllers
🧪 **Testability** - Easy to unit test each component
📦 **Maintainability** - Changes are isolated to specific layers
🔐 **Security** - Validation layer protects against invalid data
🚀 **Scalability** - Easy to extend with new features

---

## Validation Rules Summary

### Store Scenario
| Field | Type | Required | Rules |
|-------|------|----------|-------|
| name | string | Yes | max:255, unique |
| active | boolean | No | - |
| role_ids | array | No | - |
| role_ids.* | integer | No | exists:roles,id |

### Update Scenario
| Field | Type | Required | Rules |
|-------|------|----------|-------|
| name | string | No | max:255, unique (excluding current) |
| active | boolean | No | - |
| role_ids | array | No | - |
| role_ids.* | integer | No | exists:roles,id |

---

## Related Endpoints

All API endpoints are versioned under `/api/v1/`:

### Authentication
- `POST /api/v1/auth/login` - Login
- `POST /api/v1/auth/logout` - Logout
- `GET /api/v1/auth/me` - Get current user

### Games
- `GET /api/v1/games` - List games
- `POST /api/v1/games` - Create game
- `GET /api/v1/games/{id}` - Get game
- `PUT /api/v1/games/{id}` - Update game
- `DELETE /api/v1/games/{id}` - Delete game

### Scenarios
- `GET /api/v1/scenarios` - List scenarios
- `POST /api/v1/scenarios` - Create scenario
- `GET /api/v1/scenarios/{id}` - Get scenario
- `PUT /api/v1/scenarios/{id}` - Update scenario
- `DELETE /api/v1/scenarios/{id}` - Delete scenario

---

## Notes

- All timestamps are returned in ISO 8601 format
- Pagination defaults to 15 items per page
- Role IDs are validated against the roles table
- Updating `role_ids` will completely replace existing roles (sync behavior)
- Soft deletes are not implemented (hard delete)
- Created/Updated timestamps are automatically managed by Laravel
