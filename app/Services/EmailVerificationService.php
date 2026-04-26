<?php

namespace App\Services;

use App\Mail\EmailVerificationCodeMail;
use App\Models\EmailVerificationCode;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class EmailVerificationService
{
    public function sendCode(User $user, bool $isResend = false): void
    {
        if ($user->email_verified_at) {
            return;
        }

        $verificationRecord = EmailVerificationCode::where('user_id', $user->id)->first();

        if ($isResend && $verificationRecord) {
            $cooldown = (int) config('verification.resend_cooldown_seconds', 60);
            if ($verificationRecord->last_sent_at) {
                $secondsSinceLastSent = $verificationRecord->last_sent_at->diffInSeconds(Carbon::now());

                if ($secondsSinceLastSent < $cooldown) {
                    $remainingSeconds = $cooldown - $secondsSinceLastSent;

                    throw ValidationException::withMessages([
                        'email' => ["Please wait {$remainingSeconds} seconds before requesting a new code."],
                    ]);
                }
            }
        }

        $code = $this->generateNumericCode();
        $expiresAt = Carbon::now()->addMinutes((int) config('verification.otp_expires_in_minutes', 10));

        EmailVerificationCode::updateOrCreate(
            ['user_id' => $user->id],
            [
                'code_hash' => Hash::make($code),
                'expires_at' => $expiresAt,
                'last_sent_at' => Carbon::now(),
            ]
        );

        Mail::to($user->email)->send(new EmailVerificationCodeMail($user, $code));
    }

    public function verifyCode(User $user, string $code): void
    {
        if ($user->email_verified_at) {
            return;
        }

        $verificationRecord = EmailVerificationCode::where('user_id', $user->id)->first();

        if (! $verificationRecord) {
            throw ValidationException::withMessages([
                'code' => ['Verification code not found. Please request a new one.'],
            ]);
        }

        if (Carbon::now()->greaterThan($verificationRecord->expires_at)) {
            throw ValidationException::withMessages([
                'code' => ['Verification code has expired. Please request a new one.'],
            ]);
        }

        if (! Hash::check($code, $verificationRecord->code_hash)) {
            throw ValidationException::withMessages([
                'code' => ['Invalid verification code.'],
            ]);
        }

        $user->forceFill([
            'email_verified_at' => Carbon::now(),
        ])->save();

        $verificationRecord->delete();
    }

    private function generateNumericCode(): string
    {
        $length = (int) config('verification.otp_length', 6);
        $min = (int) str_pad('1', $length, '0');
        $max = (int) str_repeat('9', $length);

        return (string) random_int($min, $max);
    }
}
