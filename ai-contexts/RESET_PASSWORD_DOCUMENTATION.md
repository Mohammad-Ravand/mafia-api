# Reset Password Endpoint Documentation

## Overview

This endpoint initiates the password reset process by sending an OTP to an active user's mobile number. The OTP can then be verified using the `/auth/verify-otp` endpoint.

---

## Endpoint

**POST** `/api/v1/auth/reset-password`

---

## Description

- Checks if mobile number exists in the database
- Verifies the user has `active = true` status
- Sends OTP to the user's mobile number for verification
- User must verify OTP in the next request using `/auth/verify-otp`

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
| mobile | string | Yes | User's mobile number (must exist and be active) |

### Example Request

```bash
POST /api/v1/auth/reset-password
Content-Type: application/json

{
  "mobile": "09123456789"
}
```

---

## Response

### Success Response (200 OK)

```json
{
  "status": true,
  "data": {
    "message": "OTP sent successfully to your mobile"
  },
  "error": null
}
```

### Error Response - User Not Active (400 Bad Request)

```json
{
  "status": false,
  "data": null,
  "error": {
    "code": "USER_NOT_ACTIVE",
    "message": "User not found or not active"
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

### Error Response - Missing Field (422 Unprocessable Entity)

```json
{
  "message": "The mobile field is required.",
  "errors": {
    "mobile": [
      "Mobile number is required"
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
- **Additional Check**: User must have `active = true`

---

## Business Logic

### Flow:

```
1. Validate Request (mobile exists)
   ↓
2. Find User by Mobile
   ↓
3. Check if User is Active (active = true)
   ↓
4. Create OTP (sent = false)
   ↓
5. Dispatch SendOtpJob to Queue
   ↓
6. Job Sends OTP via SMS
   ↓
7. OTP Marked as sent = true
   ↓
8. Return Success Response
```

### Conditions for Success:

✅ Mobile number exists in database  
✅ User has `active = true`  
✅ OTP created successfully  
✅ OTP queued for sending  

### Reasons for Failure:

❌ Mobile number not found  
❌ User has `active = false` (not verified yet)  
❌ User doesn't exist  

---

## Complete Password Reset Flow

### Step 1: Request Password Reset
```bash
POST /api/v1/auth/reset-password

{
  "mobile": "09123456789"
}

Response:
{
  "status": true,
  "data": {
    "message": "OTP sent successfully to your mobile"
  },
  "error": null
}
```

### Step 2: OTP Sent (Automatic)
- OTP created with `sent = false`
- Job dispatched to queue
- OTP sent via SMS
- OTP marked as `sent = true`

### Step 3: Verify OTP (Same endpoint as account verification)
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
    "user": {...}
  },
  "error": null
}
```

### Step 4: User Can Now Change Password
After OTP verification, the user receives a token and can proceed to change their password using protected endpoints.

---

## Components

### 1. Request Validation
**File**: `app/Http/Requests/Api/V1/ResetPasswordRequest.php`

- Validates mobile field
- Checks mobile exists in database
- Custom error messages

### 2. Service Layer
**File**: `app/Http/Services/AuthService.php`

**Method**: `sendResetPasswordOtp(string $mobile): ?User`

**Logic**:
1. Find user by mobile
2. Return null if user not found
3. Return null if user not active (`active = false`)
4. Create OTP using OtpService
5. Dispatch SendOtpJob to queue
6. Return user

### 3. Controller
**File**: `app/Http/Controllers/Api/V1/AuthController.php`

**Method**: `resetPassword(ResetPasswordRequest $request)`

**Logic**:
1. Call AuthService method
2. Return error if user not found or not active
3. Return success message

### 4. Route
**File**: `routes/auth.php`

```php
Route::post('/auth/reset-password', [AuthController::class, 'resetPassword']);
```

---

## Usage Examples

### cURL

```bash
curl -X POST http://your-api.com/api/v1/auth/reset-password \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "mobile": "09123456789"
  }'
```

### JavaScript (Fetch)

```javascript
fetch('http://your-api.com/api/v1/auth/reset-password', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json'
  },
  body: JSON.stringify({
    mobile: '09123456789'
  })
})
.then(response => response.json())
.then(data => {
  if (data.status) {
    console.log('OTP sent!');
    // Show OTP input form
  } else {
    console.error('Error:', data.error.message);
  }
});
```

### PHP (Guzzle)

```php
$client = new \GuzzleHttp\Client();

$response = $client->post('http://your-api.com/api/v1/auth/reset-password', [
    'json' => [
        'mobile' => '09123456789'
    ]
]);

$data = json_decode($response->getBody(), true);

if ($data['status']) {
    echo 'OTP sent successfully!';
}
```

---

## Security Features

✅ **Active User Only** - Only sends OTP to active users  
✅ **Mobile Validation** - Verifies mobile exists before sending  
✅ **OTP Expiration** - OTPs expire after 10 minutes  
✅ **Queue-Based** - Non-blocking OTP sending  
✅ **Same Verification** - Uses same `/verify-otp` endpoint  

---

## Difference from Registration Flow

| Feature | Registration | Password Reset |
|---------|-------------|----------------|
| User Status | `active = false` | `active = true` |
| Purpose | Activate account | Reset password |
| After OTP Verify | User activated | User can change password |
| User Exists | New user | Existing user |

---

## Complete Flow Diagram

```
┌─────────────────────────┐
│ POST /reset-password    │
│ - Checks mobile exists  │
│ - Checks active = true  │
│ - Creates OTP           │
│ - Sends OTP             │
└──────────┬──────────────┘
           │
           ▼
┌─────────────────────────┐
│  SendOtpJob             │
│  - Sends SMS            │
│  - sent = true          │
└──────────┬──────────────┘
           │
           ▼
┌─────────────────────────┐
│ POST /verify-otp        │
│ - Validates OTP         │
│ - Returns token         │
└──────────┬──────────────┘
           │
           ▼
┌─────────────────────────┐
│ User Verified!          │
│ Can change password     │
└─────────────────────────┘
```

---

## Testing

### Test Scenario 1: Active User
```bash
# 1. Create active user
POST /api/v1/auth/register
# 2. Verify account
POST /api/v1/auth/verify-otp
# 3. Request password reset
POST /api/v1/auth/reset-password
# 4. Should send OTP successfully
```

### Test Scenario 2: Inactive User
```bash
# 1. Create user (not verified yet)
POST /api/v1/auth/register
# 2. Try to reset password immediately
POST /api/v1/auth/reset-password
# 3. Should return USER_NOT_ACTIVE error
```

### Test Scenario 3: Non-existent Mobile
```bash
POST /api/v1/auth/reset-password
{
  "mobile": "09999999999"
}
# Should return validation error
```

---

## Common Use Cases

### Use Case 1: Forgot Password
```
User: "I forgot my password"
1. User enters mobile number
2. System sends OTP
3. User enters OTP
4. System verifies OTP
5. User can set new password
```

### Use Case 2: Suspicious Activity
```
User: "My account was compromised"
1. User requests password reset
2. System sends OTP to registered mobile
3. User verifies ownership via OTP
4. User can reset password
```

---

## Error Handling

### User Not Active
- **Code**: `USER_NOT_ACTIVE`
- **Status**: 400
- **Reason**: User hasn't verified account yet or is deactivated

### Mobile Not Found
- **Code**: Validation Error
- **Status**: 422
- **Reason**: Mobile number doesn't exist in database

### Missing Mobile
- **Code**: Validation Error
- **Status**: 422
- **Reason**: Required field not provided

---

## API Integration Example

### Frontend Flow

```javascript
// Step 1: Request password reset
async function requestPasswordReset(mobile) {
  const response = await fetch('/api/v1/auth/reset-password', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ mobile })
  });
  
  const data = await response.json();
  
  if (data.status) {
    // Show OTP input form
    showOTPForm(mobile);
  } else {
    // Show error
    showError(data.error.message);
  }
}

// Step 2: Verify OTP
async function verifyOTP(mobile, code) {
  const response = await fetch('/api/v1/auth/verify-otp', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ mobile, code })
  });
  
  const data = await response.json();
  
  if (data.status) {
    // Store token
    localStorage.setItem('token', data.data.token);
    // Show change password form
    showChangePasswordForm();
  } else {
    showError(data.error.message);
  }
}

// Step 3: Change password (with token)
async function changePassword(newPassword) {
  const token = localStorage.getItem('token');
  
  const response = await fetch('/api/v1/auth/change-password', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Authorization': `Bearer ${token}`
    },
    body: JSON.stringify({ password: newPassword })
  });
  
  // Handle response...
}
```

---

## Status Codes

| Code | Description |
|------|-------------|
| 200 | OK - OTP sent successfully |
| 400 | Bad Request - User not active |
| 422 | Unprocessable Entity - Validation failed |
| 500 | Internal Server Error - Server issue |

---

## Notes

- This is a **public endpoint** (no authentication required)
- Only works for users with `active = true`
- OTP is sent to the mobile number on file
- Same `/verify-otp` endpoint is used for verification
- After verification, user receives a token
- User can then use token to change password via protected endpoint
- OTP expires in 10 minutes
- Each OTP can only be used once

---

## Related Endpoints

- `POST /api/v1/auth/register` - Register new user
- `POST /api/v1/auth/verify-otp` - Verify OTP (for both activation and password reset)
- `POST /api/v1/auth/login` - Login user
- `POST /api/v1/auth/logout` - Logout user

---

## Files Created/Modified

✅ **Request**: `app/Http/Requests/Api/V1/ResetPasswordRequest.php` (NEW)  
✅ **Service**: `app/Http/Services/AuthService.php` (UPDATED)  
   - Added: `sendResetPasswordOtp()`  
✅ **Controller**: `app/Http/Controllers/Api/V1/AuthController.php` (UPDATED)  
   - Added: `resetPassword()`  
✅ **Route**: `routes/auth.php` (UPDATED)  
   - Added: `POST /auth/reset-password`  

---

## Summary

The `/auth/reset-password` endpoint:
- ✅ Validates mobile number exists
- ✅ Checks user is active
- ✅ Sends OTP via queue
- ✅ Returns success message
- ✅ User verifies OTP in next request using `/verify-otp`
- ✅ After verification, user can change password

🚀 **Ready to use!**
