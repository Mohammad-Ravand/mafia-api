<?php

namespace App\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\RegisterRequest;
use App\Http\Requests\V1\CheckMobileRequest;
use App\Http\Requests\V1\SendOtpRequest;
use App\Http\Requests\V1\ResetPasswordRequest;
use App\Http\Requests\V1\VerifyOtpRequest;
use App\Http\Services\AuthService;
use App\Http\Services\OtpService;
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

    public function checkMobile(CheckMobileRequest $request){
        $mobile = $request->input('mobile');

        $user = User::where('mobile', $mobile)->first();

        if ($user) {
            return api_success([
                'exists' => true
            ]);
        }

        return api_success([
            'exists' => false,
        ]);
    }

    /**
     * Register a new user
     */
    public function register(RegisterRequest $request)
    {
        $this->authService->register($request->validated());

        return api_success([],'user registered successfully', 201);
    }

    public function sendOtp(SendOtpRequest $request){
        $mobile = $request->input('mobile');

        $user = User::where('mobile', $mobile)->first();

        if (!$user) {
            return api_error('User not found',  404);
        }
        $optService = new OtpService();
        $opt = $optService->createOtp($user);

        return api_success([],'OTP sent successfully');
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
        /** @var \Laravel\Sanctum\PersonalAccessToken $token */
        $token = $request->user()->currentAccessToken();
        $token?->delete();

        return api_success([],'Logged out successfully');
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
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'full_name' => $user->full_name,
                'mobile' => $user->mobile,
            ],
        ],'Phone verified successfully');
    }

    /**
     * Send OTP for password reset
     */
    public function resetPassword(ResetPasswordRequest $request)
    {
        $data = $request->validated();
        $user = $this->authService->resetPasswordOtp($data);

        if (!$user) {
            return api_error(
                'User not found',
                400
            );
        }

        return api_success([], 'Password has been reset successfully.');
    }
}
