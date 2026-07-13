<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'LaundryOS') }} — Masuk</title>
    <meta name="description" content="Masuk ke LaundryOS — sistem manajemen laundry modern untuk kasir, staf produksi, dan owner.">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css'])
    <style>
        /* ── Guest / Auth layout ── */
        .auth-shell {
            min-height: 100vh;
            display: flex;
            background: var(--surface-0);
        }

        /* ── Left decorative panel ── */
        .auth-panel {
            display: none;
            position: relative;
            overflow: hidden;
            background: linear-gradient(145deg, var(--c-purple-800) 0%, var(--c-purple-600) 55%, var(--c-purple-400) 100%);
            flex-direction: column;
            justify-content: space-between;
            padding: 48px 40px;
        }

        @media (min-width: 1024px) {
            .auth-panel {
                display: flex;
                width: 420px;
                flex-shrink: 0;
            }
        }

        /* Decorative circles */
        .auth-panel::before,
        .auth-panel::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            opacity: 0.12;
        }
        .auth-panel::before {
            width: 480px;
            height: 480px;
            background: white;
            top: -160px;
            right: -160px;
        }
        .auth-panel::after {
            width: 320px;
            height: 320px;
            background: white;
            bottom: -100px;
            left: -80px;
        }

        .auth-panel-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            z-index: 1;
        }
        .auth-panel-logo .logo-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: rgba(255,255,255,0.18);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 22px;
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,0.25);
        }
        .auth-panel-logo .logo-name {
            font-size: 20px;
            font-weight: 600;
            color: white;
            letter-spacing: -0.01em;
        }

        .auth-panel-body {
            position: relative;
            z-index: 1;
        }
        .auth-panel-body h2 {
            font-size: 28px;
            font-weight: 600;
            color: white;
            line-height: 1.3;
            margin-bottom: 12px;
        }
        .auth-panel-body p {
            font-size: 14px;
            color: rgba(255,255,255,0.72);
            line-height: 1.6;
        }

        /* Feature list */
        .auth-features {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .auth-feature-item {
            display: flex;
            align-items: center;
            gap: 10px;
            color: rgba(255,255,255,0.85);
            font-size: 13px;
        }
        .auth-feature-item .feat-icon {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: rgba(255,255,255,0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            flex-shrink: 0;
        }

        /* ── Right content area ── */
        .auth-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 32px 24px;
            background: linear-gradient(160deg, var(--c-purple-50) 0%, var(--surface-0) 60%);
        }

        /* Mobile-only logo */
        .auth-mobile-logo {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 28px;
        }
        .auth-mobile-logo .logo-icon-sm {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            background: var(--fill-accent);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 26px;
            margin-bottom: 10px;
            box-shadow: 0 8px 24px rgba(109, 40, 217, 0.3);
        }
        .auth-mobile-logo .logo-name-sm {
            font-size: 18px;
            font-weight: 600;
            color: var(--text-primary);
        }
        @media (min-width: 1024px) {
            .auth-mobile-logo { display: none; }
        }

        /* Card */
        .auth-card {
            width: 100%;
            max-width: 420px;
            background: var(--surface-1);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 36px 32px;
            box-shadow: 0 4px 32px rgba(0,0,0,0.06);
        }

        .auth-card-title {
            font-size: 22px;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 4px;
        }
        .auth-card-subtitle {
            font-size: 13px;
            color: var(--text-secondary);
            margin-bottom: 28px;
        }

        /* ── Auth form field overrides ── */
        .auth-card .form-label {
            font-size: 13px;
            font-weight: 500;
            color: var(--text-primary);
            margin-bottom: 6px;
            display: block;
        }

        /* Input wrapper with icon */
        .auth-field-wrap {
            position: relative;
            margin-top: 6px;
        }

        .auth-field-icon {
            position: absolute;
            inset-block: 0;
            left: 0;
            width: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
            color: var(--text-muted);
            font-size: 17px;
            transition: color 0.15s;
        }

        .auth-card .form-input {
            height: 44px;
            padding: 0 14px 0 44px;
            font-size: 14px;
            border-radius: 10px;
            border: 1.5px solid var(--border);
            background: var(--surface-0);
            color: var(--text-primary);
            width: 100%;
            transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
            outline: none;
        }

        .auth-card .form-input::placeholder {
            color: var(--text-muted);
            font-size: 13px;
        }

        .auth-card .form-input:hover {
            border-color: var(--c-purple-200);
        }

        .auth-card .form-input:focus {
            border-color: var(--c-purple-500);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.12);
            ring: none;
        }

        /* Lift icon color on focus — sibling trick via JS-free CSS */
        .auth-field-wrap:focus-within .auth-field-icon {
            color: var(--c-purple-500);
        }

        /* Checkbox */
        .auth-card input[type="checkbox"] {
            width: 16px;
            height: 16px;
            border-radius: 4px;
            accent-color: var(--fill-accent);
            cursor: pointer;
        }

        /* Submit button full width */
        .auth-card .btn-primary {
            width: 100%;
            height: 44px;
            font-size: 14px;
            font-weight: 500;
            border-radius: 10px;
            justify-content: center;
            letter-spacing: 0.01em;
            box-shadow: 0 4px 14px rgba(109, 40, 217, 0.25);
            transition: background 0.15s, box-shadow 0.15s, transform 0.1s;
        }

        .auth-card .btn-primary:hover {
            box-shadow: 0 6px 20px rgba(109, 40, 217, 0.35);
            transform: translateY(-1px);
        }

        .auth-card .btn-primary:active {
            transform: translateY(0);
            box-shadow: 0 2px 8px rgba(109, 40, 217, 0.2);
        }
    </style>
</head>
<body class="font-sans antialiased">
    <div class="auth-shell">

        {{-- Left decorative panel (desktop only) --}}
        <aside class="auth-panel" aria-hidden="true">
            <div class="auth-panel-logo">
                <div class="logo-icon"><i class="ti ti-wash"></i></div>
                <span class="logo-name">{{ config('app.name', 'LaundryOS') }}</span>
            </div>

            <div class="auth-panel-body">
                <h2>Kelola laundry lebih cerdas</h2>
                <p>Satu platform untuk kasir, staf produksi, dan owner agar semua operasi berjalan mulus setiap hari.</p>
            </div>

            <div class="auth-features">
                <div class="auth-feature-item">
                    <span class="feat-icon"><i class="ti ti-receipt"></i></span>
                    POS & pencatatan pesanan otomatis
                </div>
                <div class="auth-feature-item">
                    <span class="feat-icon"><i class="ti ti-box"></i></span>
                    Manajemen inventaris & stok real-time
                </div>
                <div class="auth-feature-item">
                    <span class="feat-icon"><i class="ti ti-chart-bar"></i></span>
                    Laporan pendapatan & audit trail
                </div>
            </div>
        </aside>

        {{-- Right content --}}
        <main class="auth-content">
            {{-- Mobile logo --}}
            <div class="auth-mobile-logo">
                <div class="logo-icon-sm"><i class="ti ti-wash"></i></div>
                <span class="logo-name-sm">{{ config('app.name', 'LaundryOS') }}</span>
            </div>

            <div class="auth-card">
                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>
