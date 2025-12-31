# Game Management API - Updated Structure

## 📁 Project Structure (Following Clean Architecture)

The Game API has been restructured to follow the project's clean architecture guidelines.

---

## File Organization

### 1. **Requests** - `app/Http/Requests/Api/V1/`

#### `StoreGameRequest.php`
- **Purpose**: Validates game creation data
- **Namespace**: `App\Http\Requests\Api\V1`
- **Validation Rules**:
  - `name`: required, string, max 255 chars
  - `code`: nullable, unique, max 50 chars
  - `turn_time`: required, integer, between 30-300 seconds
  - `player_count`: required, integer, between 4-20
  - `citizen_count`: required, integer, min 2
  - `mafia_count`: required, integer, min 1
- **Features**: Custom validation messages

#### `UpdateGameRequest.php`
- **Purpose**: Validates game update data
- **Namespace**: `App\Http\Requests\Api\V1`
- **Validation Rules**: Same as Store but with `sometimes` (optional fields)
- **Features**: Custom validation messages

---

### 2. **Resources** - `app/Http/Resources/V1/`

#### `GameResource.php`
- **Purpose**: Transforms Game model data for API responses
- **Namespace**: `App\Http\Resources\V1`
- **Response Format**:
```json
{
  "id": 1,
  "name": "Game Name",
  "code": "ABC123",
  "status": {
    "value": 1,
    "label": "Waiting"
  },
  "turn_time": 60,
  "player_count": 10,
  "citizen_count": 7,
  "mafia_count": 3,
  "creator_id": 1
}
```

---

### 3. **Services** - `app/Http/Services/`

#### `GameService.php`
- **Purpose**: Handles all game-related business logic
- **Namespace**: `App\Http\Services`
- **Methods**:
  - `getAllGames(int $perPage = 15)` - Get paginated games
  - `getGameById(int $id)` - Get single game
  - `createGame(array $data)` - Create new game
  - `updateGame(Game $game, array $data)` - Update game
  - `deleteGame(Game $game)` - Delete game

---

### 4. **Controllers** - `app/Http/Controllers/Api/V1/`

#### `GameController.php`
- **Purpose**: Handles HTTP requests/responses
- **Namespace**: `App\Http\Controllers\Api\V1`
- **Features**:
  - Constructor injection of GameService
  - Uses helper functions (`api_success`, `api_error`)
  - Clean, minimal business logic
  - Proper HTTP status codes

**Methods**:
- `index()` - List all games with pagination
- `show($id)` - Get single game details
- `store(StoreGameRequest)` - Create new game
- `update(UpdateGameRequest, $id)` - Update game
- `destroy($id)` - Delete game

---

### 5. **Routes** - `routes/api/v1.php`

All routes are prefixed with `/api/v1/`

#### Authentication Routes
```
POST   /api/v1/auth/login          - Login (public)
POST   /api/v1/auth/logout         - Logout (protected)
GET    /api/v1/auth/me             - Get current user (protected)
```

#### Game Routes (All Protected)
```
GET    /api/v1/games               - List all games (paginated)
POST   /api/v1/games               - Create new game
GET    /api/v1/games/{id}          - Get game details
PUT    /api/v1/games/{id}          - Update game
PATCH  /api/v1/games/{id}          - Partial update game
DELETE /api/v1/games/{id}          - Delete game
```

---

## API Response Format

### Success Response
```json
{
  "status": true,
  "data": {
    "games": [...],
    "pagination": {
      "current_page": 1,
      "last_page": 5,
      "per_page": 15,
      "total": 75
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
    "code": "GAME_NOT_FOUND",
    "message": "Game not found"
  }
}
```

---

## Clean Architecture Principles Applied

✅ **Single Responsibility** - Each class has one clear responsibility
✅ **Separation of Concerns** - Requests, Services, Resources, Controllers separated
✅ **Dependency Injection** - GameService injected into controller
✅ **API Versioning** - All files organized under V1
✅ **Consistent Responses** - Using helper functions throughout
✅ **Validation Layer** - Separate FormRequest classes
✅ **Transformation Layer** - Separate Resource classes
✅ **Business Logic Layer** - Separate Service classes

---

## Request Flow

```
Client Request
    ↓
Route (api/v1.php)
    ↓
Controller (GameController)
    ↓
FormRequest Validation (StoreGameRequest/UpdateGameRequest)
    ↓
Service (GameService) - Business Logic
    ↓
Model (Game) - Database Interaction
    ↓
Resource (GameResource) - Data Transformation
    ↓
Helper Function (api_success/api_error)
    ↓
JSON Response to Client
```

---

## Usage Examples

### Create Game
```bash
POST /api/v1/games
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Night Game",
  "code": "NIGHT01",
  "turn_time": 120,
  "player_count": 12,
  "citizen_count": 8,
  "mafia_count": 4
}
```

### Get Games List
```bash
GET /api/v1/games?per_page=20
Authorization: Bearer {token}
```

### Get Single Game
```bash
GET /api/v1/games/1
Authorization: Bearer {token}
```

### Update Game
```bash
PUT /api/v1/games/1
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Updated Game Name",
  "status": 2
}
```

### Delete Game
```bash
DELETE /api/v1/games/1
Authorization: Bearer {token}
```

---

## Key Features

🔐 **Authentication** - All game routes protected with Sanctum
📄 **Pagination** - List endpoint supports customizable pagination
✅ **Validation** - Comprehensive input validation with custom messages
🎯 **Clean Code** - Follows SOLID principles
📦 **Modular** - Easy to extend and maintain
🔄 **Versioned** - Ready for future API versions (v2, v3, etc.)
