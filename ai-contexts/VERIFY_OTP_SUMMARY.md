# Verify OTP Endpoint - Quick Summary

## ✅ Endpoint Created

**POST** `/api/v1/auth/verify-otp`

---

## 📋 Purpose

Verifies OTP code and activates user account (changes `active` from `false` to `true`).

---

## 📥 Request

```json
{
  "mobile": "09123456789",
  "code": "123456"
}
```

---

## 📤 Success Response

```json
{
  "status": true,
  "data": {
    "message": "Phone verified successfully",
    "token": "1|abcdef...",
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

---

## 📤 Error Response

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

---

## 🔄 How It Works

```
1. User registers → OTP sent (active = false)
2. User receives OTP on mobile
3. User calls /verify-otp with mobile + code
4. System verifies OTP
5. If valid:
   - Sets active = true
   - Deletes OTP
   - Returns auth token
6. User can now access protected routes
```

---

## ✅ Validation Rules

| Field | Required | Type | Rules |
|-------|----------|------|-------|
| mobile | Yes | string | Must exist in users table |
| code | Yes | string | Exactly 6 characters |

---

## 🎯 What Happens on Success

1. ✅ OTP verified
2. ✅ User activated (`active = true`)
3. ✅ OTP deleted
4. ✅ Auth token generated
5. ✅ User logged in automatically

---

## ❌ When It Fails

Returns error if:
- Mobile not found
- User already active
- OTP code wrong
- OTP expired
- OTP not sent yet

---

## 📁 Files Created/Modified

```
✅ app/Http/Requests/Api/V1/VerifyOtpRequest.php (NEW)
✅ app/Http/Services/AuthService.php (UPDATED)
   - Added: verifyOtpAndActivateUser()
✅ app/Http/Controllers/Api/V1/AuthController.php (UPDATED)
   - Added: verifyOtp()
✅ routes/auth.php (UPDATED)
   - Added: POST /auth/verify-otp
```

---

## 🚀 Complete User Flow

### Step 1: Register
```bash
POST /api/v1/auth/register
{
  "first_name": "John",
  "last_name": "Doe",
  "mobile": "09123456789",
  "password": "pass123",
  "password_confirmation": "pass123"
}
```
**Result**: User created with `active = false`, OTP sent

---

### Step 2: Verify OTP
```bash
POST /api/v1/auth/verify-otp
{
  "mobile": "09123456789",
  "code": "123456"
}
```
**Result**: User activated (`active = true`), token returned

---

### Step 3: Use Token
```bash
GET /api/v1/games
Authorization: Bearer {token}
```
**Result**: Access granted to protected routes

---

## 🧪 Testing

### Test in Tinker
```php
php artisan tinker

// 1. Create user
$user = User::create([
    'firstname' => 'Test',
    'lastname' => 'User',
    'mobile' => '09123456789',
    'password' => bcrypt('password'),
    'active' => false
]);

// 2. Create OTP
$otpService = new \App\Http\Services\OtpService();
$otp = $otpService->createOtp($user);
$otp->markAsSent();

// 3. See the code
echo $otp->code; // e.g., "123456"

// 4. Now test API with this code
```

### Test API
```bash
curl -X POST http://localhost:8000/api/v1/auth/verify-otp \
  -H "Content-Type: application/json" \
  -d '{"mobile":"09123456789","code":"123456"}'
```

---

## 📊 Clean Architecture

```
Request (VerifyOtpRequest)
    ↓ Validation
Controller (AuthController)
    ↓ Delegates
Service (AuthService)
    ↓ Business Logic
    ├── Find User
    ├── Check if NOT active
    ├── Verify OTP (via OtpService)
    ├── Activate User
    └── Delete OTP
    ↓ Return User
Controller
    ↓ Generate Token
Helper (api_success)
    ↓ Format Response
Client
```

---

## 🔐 Security

✅ OTP expires after 10 minutes  
✅ OTP deleted after use  
✅ Only works for inactive users  
✅ Mobile validation  
✅ Code must be exactly 6 digits  
✅ OTP must be marked as sent  

---

## 🎉 Ready to Use!

The `/auth/verify-otp` endpoint is fully functional and ready to verify users!
