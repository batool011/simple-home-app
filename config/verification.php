<?php

return [
    'otp_length' => 6,
    'otp_expires_in_minutes' => env('VERIFICATION_OTP_EXPIRES_IN_MINUTES', 10),
    'resend_cooldown_seconds' => env('VERIFICATION_RESEND_COOLDOWN_SECONDS', 60),
];
