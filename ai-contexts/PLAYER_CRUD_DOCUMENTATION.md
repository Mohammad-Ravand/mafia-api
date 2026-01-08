# Player CRUD Implementation

## Overview
Complete CRUD implementation for Player resource with separate layers following Laravel best practices.

---

## Files Created/Modified

### 1. **Model** - `app/Models/Player.php`
- Added mass assignable fields: `game_id`, `user_id`, `role_id`, `nickname`, `is_alive`, `position`
- Added relationships: `game()`, `user()`, `role()`
- Added casts for `is_alive` (boolean) and `position` (integer)

### 2. **Service Layer** - `app/Http/Services/PlayerService.php`
**Methods:**
- `getAllPlayers($perPage)` - Get paginated players with relationships
- `getPlayerById($id)` - Get single player with relationships
- `getPlayersByGameId($gameId)` - Get players by game (bonus method)
- `createPlayer($data)` - Create single player
- `createMultiplePlayers($gameId, $userIds, $roleId)` - **Create multiple players at once**
- `updatePlayer($player, $data)` - Update player
- `deletePlayer($player)` - Delete player

### 3. **Request Validation** 

#### `app/Http/Requests/V1/StorePlayerRequest.php`
**Rules:**
- `game_id` - required, must exist in games table
- `user_ids` - required, array, minimum 1 user
- `user_ids.*` - each user_id must exist in users table and be unique (no duplicates)
- `role_id` - optional, must exist in roles table

**Note:** This endpoint accepts an **array** of user IDs and creates multiple players at once.

#### `app/Http/Requests/V1/UpdatePlayerRequest.php`
**Rules:**
- `game_id` - optional, must exist in games table
- `user_id` - optional, must exist in users table
- `role_id` - optional, nullable, must exist in roles table
- `is_alive` - optional, boolean
- `position` - optional, integer, min 1

**Unique Constraint Check:**
- Validates that the combination of game_id and user_id is unique
- Excludes the current player being updated
- Works when updating either game_id or user_id or both

### 4. **Resources**

#### `app/Http/Resources/V1/PlayerResource.php`
Returns player data with:
- Basic fields: id, game_id, user_id, role_id, nickname, is_alive, position
- Nested resources: game, user (selective fields), role
- Timestamps: created_at, updated_at

#### `app/Http/Resources/V1/PlayerCollection.php`
Returns paginated collection with:
- `players` array
- `pagination` metadata (current_page, last_page, per_page, total)

### 5. **Controller** - `app/Http/Controllers/V1/PlayerController.php`
**Endpoints:**
- `index()` - GET /api/v1/players - List all players (paginated)
- `show($id)` - GET /api/v1/players/{id} - Get single player
- `store($request)` - POST /api/v1/players - **Create multiple players** (accepts array of user_ids)
- `update($request, $id)` - PUT /api/v1/players/{id} - Update player
- `destroy($id)` - DELETE /api/v1/players/{id} - Delete player

### 6. **Routes** - `routes/api/v1.php`
All routes protected by `auth:sanctum` middleware

---

## API Endpoints

### List Players
```http
GET /api/v1/players?per_page=15
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "players": [...],
    "pagination": {
      "current_page": 1,
      "last_page": 3,
      "per_page": 15,
      "total": 45
    }
  }
}
```

### Get Single Player
```http
GET /api/v1/players/{id}
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "player": {
      "id": 1,
      "game_id": 1,
      "user_id": 5,
      "role_id": 2,
      "nickname": "John Doe",
      "is_alive": true,
      "position": 1,
      "game": {...},
      "user": {
        "id": 5,
        "name": "John",
        "mobile": "09123456789"
      },
      "role": {...},
      "created_at": "2026-01-08 10:00:00",
      "updated_at": "2026-01-08 10:00:00"
    }
  }
}
```

### Create Player
```http
POST /api/v1/players
Authorization: Bearer {token}
Content-Type: application/json

{
  "game_id": 1,
  "user_ids": [5, 7, 12, 15],
  "role_id": 2
}
```

**Response:**
```json
{
  "success": true,
  "message": "Players created successfully",
  "data": {
    "players": [
      {
        "id": 1,
        "game_id": 1,
        "user_id": 5,
        "role_id": 2,
        "is_alive": true,
        "position": 1,
        ...
      },
      {
        "id": 2,
        "game_id": 1,
        "user_id": 7,
        "role_id": 2,
        "is_alive": true,
        "position": 2,
        ...
      }
    ],
    "count": 4
  }
}
```

### Update Player
```http
PUT /api/v1/players/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "role_id": 3,
  "is_alive": false,
  "position": 5
}
```

**Or update game/user assignment:**
```http
PUT /api/v1/players/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "game_id": 2,
  "user_id": 10
}
```

**Response:**
```json
{
  "success": true,
  "message": "Player updated successfully",
  "data": {
    "player": {...}
  }
}
```

**Error Response (if user already in game):**
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "user_id": [
      "This user is already registered in this game."
    ]
  }
}
```

### Delete Player
```http
DELETE /api/v1/players/{id}
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "message": "Player deleted successfully",
  "data": []
}
```

---

## Features

✅ **Separation of Concerns** - Controller → Service → Model  
✅ **Validation** - Request classes with custom rules and messages  
✅ **Resource Transformation** - Clean API responses  
✅ **Pagination** - Built-in pagination support  
✅ **Eager Loading** - Optimized queries with relationships  
✅ **Error Handling** - Consistent error responses  
✅ **Authentication** - Protected by Sanctum middleware  
✅ **Bulk Creation** - Create multiple players at once with array of user_ids  
✅ **Auto Positioning** - Automatically assigns position numbers sequentially  
✅ **Duplicate Prevention** - Validates that user_ids are unique in the request  

---

## Database Schema (Expected)

The Player model expects this table structure:

```sql
players:
  - id (primary key)
  - game_id (foreign key → games.id)
  - user_id (foreign key → users.id)
  - role_id (foreign key → roles.id, nullable)
  - is_alive (boolean, default: true)
  - position (integer, auto-assigned)
  - created_at
  - updated_at
```

---

## Usage Examples

### Example 1: Register Multiple Players to a Game
```json
POST /api/v1/players
{
  "game_id": 5,
  "user_ids": [10, 20, 30, 40, 50],
  "role_id": 3
}
```
This will create 5 players with positions 1-5 automatically.

### Example 2: Register Players Without Role
```json
POST /api/v1/players
{
  "game_id": 5,
  "user_ids": [10, 20, 30]
}
```
Role assignment can be done later via update endpoint.

---

## Next Steps

If you need to create the migration for the players table, let me know!
