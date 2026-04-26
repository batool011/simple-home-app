<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --accent: #f093fb;
            --text: #1f2937;
            --muted: #6b7280;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background:
                radial-gradient(circle at top right, rgba(240, 147, 251, 0.35), transparent 32%),
                radial-gradient(circle at bottom left, rgba(102, 126, 234, 0.35), transparent 30%),
                linear-gradient(135deg, #f7f9fc 0%, #e8edf7 100%);
            color: var(--text);
            overflow: hidden;
        }

        .page-wrap {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
        }

        .hero {
            padding: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .hero-card {
            max-width: 560px;
            color: #0f172a;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
            font-weight: 700;
            color: #334155;
            margin-bottom: 28px;
        }

        .brand i {
            font-size: 20px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero h1 {
            font-size: clamp(2.3rem, 4vw, 4.2rem);
            font-weight: 800;
            line-height: 1.05;
            margin-bottom: 18px;
            letter-spacing: -0.03em;
        }

        .hero p {
            font-size: 1.05rem;
            line-height: 1.8;
            color: var(--muted);
            max-width: 520px;
            margin-bottom: 28px;
        }

        .highlights {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .highlight {
            background: rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.7);
            border-radius: 18px;
            padding: 18px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.07);
        }

        .highlight i {
            font-size: 22px;
            color: var(--primary);
            margin-bottom: 10px;
            display: inline-block;
        }

        .highlight h6 {
            margin: 0 0 6px;
            font-weight: 700;
        }

        .highlight p {
            margin: 0;
            color: var(--muted);
            font-size: 0.92rem;
            line-height: 1.6;
        }

        .form-side {
            padding: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            width: 100%;
            max-width: 460px;
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.75);
            border-radius: 28px;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.14);
            overflow: hidden;
        }

        .login-card-header {
            padding: 28px 28px 0;
        }

        .login-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 999px;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.12), rgba(240, 147, 251, 0.14));
            color: #4f46e5;
            font-weight: 700;
            font-size: 0.88rem;
        }

        .login-title {
            margin: 18px 0 10px;
            font-size: 1.9rem;
            font-weight: 800;
            color: #111827;
        }

        .login-subtitle {
            margin: 0;
            color: var(--muted);
            line-height: 1.7;
        }

        .login-body {
            padding: 24px 28px 30px;
        }

        .alert {
            border: none;
            border-radius: 14px;
            padding: 14px 16px;
            font-weight: 600;
        }

        .form-label {
            font-weight: 700;
            color: #374151;
            margin-bottom: 8px;
        }

        .input-group-text {
            background: #f8fafc;
            border: 1px solid #dbe2ef;
            border-left: 0;
            color: #64748b;
            border-radius: 14px 0 0 14px;
        }

        .form-control {
            border: 1px solid #dbe2ef;
            border-radius: 14px;
            padding: 13px 15px;
            font-size: 15px;
            transition: all 0.25s ease;
            background: #fff;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.12);
        }

        .btn-login {
            border: none;
            border-radius: 14px;
            padding: 13px 18px;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            box-shadow: 0 14px 28px rgba(102, 126, 234, 0.25);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .btn-login:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 18px 34px rgba(102, 126, 234, 0.32);
        }

        .login-footer {
            margin-top: 18px;
            text-align: center;
            color: var(--muted);
            font-size: 0.92rem;
        }

        .login-ornament {
            position: absolute;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            filter: blur(18px);
            opacity: 0.55;
            z-index: -1;
        }

        .ornament-1 {
            background: rgba(102, 126, 234, 0.25);
            top: 40px;
            left: 60px;
        }

        .ornament-2 {
            background: rgba(240, 147, 251, 0.22);
            bottom: 30px;
            right: 40px;
        }

        @media (max-width: 992px) {
            body {
                overflow: auto;
            }

            .page-wrap {
                grid-template-columns: 1fr;
            }

            .hero {
                padding: 28px 22px 10px;
            }

            .form-side {
                padding: 16px 22px 32px;
            }

            .hero h1 {
                font-size: 2.2rem;
            }

            .highlights {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="page-wrap">
        <section class="hero">
            <div class="login-ornament ornament-1"></div>
            <div class="login-ornament ornament-2"></div>
            <div class="hero-card">
                <div class="brand">
                    <i class="bi bi-houses-fill"></i>
                    <span>HomeApp</span>
                </div>
                <h1>ادخل إلى لوحة الإدارة بتجربة أنظف وأوضح</h1>
                <p>
                    لوحة موحدة لإدارة العقارات والشكاوى مع واجهة مريحة وسريعة، مصممة لتسهيل الوصول لكل شيء من أول نظرة.
                </p>

                <div class="highlights">
                    <div class="highlight">
                        <i class="bi bi-speedometer2"></i>
                        <h6>لوحة سريعة</h6>
                        <p>وصول مباشر للأقسام المهمة بدون فوضى.</p>
                    </div>
                    <div class="highlight">
                        <i class="bi bi-shield-check"></i>
                        <h6>إدارة آمنة</h6>
                        <p>دخول واضح مع تجربة أبسط للمستخدم.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="form-side">
            <div class="login-card">
                <div class="login-card-header">
                    <div class="login-badge">
                        <i class="bi bi-box-arrow-in-right"></i>
                        <span>تسجيل الدخول</span>
                    </div>
                    <h2 class="login-title">أهلاً بك مرة ثانية</h2>
                    <p class="login-subtitle">أدخل البريد الإلكتروني وكلمة المرور للمتابعة إلى لوحة التحكم.</p>
                </div>

                <div class="login-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="/login">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">البريد الإلكتروني</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="name@example.com" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">كلمة المرور</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>

                        <button type="submit" class="btn btn-login w-100">
                            <i class="bi bi-unlock-fill ms-1"></i>
                            دخول
                        </button>
                    </form>

                    <div class="login-footer">
                        نظام إدارة العقارات والشكاوى
                    </div>
                </div>
            </div>
        </section>
    </div>
</body>
</html>
