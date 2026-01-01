<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\RegisterRequest;
use App\Http\Requests\Api\V1\VerifyOtpRequest;
use App\Http\Services\AuthService;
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
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials)) {
            return api_error('Invalid credentials', 'INVALID_CREDENTIALS', 401);
        }

        $user = Auth::user();

        return api_success([
            'token' => $user->createToken('api')->plainTextToken,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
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
                'active' => $user->active,
            ],
        ]);
    }
}
