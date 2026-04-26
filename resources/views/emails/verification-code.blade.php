<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification Code</title>
</head>
<body style="margin:0;padding:0;background:#f3f4f6;font-family:Arial,sans-serif;color:#111827;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="padding:24px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:520px;background:#ffffff;border-radius:16px;padding:28px;">
                    <tr>
                        <td>
                            <h2 style="margin:0 0 12px;font-size:24px;line-height:1.3;">Verify Your Email</h2>
                            <p style="margin:0 0 16px;color:#4b5563;line-height:1.7;">Hello {{ $user->name }}, use the code below to verify your email address.</p>
                            <div style="margin:20px 0;padding:16px;background:#f9fafb;border:1px solid #e5e7eb;border-radius:12px;text-align:center;">
                                <span style="font-size:34px;letter-spacing:8px;font-weight:700;color:#0f172a;">{{ $code }}</span>
                            </div>
                            <p style="margin:0;color:#6b7280;line-height:1.7;">This code expires in {{ config('verification.otp_expires_in_minutes', 10) }} minutes.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
