<?php

namespace App\Jobs;

use App\Http\Services\OtpService;
use App\Models\Otp;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendOtpJob implements ShouldQueue
{
    use Queueable;

    /**
     * The OTP instance.
     *
     * @var Otp
     */
    protected Otp $otp;

    /**
     * Create a new job instance.
     */
    public function __construct(Otp $otp)
    {
        $this->otp = $otp;
    }

    /**
     * Execute the job.
     */
    public function handle(OtpService $otpService): void
    {
        try {
            // Send the OTP using the OtpService
            $sent = $otpService->sendOtp($this->otp);

            if ($sent) {
                // Mark OTP as sent
                $otpService->markAsSent($this->otp);

                Log::info("OTP sent successfully", [
                    'otp_id' => $this->otp->id,
                    'user_id' => $this->otp->user_id,
                ]);
            } else {
                Log::error("Failed to send OTP", [
                    'otp_id' => $this->otp->id,
                    'user_id' => $this->otp->user_id,
                ]);
            }
        } catch (\Exception $e) {
            Log::error("Error sending OTP", [
                'otp_id' => $this->otp->id,
                'user_id' => $this->otp->user_id,
                'error' => $e->getMessage(),
            ]);

            // Re-throw the exception to mark the job as failed
            throw $e;
        }
    }

    /**
     * Get the tags that should be assigned to the job.
     *
     * @return array<int, string>
     */
    public function tags(): array
    {
        return ['otp', 'user:' . $this->otp->user_id];
    }
}
