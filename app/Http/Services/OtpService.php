<?php

namespace App\Http\Services;

use App\Models\Otp;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class OtpService
{
    /**
     * Generate a random OTP code
     *
     * @param int $length
     * @return string
     */
    public function generateCode(int $length = 6): string
    {
        return str_pad(random_int(0, pow(10, $length) - 1), $length, '0', STR_PAD_LEFT);
    }

    /**
     * Create a new OTP for a user
     *
     * @param User $user
     * @param int $expiryMinutes
     * @return Otp
     */
    public function createOtp(User $user,bool $expireOldOtps=false, int $expiryMinutes = 10): Otp
    {
        if ($expireOldOtps) {
            $this->deleteExpiredOtps($user);
        }

        $otp = Otp::firstOrCreate(
            ['user_id' => $user->id],
            [
            'code' => $this->generateCode(),
            'sent' => false,
            'expires_at' => Carbon::now()->addMinutes($expiryMinutes),
            ]
        );

        return $otp;
    }

    // write function to check the otp if it is expired soft delete it
    public function deleteExpiredOtp(Otp $otp): bool
    {
        if ($otp->isExpired()) {
            $otp->delete();
            return true;
        }
        return false;
    }

    /**
     * Verify OTP code for a user
     *
     * @param User $user
     * @param string $code
     * @return bool
     */
    public function verifyOtp(User $user, string $code): bool
    {
        $otp = Otp::where('user_id', $user->id)
            ->where('code', $code)
            ->where('sent', true)
            ->latest()
            ->first();

        if (!$otp) {
            return false;
        }

        if ($otp->isExpired()) {
            return false;
        }

        return true;
    }

    /**
     * Mark OTP as sent
     *
     * @param Otp $otp
     * @return bool
     */
    public function markAsSent(Otp $otp): bool
    {
        return $otp->markAsSent();
    }

    /**
     * Get the latest valid OTP for a user
     *
     * @param User $user
     * @return Otp|null
     */
    public function getLatestValidOtp(User $user): ?Otp
    {
        return Otp::where('user_id', $user->id)
            ->where('sent', false)
            ->where('expires_at', '>', Carbon::now())
            ->latest()
            ->first();
    }

    /**
     * Delete old/expired OTPs for a user
     *
     * @param User $user
     * @return int
     */
    public function deleteExpiredOtps(User $user): int
    {
        return Otp::where('user_id', $user->id)
            ->where('expires_at', '<', Carbon::now())
            ->delete();
    }

    /**
     * Send OTP via SMS or Email (mock implementation)
     * You can replace this with actual SMS/Email sending logic
     *
     * @param Otp $otp
     * @return bool
     */
    public function sendOtp(Otp $otp): bool
    {
        // Mock implementation - replace with actual SMS/Email service
        // Example: Twilio, Nexmo, AWS SNS, etc.

        $user = $otp->user;
        $code = $otp->code;

        // Check latest OTP for this user (excluding the current one)
        $latest = Otp::where('user_id', $user->id)
            ->where('id', '!=', $otp->id)
            ->latest()
            ->first();

        if ($latest) {
            if ($latest->isExpired()) {
                // Soft delete (delete() will perform a soft delete if the model uses SoftDeletes)
                $latest->delete();
            } else {
                // Update the existing non-expired OTP with the new code/expiry and reuse it
                $latest->code = $code;
                $latest->expires_at = $otp->expires_at ?? Carbon::now()->addMinutes(10);
                $latest->sent = false;
                $latest->save();

                // Use the updated record as the OTP to send
                $otp = $latest;
            }
        }

        // Log the OTP for development
        Log::info("OTP Code for user {$user->id}: {$otp->code}");

        // TODO: Implement actual SMS/Email sending
        // Example:
        // $this->smsSender->send($user->mobile, "Your OTP code is: {$otp->code}");
        // or
        // Mail::to($user->email)->send(new OtpMail($otp->code));

        // Simulate successful send and mark as sent
        $sent = true;



        return $sent;
    }

    /**
     * Get OTP statistics for a user
     *
     * @param User $user
     * @return array
     */
    public function getOtpStats(User $user): array
    {
        $otps = Otp::where('user_id', $user->id)->get();

        return [
            'total' => $otps->count(),
            'sent' => $otps->where('sent', true)->count(),
            'pending' => $otps->where('sent', false)->count(),
            'expired' => $otps->filter(fn($otp) => $otp->isExpired())->count(),
        ];
    }
}
