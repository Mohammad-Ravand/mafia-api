<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\RegisterRequest;
use App\Http\Requests\Api\V1\ResetPasswordRequest;
use App\Http\Requests\Api\V1\VerifyOtpRequest;
use App\Http\Services\AuthService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * Register a new user
     */
    public function register(RegisterRequest $request)
    {
        $this->authService->register($request->validated());

        return api_success([
            'message' => 'user registered successfully',
        ], 201);
    }

    /**
     * Login user
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'mobile' => ['required', 'numeric','exists:users,mobile'],
            'password' => ['required'],
        ]);

        // check if user is active
        $user = User::where('mobile', $credentials['mobile'])->first();
        if ($user && !$user->active) {
            return api_error('User is not active', 'USER_NOT_ACTIVE', 403);
        }

        if (! Auth::attempt($credentials)) {
            return api_error('Invalid credentials', 'INVALID_CREDENTIALS', 401);
        }

        $user = Auth::user();

        return api_success([
            'token' => $user->createToken('api')->plainTextToken,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'full_name' => $user->full_name,
                'mobile' => $user->mobile,
            ],
        ]);
    }

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return api_success(['message' => 'Logged out successfully']);
    }

    /**
     * Verify OTP and activate user
     */
    public function verifyOtp(VerifyOtpRequest $request)
    {
        $user = $this->authService->verifyOtpAndActivateUser(
            $request->mobile,
            $request->code
        );

        if (!$user) {
            return api_error(
                'Invalid or expired OTP code',
                'INVALID_OTP',
                400
            );
        }

        // Generate token for the newly activated user
        $token = $user->createToken('api')->plainTextToken;

        return api_success([
            'message' => 'Phone verified successfully',
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'full_name' => $user->full_name,
                'mobile' => $user->mobile,
            ],
        ]);
    }

    /**
     * Send OTP for password reset
     */
    public function resetPassword(ResetPasswordRequest $request)
    {
        $user = $this->authService->sendResetPasswordOtp($request->mobile);

        if (!$user) {
            return api_error(
                'User not found or not active',
                'USER_NOT_ACTIVE',
                400
            );
        }

        return api_success([
            'message' => 'OTP sent successfully to your mobile',
        ]);
    }
}
