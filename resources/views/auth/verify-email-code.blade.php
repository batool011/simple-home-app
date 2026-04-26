<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email</title>
    <style>
        :root {
            --bg-1: #f3f6ff;
            --bg-2: #edfdf5;
            --brand: #0f766e;
            --accent: #f97316;
            --text: #0f172a;
            --muted: #475569;
            --card: rgba(255, 255, 255, 0.9);
            --ring: rgba(15, 118, 110, 0.18);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Trebuchet MS', 'Segoe UI', sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at 12% 18%, rgba(15, 118, 110, 0.18), transparent 35%),
                radial-gradient(circle at 88% 12%, rgba(249, 115, 22, 0.18), transparent 30%),
                linear-gradient(130deg, var(--bg-1), var(--bg-2));
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .card {
            width: 100%;
            max-width: 560px;
            background: var(--card);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 24px;
            box-shadow: 0 30px 80px rgba(15, 23, 42, 0.16);
            overflow: hidden;
            animation: rise 0.45s ease;
        }

        @keyframes rise {
            from {
                transform: translateY(14px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .card-head {
            padding: 28px 28px 10px;
        }

        .badge {
            display: inline-block;
            background: rgba(15, 118, 110, 0.12);
            color: var(--brand);
            border-radius: 999px;
            padding: 8px 14px;
            font-weight: 700;
            font-size: 0.85rem;
            letter-spacing: 0.02em;
        }

        h1 {
            margin: 14px 0 8px;
            font-size: clamp(1.6rem, 4vw, 2.2rem);
            line-height: 1.15;
        }

        p {
            margin: 0;
            color: var(--muted);
            line-height: 1.65;
        }

        .card-body {
            padding: 20px 28px 30px;
        }

        .alerts {
            margin-bottom: 14px;
        }

        .alert {
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 0.94rem;
            margin-bottom: 8px;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .otp-wrap {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin: 16px 0 18px;
            flex-wrap: nowrap;
        }

        .otp-input {
            width: min(56px, 14vw);
            height: min(64px, 17vw);
            border: 1px solid #cbd5e1;
            border-radius: 14px;
            text-align: center;
            font-size: clamp(1.4rem, 5vw, 2rem);
            font-weight: 700;
            color: #0f172a;
            background: #fff;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.15s ease;
        }

        .otp-input:focus {
            outline: none;
            border-color: var(--brand);
            box-shadow: 0 0 0 4px var(--ring);
            transform: translateY(-1px);
        }

        .otp-input.filled {
            border-color: var(--brand);
            background: #f0fdfa;
        }

        .hint {
            text-align: center;
            margin-bottom: 18px;
            color: var(--muted);
            font-size: 0.95rem;
        }

        .actions {
            display: grid;
            gap: 10px;
        }

        button {
            border: 0;
            border-radius: 12px;
            padding: 12px 14px;
            cursor: pointer;
            font-weight: 700;
            font-size: 0.95rem;
        }

        .btn-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--brand), #0ea5a0);
            box-shadow: 0 16px 30px rgba(15, 118, 110, 0.28);
        }

        .btn-secondary {
            color: #9a3412;
            background: rgba(249, 115, 22, 0.12);
            border: 1px solid rgba(249, 115, 22, 0.25);
        }

        .muted-row {
            text-align: center;
            margin-top: 16px;
            color: var(--muted);
            font-size: 0.9rem;
        }

        .muted-row strong {
            color: #1e293b;
        }
    </style>
</head>
<body>
    <section class="card">
        <div class="card-head">
            <span class="badge">Email Verification</span>
            <h1>Enter the 6-digit code</h1>
            <p>We sent a verification code to <strong>{{ $email }}</strong>. Enter it below to activate your account.</p>
        </div>

        <div class="card-body">
            <div class="alerts">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="alert alert-error">{{ session('error') }}</div>
                @endif

                @if ($errors->any())
                    @foreach ($errors->all() as $error)
                        <div class="alert alert-error">{{ $error }}</div>
                    @endforeach
                @endif
            </div>

            <form method="POST" action="{{ route('verification.verify') }}" id="verify-form" autocomplete="off">
                @csrf
                <input type="hidden" name="code" id="code" value="{{ old('code') }}">

                <div class="otp-wrap">
                    <input class="otp-input" type="text" inputmode="numeric" maxlength="1" data-index="0" autofocus>
                    <input class="otp-input" type="text" inputmode="numeric" maxlength="1" data-index="1">
                    <input class="otp-input" type="text" inputmode="numeric" maxlength="1" data-index="2">
                    <input class="otp-input" type="text" inputmode="numeric" maxlength="1" data-index="3">
                    <input class="otp-input" type="text" inputmode="numeric" maxlength="1" data-index="4">
                    <input class="otp-input" type="text" inputmode="numeric" maxlength="1" data-index="5">
                </div>

                <div class="hint">Code expires in {{ config('verification.otp_expires_in_minutes', 10) }} minutes.</div>

                <div class="actions">
                    <button type="submit" class="btn-primary">Verify Email</button>
                </div>
            </form>

            <form method="POST" action="{{ route('verification.resend') }}" style="margin-top:10px;">
                @csrf
                <button type="submit" class="btn-secondary" style="width:100%;">Resend Code</button>
            </form>

            <div class="muted-row">You can continue after successful verification.</div>
        </div>
    </section>

    <script>
        const otpInputs = Array.from(document.querySelectorAll('.otp-input'));
        const hiddenCodeInput = document.getElementById('code');

        const syncCodeValue = () => {
            hiddenCodeInput.value = otpInputs.map((input) => input.value).join('');
            otpInputs.forEach((input) => {
                input.classList.toggle('filled', input.value !== '');
            });
        };

        const setFromExistingCode = () => {
            const existingCode = (hiddenCodeInput.value || '').replace(/\D/g, '').slice(0, 6);

            if (!existingCode) {
                return;
            }

            existingCode.split('').forEach((digit, idx) => {
                if (otpInputs[idx]) {
                    otpInputs[idx].value = digit;
                }
            });

            syncCodeValue();
        };

        otpInputs.forEach((input, index) => {
            input.addEventListener('input', (event) => {
                const digit = event.target.value.replace(/\D/g, '').slice(0, 1);
                event.target.value = digit;
                syncCodeValue();

                if (digit && index < otpInputs.length - 1) {
                    otpInputs[index + 1].focus();
                    otpInputs[index + 1].select();
                }
            });

            input.addEventListener('keydown', (event) => {
                if (event.key === 'Backspace' && !event.target.value && index > 0) {
                    otpInputs[index - 1].focus();
                }

                if (event.key === 'ArrowLeft' && index > 0) {
                    otpInputs[index - 1].focus();
                }

                if (event.key === 'ArrowRight' && index < otpInputs.length - 1) {
                    otpInputs[index + 1].focus();
                }
            });

            input.addEventListener('paste', (event) => {
                event.preventDefault();
                const pasted = (event.clipboardData.getData('text') || '').replace(/\D/g, '').slice(0, 6).split('');

                pasted.forEach((digit, idx) => {
                    if (otpInputs[idx]) {
                        otpInputs[idx].value = digit;
                    }
                });

                syncCodeValue();

                const nextIndex = Math.min(pasted.length, otpInputs.length - 1);
                otpInputs[nextIndex].focus();
            });
        });

        document.getElementById('verify-form').addEventListener('submit', () => {
            syncCodeValue();
        });

        setFromExistingCode();
    </script>
</body>
</html>
