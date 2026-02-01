# Auto Role Assignment Feature Documentation

## Overview
Automatic role assignment system for Mafia game that distributes roles to players based on game configuration.

---

## How It Works

### Role Assignment Strategy:
1. **Get game configuration** - Reads `mafia_count` and `citizen_count` from game
2. **Fetch available roles** - Gets active roles from the game's scenario
3. **Prioritize action roles** - Assigns roles with `has_action=true` first (Mafia, Sniper, Doctor, etc.)
4. **Assign citizen roles** - Assigns Citizen role to remaining players
5. **Randomize assignment** - Shuffles players before assignment for fairness

### Role Priority:
- **Step 1**: Mafia roles (has_action=true, type=MAFIA)
- **Step 2**: Citizen roles (type=CITIZEN)

---

## API Endpoint

### Auto Assign Roles
```http
POST /api/v1/games/{game_id}/auto-role-assign
Authorization: Bearer {token}
```

**Path Parameters:**
- `game_id` - The ID of the game

**Success Response (200):**
```json
{
  "success": true,
  "message": "Roles assigned successfully",
  "data": {
    "total_assigned": 8,
    "mafia_assigned": 3,
    "citizen_assigned": 5,
    "assignments": [
      {
        "player_id": 1,
        "user_id": 10,
        "role_id": 2,
        "role_name": "Mafia",
        "has_action": true
      },
      {
        "player_id": 2,
        "user_id": 15,
        "role_id": 3,
        "role_name": "Sniper",
        "has_action": true
      },
      {
        "player_id": 3,
        "user_id": 20,
        "role_id": 4,
        "role_name": "Doctor",
        "has_action": true
      },
      {
        "player_id": 4,
        "user_id": 25,
        "role_id": 1,
        "role_name": "Citizen",
        "has_action": false
      }
    ]
  }
}
```

**Error Responses:**

### Game Not Found (400)
```json
{
  "success": false,
  "message": "Game not found",
  "code": "AUTO_ASSIGN_FAILED"
}
```

### No Scenario Assigned (400)
```json
{
  "success": false,
  "message": "Game does not have a scenario assigned",
  "code": "AUTO_ASSIGN_FAILED"
}
```

### No Players Without Roles (400)
```json
{
  "success": false,
  "message": "No players without roles found in this game",
  "code": "AUTO_ASSIGN_FAILED"
}
```

### Player Count Mismatch (400)
```json
{
  "success": false,
  "message": "Player count mismatch. Expected 8 players, found 6",
  "code": "AUTO_ASSIGN_FAILED"
}
```

---

## Database Changes

### Migration: Add `has_action` to Roles Table
```php
// File: database/migrations/2026_01_08_000001_add_has_action_to_roles_table.php

Schema::table('roles', function (Blueprint $table) {
    $table->boolean('has_action')->default(false)->after('active');
});
```

**Run migration:**
```bash
php artisan migrate
```

---

## Model Updates

### 1. Role Model
Added `has_action` field:
```php
protected $fillable = [
    'name',
    'type',
    'active',
    'has_action',  // NEW
];

protected $casts = [
    'active' => 'boolean',
    'has_action' => 'boolean',  // NEW
    'type' => RoleType::class,
];
```

### 2. Game Model
Added relationships:
```php
public function scenario()
{
    return $this->belongsTo(Scenario::class);
}

public function players()
{
    return $this->hasMany(Player::class);
}
```

---

## Service Layer

### PlayerService::autoAssignRoles()
**Parameters:**
- `$gameId` (int) - The game ID

**Returns:**
- Array with assignment details

**Logic Flow:**
1. Load game with scenario and roles
2. Get players without roles
3. Validate player count matches game configuration
4. Shuffle players for randomization
5. Assign Mafia roles (with actions)
6. Assign Citizen roles (without actions)
7. Return detailed assignment report

---

## Setup Example

### 1. Create Roles with Actions

```sql
-- Roles with actions
INSERT INTO roles (name, type, active, has_action) VALUES
('Mafia', 2, true, true),
('Sniper', 2, true, true),
('Doctor', 1, true, true);

-- Roles without actions  
INSERT INTO roles (name, type, active, has_action) VALUES
('Citizen', 1, true, false);
```

### 2. Create a Game

```http
POST /api/v1/games
{
  "scenario_id": 1,
  "name": "Night Mafia",
  "turn_time": 90,
  "player_count": 10,
  "citizen_count": 7,
  "mafia_count": 3
}
```

### 3. Add Players to Game

```http
POST /api/v1/players
{
  "game_id": 1,
  "user_ids": [5, 7, 10, 12, 15, 18, 20, 22, 25, 28]
}
```

### 4. Auto Assign Roles

```http
POST /api/v1/games/1/auto-role-assign
```

---

## Validation Rules

✅ **Game must exist**
✅ **Game must have a scenario**  
✅ **Scenario must have active roles**  
✅ **Players without roles must exist**  
✅ **Player count must match mafia_count + citizen_count**  
✅ **Citizen role must exist in scenario**  

---

## Features

✅ **Random Assignment** - Players are shuffled before role assignment  
✅ **Priority-based** - Action roles assigned first  
✅ **Configurable** - Uses game's mafia_count and citizen_count  
✅ **Scenario-based** - Only assigns roles from the game's scenario  
✅ **Detailed Response** - Returns full assignment details  
✅ **Error Handling** - Clear error messages for all failure cases  
✅ **Transaction Safety** - Each player update is atomic  

---

## Usage Flow

1. **Create Game** with mafia_count and citizen_count
2. **Add Players** to the game (without roles)
3. **Call Auto-Assign** endpoint
4. **Roles Distributed** - Mafia roles first, then Citizens
5. **Game Ready** - Players now have assigned roles

---

## Notes

- Only players with `role_id = NULL` will be assigned roles
- If you need to reassign roles, set all player `role_id` to NULL first
- The `has_action` field determines assignment priority
- Mafia roles with `has_action=true` are assigned before citizens
- Assignment is randomized for fairness

---

## Next Steps

To use this feature, you need to:
1. Run the migration to add `has_action` column
2. Update existing roles with appropriate `has_action` values
3. Ensure your scenarios have the required roles
4. Test with a sample game
