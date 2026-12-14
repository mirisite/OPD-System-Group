<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\VerificationCodeMail;

class VerificationService
{
    /**
     * Generate a 6-digit verification code.
     */
    public function generateVerificationCode(): string
    {
        return (string) random_int(100000, 999999);
    }

    /**
     * Store a verification code.
     */
    public function storeVerificationCode(
        string $email,
        string $userType,
        string $code,
        int $userId
    ): bool {
        // Remove previous unused codes for this email.
        DB::table('verification_codes')
           ->where('email', $email)
    ->where('user_type', $userType)
    ->where('user_id', $userId)
    ->where('used', false)
    ->delete();

        return DB::table('verification_codes')->insert([
            'email' => $email,
            'user_type' => $userType,
            'code' => $code,
            'user_id' => $userId,
            'created_at' => now(),
            'expires_at' => now()->addMinutes(10),
            'used' => false,
        ]);
    }

    /**
     * Verify the code and mark it as used.
     */
   public function verifyCode(
    string $email,
    string $code,
    int $userId,
    string $userType
): object|false {
    return DB::transaction(function () use ($email, $code, $userId, $userType) {

        $verification = DB::table('verification_codes')
            ->where('email', $email)
            ->where('code', $code)
            ->where('user_id', $userId)
            ->where('user_type', $userType)
            ->where('used', false)
            ->where('expires_at', '>', now())
            ->orderByDesc('created_at')
            ->lockForUpdate()
            ->first();

        if (!$verification) {
            return false;
        }

        $updated = DB::table('verification_codes')
            ->where('id', $verification->id)
            ->where('used', false)
            ->update([
                'used' => true,
                'used_at' => now(),
            ]);

        return $updated ? $verification : false;
    });
}
    /**
     * Delete expired verification codes.
     */
    public function cleanupExpiredCodes(?string $email = null): void
    {
        $query = DB::table('verification_codes')
            ->where('expires_at', '<=', now());

        if ($email !== null) {
            $query->where('email', $email);
        }

        $query->delete();
    }

    /**
     * Send verification code through email.
     */
    public function sendVerificationEmail(
        string $email,
        string $userName,
        string $code
    ): bool {
        try {
            Mail::to($email)->send(
                new VerificationCodeMail($userName, $code)
            );

            Log::info('Verification email sent successfully.', [
                'recipient' => $email,
            ]);

            return true;

        } catch (\Throwable $e) {
            Log::error('Verification email failed', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return false;
        }
    }
}
