<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Account — RevTrack</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,900&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background-color: #111111;
            color: #ffffff;
            font-family: 'Figtree', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── Nav ── */
        .nav {
            border-bottom: 1px solid #2a2a2a;
            padding: 1rem 1.5rem;
        }
        .nav-inner {
            max-width: 1280px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .logo {
            font-weight: 900;
            font-size: 1.1rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            text-decoration: none;
            color: #fff;
        }
        .logo span { color: #E8500A; }

        /* ── Main layout ── */
        .page-wrap {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 1.5rem;
            position: relative;
            overflow: hidden;
        }

        .page-wrap::before {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(232,80,10,0.12) 0%, transparent 70%);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            pointer-events: none;
        }

        /* ── Card ── */
        .card {
            position: relative;
            background-color: #161616;
            border: 1px solid #2a2a2a;
            border-radius: 16px;
            padding: 2.5rem 2rem;
            width: 100%;
            max-width: 440px;
        }

        .card-badge {
            display: inline-block;
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            background-color: #2a1500;
            color: #E8500A;
            border: 1px solid rgba(232,80,10,0.2);
            margin-bottom: 1.25rem;
        }

        .card-title {
            font-size: 1.75rem;
            font-weight: 900;
            letter-spacing: -0.02em;
            line-height: 1.2;
            margin-bottom: 0.5rem;
        }
        .card-title span { color: #E8500A; }

        .card-sub {
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 2rem;
        }

        /* ── Form ── */
        .field { margin-bottom: 1.25rem; }

        label {
            display: block;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #888;
            margin-bottom: 0.5rem;
        }

        input[type="email"],
        input[type="password"],
        input[type="text"] {
            width: 100%;
            background-color: #1c1c1c;
            border: 1px solid #2e2e2e;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            color: #fff;
            font-family: 'Figtree', sans-serif;
            font-size: 0.9rem;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        input[type="email"]:focus,
        input[type="password"]:focus,
        input[type="text"]:focus {
            border-color: #E8500A;
            box-shadow: 0 0 0 3px rgba(232,80,10,0.15);
        }
        input::placeholder { color: #444; }

        /* Validation errors */
        .field-error {
            font-size: 0.75rem;
            color: #f87171;
            margin-top: 0.4rem;
        }

        /* Password hint */
        .field-hint {
            font-size: 0.72rem;
            color: #444;
            margin-top: 0.4rem;
        }

        /* ── Buttons ── */
        .btn-primary {
            display: block;
            width: 100%;
            background-color: #E8500A;
            color: #fff;
            font-family: 'Figtree', sans-serif;
            font-weight: 700;
            font-size: 0.875rem;
            letter-spacing: 0.04em;
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: opacity 0.2s, transform 0.1s;
        }
        .btn-primary:hover { opacity: 0.9; }
        .btn-primary:active { transform: scale(0.99); }

        /* ── Action row ── */
        .action-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            margin-top: 1.25rem;
        }

        .action-row-text {
            font-size: 0.8rem;
            color: #555;
        }

        .link-accent {
            font-size: 0.8rem;
            font-weight: 600;
            color: #E8500A;
            text-decoration: none;
            transition: opacity 0.2s;
        }
        .link-accent:hover { opacity: 0.8; }

        /* ── Perks strip ── */
        .perks {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 2rem;
        }
        .perk {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.7rem;
            color: #555;
            background-color: #1a1a1a;
            border: 1px solid #252525;
            border-radius: 999px;
            padding: 0.3rem 0.75rem;
        }
        .perk-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background-color: #E8500A;
            flex-shrink: 0;
        }

        /* ── Footer ── */
        footer {
            border-top: 1px solid #1f1f1f;
            padding: 1.5rem;
        }
        .footer-inner {
            max-width: 1280px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .footer-logo {
            font-weight: 900;
            font-size: 0.75rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
        }
        .footer-logo span { color: #E8500A; }
        .footer-copy { font-size: 0.7rem; color: #333; }
    </style>
</head>
<body>

    {{-- Nav --}}
    <nav class="nav">
        <div class="nav-inner">
            <a href="/" class="logo"><span>Rev</span>Track</a>
        </div>
    </nav>

    {{-- Page --}}
    <main class="page-wrap">
        <div class="card">

            <span class="card-badge">Free Account</span>
            <h1 class="card-title">Join<br><span>RevTrack</span></h1>
            <p class="card-sub">Create your free account and keep your fleet in check.</p>

            {{-- Perks --}}
            <div class="perks">
                <div class="perk"><span class="perk-dot"></span>Unlimited Vehicles</div>
                <div class="perk"><span class="perk-dot"></span>Service History</div>
                <div class="perk"><span class="perk-dot"></span>Due Alerts</div>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                {{-- Name --}}
                <div class="field">
                    <label for="name">Full Name</label>
                    <input id="name" type="text" name="name"
                           value="{{ old('name') }}"
                           placeholder="John Dela Cruz"
                           required autofocus autocomplete="name" />
                    @error('name')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="field">
                    <label for="email">Email Address</label>
                    <input id="email" type="email" name="email"
                           value="{{ old('email') }}"
                           placeholder="you@example.com"
                           required autocomplete="username" />
                    @error('email')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password"
                           placeholder="••••••••"
                           required autocomplete="new-password" />
                    <p class="field-hint">At least 8 characters.</p>
                    @error('password')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Confirm Password --}}
                <div class="field">
                    <label for="password_confirmation">Confirm Password</label>
                    <input id="password_confirmation" type="password"
                           name="password_confirmation"
                           placeholder="••••••••"
                           required autocomplete="new-password" />
                    @error('password_confirmation')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-primary">Create Free Account →</button>

                <div class="action-row">
                    <span class="action-row-text">Already have an account?</span>
                    <a href="{{ route('login') }}" class="link-accent">Log in →</a>
                </div>

            </form>
        </div>
    </main>

    {{-- Footer --}}
    <footer>
        <div class="footer-inner">
            <span class="footer-logo"><span>Rev</span>Track</span>
            <p class="footer-copy">© {{ date('Y') }} RevTrack. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>