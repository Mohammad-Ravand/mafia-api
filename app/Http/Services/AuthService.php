<?php

namespace App\Http\Services;

use App\Jobs\SendOtpJob;
use App\Models\Otp;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    /**
     * Register a new user
     *
     * @param array $data
     * @return User
     */
    public function register(array $data): User
    {
        $user= User::create([
            'firstname' => $data['first_name'],
            'lastname' => $data['last_name'],
            'mobile' => $data['mobile'],
            'active'=> false,
            'password' => Hash::make($data['password']),
        ]);

        return $user;
    }

    /**
     * Attempt to authenticate a user
     *
     * @param array $credentials
     * @return bool
     */
    public function attemptLogin(array $credentials): bool
    {
        return auth()->attempt($credentials);
    }

    /**
     * Get the authenticated user
     *
     * @return \App\Models\User|null
     */
    public function getAuthenticatedUser(): ?User
    {
        return auth()->user();
    }

    /**
     * Verify OTP and activate user
     *
     * @param string $mobile
     * @param string $code
     * @return User|null
     */
    public function verifyOtpAndActivateUser(string $mobile, string $code): ?User
    {
        // Find user by mobile
        $user = User::where('mobile', $mobile)
            ->first();

        if (!$user) {
            return null;
        }

        // Verify OTP
        $otpService = new OtpService();
        if (!$otpService->verifyOtp($user, $code)) {
            return null;
        }

        // Activate user
        $user->update(['active' => true]);

        // Delete the used OTP
        Otp::where('user_id', $user->id)
            ->where('code', $code)
            ->delete();

        return $user;
    }

    /**
     * Send OTP for password reset
     * Only works for active users
     *
     * @param string $mobile
     * @return User|null
     */
    public function resetPasswordOtp(array $data): ?User
    {
        $mobile = $data['mobile'];
        $code = $data['code'];
        $password = $data['password'];

        // Find user by mobile
        $user = User::where('mobile', $mobile)
            ->first();

        if (!$user) {
            return null;
        }


        // Verify OTP
        $otpService = new OtpService();
        if (!$otpService->verifyOtp($user, $code)) {
            return null;
        }

        // Activate user
        $user->update([
            'active' => true,
            'password'=>Hash::make($password)
        ]);

        // Delete the used OTP
        Otp::where('user_id', $user->id)
            ->where('code', $code)
            ->delete();

        return $user;
    }
}
