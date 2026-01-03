# Verify OTP Endpoint Documentation

## Overview

This endpoint verifies the OTP code sent to a user's mobile number and activates their account if the OTP is valid.

---

## Endpoint

**POST** `/api/v1/auth/verify-otp`

---

## Description

- Verifies the OTP code for a user who registered but has not been activated yet
- Only works for users with `active = false`
- Upon successful verification:
  - Sets `active = true`
  - Deletes the used OTP
  - Returns authentication token

---

## Request

### Headers
```
Content-Type: application/json
Accept: application/json
```

### Body Parameters

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| mobile | string | Yes | User's mobile number (must exist in database) |
| code | string | Yes | 6-digit OTP code |

### Example Request

```bash
POST /api/v1/auth/verify-otp
Content-Type: application/json

{
  "mobile": "09123456789",
  "code": "123456"
}
```

---

## Response

### Success Response (200 OK)

```json
{
  "status": true,
  "data": {
    "message": "Phone verified successfully",
    "token": "1|abcdefghijklmnopqrstuvwxyz",
    "token_type": "Bearer",
    "user": {
      "id": 1,
      "full_name": "John Doe",
      "mobile": "09123456789",
      "active": true
    }
  },
  "error": null
}
```

### Error Response - Invalid OTP (400 Bad Request)

```json
{
  "status": false,
  "data": null,
  "error": {
    "code": "INVALID_OTP",
    "message": "Invalid or expired OTP code"
  }
}
```

### Error Response - Validation Failed (422 Unprocessable Entity)

```json
{
  "message": "The mobile field is required. (and 1 more error)",
  "errors": {
    "mobile": [
      "Mobile number is required"
    ],
    "code": [
      "OTP code is required"
    ]
  }
}
```

### Error Response - Mobile Not Found (422 Unprocessable Entity)

```json
{
  "message": "The selected mobile is invalid.",
  "errors": {
    "mobile": [
      "Mobile number not found"
    ]
  }
}
```

---

## Validation Rules

### mobile
- **Required**: Yes
- **Type**: String
- **Rule**: Must exist in `users` table

### code
- **Required**: Yes
- **Type**: String
- **Size**: Exactly 6 characters

---

## Business Logic

### Flow:

```
1. Validate Request (mobile, code)
   ↓
2. Find User by Mobile
   ↓
3. Check if User is NOT Active
   ↓
4. Verify OTP Code
   ↓
5. Check if OTP is Not Expired
   ↓
6. Activate User (active = true)
   ↓
7. Delete Used OTP
   ↓
8. Generate Authentication Token
   ↓
9. Return Success Response
```

### Conditions for Success:

✅ User exists with provided mobile number  
✅ User is NOT active (`active = false`)  
✅ OTP code matches  
✅ OTP is marked as `sent = true`  
✅ OTP is not expired  

### Reasons for Failure:

❌ Mobile number not found  
❌ User is already active  
❌ OTP code doesn't match  
❌ OTP has expired  
❌ OTP hasn't been sent yet (`sent = false`)  

---

## Complete Registration + Verification Flow

### Step 1: Register User
```bash
POST /api/v1/auth/register

{
  "first_name": "John",
  "last_name": "Doe",
  "mobile": "09123456789",
  "password": "SecurePass123!",
  "password_confirmation": "SecurePass123!"
}

Response:
{
  "status": true,
  "data": {
    "message": "user registered successfully"
  },
  "error": null
}
```

### Step 2: OTP Sent (Automatic)
- OTP created with `sent = false`
- Job dispatched to queue
- OTP sent via SMS
- OTP marked as `sent = true`

### Step 3: Verify OTP
```bash
POST /api/v1/auth/verify-otp

{
  "mobile": "09123456789",
  "code": "123456"
}

Response:
{
  "status": true,
  "data": {
    "message": "Phone verified successfully",
    "token": "1|abc...",
    "token_type": "Bearer",
    "user": {
      "id": 1,
      "full_name": "John Doe",
      "mobile": "09123456789",
      "active": true
    }
  },
  "error": null
}
```

### Step 4: Use Token for Protected Routes
```bash
GET /api/v1/games
Authorization: Bearer 1|abc...
```

---

## Components

### 1. Request Validation
**File**: `app/Http/Requests/Api/V1/VerifyOtpRequest.php`

- Validates mobile and code
- Custom error messages
- Checks mobile exists in database

### 2. Service Layer
**File**: `app/Http/Services/AuthService.php`

**Method**: `verifyOtpAndActivateUser(string $mobile, string $code): ?User`

**Logic**:
1. Find user by mobile
2. Return null if user not found
3. Return null if user already active
4. Verify OTP using OtpService
5. Activate user
6. Delete used OTP
7. Return user

### 3. Controller
**File**: `app/Http/Controllers/Api/V1/AuthController.php`

**Method**: `verifyOtp(VerifyOtpRequest $request)`

**Logic**:
1. Call AuthService method
2. Return error if verification fails
3. Generate token on success
4. Return success response with token and user data

### 4. Route
**File**: `routes/auth.php`

```php
Route::post('/auth/verify-otp', [AuthController::class, 'verifyOtp']);
```

---

## Usage Examples

### cURL

```bash
curl -X POST http://your-api.com/api/v1/auth/verify-otp \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "mobile": "09123456789",
    "code": "123456"
  }'
```

### JavaScript (Fetch)

```javascript
fetch('http://your-api.com/api/v1/auth/verify-otp', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json'
  },
  body: JSON.stringify({
    mobile: '09123456789',
    code: '123456'
  })
})
.then(response => response.json())
.then(data => {
  if (data.status) {
    // Store token
    localStorage.setItem('token', data.data.token);
    console.log('Verified!', data.data.user);
  } else {
    console.error('Verification failed:', data.error.message);
  }
});
```

### PHP (Guzzle)

```php
$client = new \GuzzleHttp\Client();

$response = $client->post('http://your-api.com/api/v1/auth/verify-otp', [
    'json' => [
        'mobile' => '09123456789',
        'code' => '123456'
    ]
]);

$data = json_decode($response->getBody(), true);

if ($data['status']) {
    $token = $data['data']['token'];
    $user = $data['data']['user'];
}
```

---

## Security Features

✅ **OTP Expiration** - OTPs expire after set time  
✅ **One-Time Use** - OTP deleted after successful verification  
✅ **User Validation** - Only works for inactive users  
✅ **Token Generation** - User automatically logged in after verification  
✅ **Sent Verification** - Only accepts OTPs that were actually sent  

---

## Error Handling

### Invalid OTP
- **Code**: `INVALID_OTP`
- **Status**: 400
- **Reason**: Wrong code, expired, or user already active

### Mobile Not Found
- **Code**: Validation Error
- **Status**: 422
- **Reason**: Mobile number doesn't exist

### Missing Fields
- **Code**: Validation Error
- **Status**: 422
- **Reason**: Required fields not provided

---

## Testing

### Test Scenario 1: Valid OTP
```php
// 1. Register user (gets OTP)
// 2. Check logs for OTP code
// 3. Verify with correct code
// 4. Should return token and active user
```

### Test Scenario 2: Invalid OTP
```php
// 1. Register user
// 2. Use wrong OTP code
// 3. Should return INVALID_OTP error
```

### Test Scenario 3: Expired OTP
```php
// 1. Register user
// 2. Wait for OTP to expire (10+ minutes)
// 3. Try to verify
// 4. Should return INVALID_OTP error
```

### Test Scenario 4: Already Active User
```php
// 1. Register and verify user
// 2. Try to verify again with old OTP
// 3. Should return INVALID_OTP error
```

---

## Status Codes

| Code | Description |
|------|-------------|
| 200 | OK - OTP verified successfully |
| 400 | Bad Request - Invalid or expired OTP |
| 422 | Unprocessable Entity - Validation failed |
| 500 | Internal Server Error - Server issue |

---

## Notes

- This is a **public endpoint** (no authentication required)
- User must be registered first
- OTP must be sent before verification
- User will be **automatically logged in** with returned token
- Each OTP can only be used **once**
- OTP is **deleted** after successful verification
- Only works for users with `active = false`

---

## Related Endpoints

- `POST /api/v1/auth/register` - Register new user (sends OTP)
- `POST /api/v1/auth/login` - Login active user
- `POST /api/v1/auth/logout` - Logout user
- `GET /api/v1/auth/me` - Get current user info

---

## Complete Flow Diagram

```
┌─────────────────────┐
│  POST /register     │
│  - Creates user     │
│  - active = false   │
│  - Sends OTP        │
└──────────┬──────────┘
           │
           ▼
┌─────────────────────┐
│  SendOtpJob         │
│  - Sends SMS/Email  │
│  - sent = true      │
└──────────┬──────────┘
           │
           ▼
┌─────────────────────┐
│ POST /verify-otp    │
│ - Validates code    │
│ - active = true     │
│ - Deletes OTP       │
│ - Returns token     │
└──────────┬──────────┘
           │
           ▼
┌─────────────────────┐
│  User is Active!    │
│  Can access API     │
└─────────────────────┘
```

---

## Files Modified/Created

✅ **Request**: `app/Http/Requests/Api/V1/VerifyOtpRequest.php` (NEW)  
✅ **Service**: `app/Http/Services/AuthService.php` (UPDATED)  
✅ **Controller**: `app/Http/Controllers/Api/V1/AuthController.php` (UPDATED)  
✅ **Route**: `routes/auth.php` (UPDATED)  
