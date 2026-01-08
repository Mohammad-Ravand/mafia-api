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
- `createPlayer($data)` - Create new player
- `updatePlayer($player, $data)` - Update player
- `deletePlayer($player)` - Delete player

### 3. **Request Validation** 

#### `app/Http/Requests/V1/StorePlayerRequest.php`
**Rules:**
- `game_id` - required, must exist in games table
- `user_id` - required, must exist in users table
- `role_id` - required, must exist in roles table
- `nickname` - required, string, max 255 characters
- `position` - optional, integer, min 1

#### `app/Http/Requests/V1/UpdatePlayerRequest.php`
**Rules:**
- `role_id` - optional, must exist in roles table
- `nickname` - optional, string, max 255 characters
- `is_alive` - optional, boolean
- `position` - optional, integer, min 1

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
- `store($request)` - POST /api/v1/players - Create player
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
  "user_id": 5,
  "role_id": 2,
  "nickname": "John Doe",
  "position": 1
}
```

**Response:**
```json
{
  "success": true,
  "message": "Player created successfully",
  "data": {
    "player": {...}
  }
}
```

### Update Player
```http
PUT /api/v1/players/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "nickname": "New Nickname",
  "is_alive": false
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

---

## Database Schema (Expected)

The Player model expects this table structure:

```sql
players:
  - id (primary key)
  - game_id (foreign key → games.id)
  - user_id (foreign key → users.id)
  - role_id (foreign key → roles.id)
  - nickname (string)
  - is_alive (boolean, default: true)
  - position (integer, nullable)
  - created_at
  - updated_at
```

---

## Next Steps

If you need to create the migration for the players table, let me know!
