<?php

namespace App\Http\Services;

use App\Jobs\SendOtpJob;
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
            'password' => Hash::make($data['password']),
        ]);

        $optService = new OtpService();
        $opt = $optService->createOtp($user);
        SendOtpJob::dispatch($opt);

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
}
