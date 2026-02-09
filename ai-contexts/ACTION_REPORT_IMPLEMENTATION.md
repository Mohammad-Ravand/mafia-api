# Action Report Endpoint Implementation

## Overview
Complete implementation of the `getActionReport` endpoint with clean architecture following Laravel best practices.

## Components Created

### 1. **ActionReportService** (`app/Http/Services/ActionReportService.php`)
Business logic layer for retrieving and analyzing action reports.

**Methods:**
- `getActionReport(Game $game, int $perPage = 15)`: Get paginated action report for a game
- `getActionReportByTurn(Game $game, int $gameTurnId)`: Get actions for specific game turn
- `getActionReportByType(Game $game, string $type, int $perPage = 15)`: Get actions filtered by type (kill/save)
- `getActionStatistics(Game $game)`: Get statistics about actions

**Features:**
- Eager loads relationships (game, gameTurn, player, targetPlayer)
- Supports pagination
- Groups data by turn and type
- Calculates action statistics

### 2. **GetActionReportRequest** (`app/Http/Requests/V1/GetActionReportRequest.php`)
Form request for validation and data preparation.

**Validated Parameters:**
- `per_page` (optional): Items per page, min: 1, max: 100, default: 15
- `game_turn_id` (optional): Filter by specific game turn (must exist)
- `type` (optional): Filter by action type (kill or save)
- `include_statistics` (optional): Boolean flag to include statistics

**Validation:**
- Custom error messages for each rule
- Type coercion for boolean values
- Database existence validation

### 3. **ActionCollection** (`app/Http/Resources/V1/ActionCollection.php`)
Resource collection for formatting action responses.

**Features:**
- Extends ResourceCollection with ActionResource
- Includes pagination metadata
- Returns: current_page, per_page, total, last_page, from, to

### 4. **GameController - getActionReport Method** 
Updated `app/Http/Controllers/V1/GameController.php`

**Method Implementation:**
```php
public function getActionReport(GetActionReportRequest $request, Game $game)
```

**Logic:**
1. Validates incoming request using `GetActionReportRequest`
2. Routes to different service methods based on filters:
   - If `game_turn_id` provided: fetch actions for that turn only
   - If `type` provided: fetch actions of that type with pagination
   - Otherwise: fetch all actions for the game with pagination
3. Includes statistics if requested
4. Returns formatted response with ActionCollection or ActionResource

### 5. **Route** (`routes/api/v1.php`)
```php
Route::get('/{game}/actions-report', [GameController::class, 'getActionReport']);
```

## API Usage

### Get All Actions (Paginated)
```bash
GET /api/v1/games/{game}/actions-report?per_page=15
```

**Response:**
```json
{
  "status": "success",
  "data": {
    "actions": [
      {
        "id": 1,
        "game_id": 1,
        "game_turn_id": 1,
        "player_id": 2,
        "target_id": 3,
        "type": {
          "value": "kill",
          "label": "Kill",
          "english_label": "Kill"
        },
        "game": {...},
        "game_turn": {...},
        "player": {...},
        "target_player": {...},
        "created_at": "1402/11/19 14:30"
      }
    ],
    "meta": {
      "current_page": 1,
      "per_page": 15,
      "total": 5,
      "last_page": 1,
      "from": 1,
      "to": 5
    }
  },
  "message": "Actions report retrieved successfully"
}
```

### Filter by Game Turn
```bash
GET /api/v1/games/{game}/actions-report?game_turn_id=1
```

### Filter by Action Type
```bash
GET /api/v1/games/{game}/actions-report?type=kill&per_page=10
```

### Include Statistics
```bash
GET /api/v1/games/{game}/actions-report?include_statistics=true
```

**Statistics Response:**
```json
{
  "statistics": {
    "total_actions": 10,
    "actions_by_type": {
      "kill": 6,
      "save": 4
    },
    "actions_by_turn": {
      "1": 3,
      "2": 4,
      "3": 3
    },
    "actions_by_player": {
      "2": 5,
      "5": 5
    }
  }
}
```

## Architecture Benefits

✅ **Separation of Concerns**: Business logic in service layer, validation in requests, formatting in resources
✅ **Reusability**: Service methods can be used in multiple controllers or commands
✅ **Testability**: Each component can be tested independently
✅ **Maintainability**: Clean, readable code following Laravel conventions
✅ **Flexibility**: Multiple filtering options with optional statistics
✅ **Performance**: Eager loading to prevent N+1 queries
✅ **Consistency**: Uses existing helpers (api_success, api_error) and resource patterns

## Related Models
- `App\Models\Game` - Game entity
- `App\Models\NightAction` - Action model (table: night_actions)
- `App\Models\GameTurn` - Game turn entity
- `App\Models\Player` - Player entity

## Error Handling
All errors are caught and returned using the `api_error()` helper with HTTP 400 status code and error code `ACTION_REPORT_ERROR`.
