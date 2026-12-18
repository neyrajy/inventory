<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Sign In | SmartStock AI</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        :root {
            --navy: #101b32;
            --navy-light: #1b2944;
            --blue: #3478f6;
            --blue-dark: #2465df;
            --text: #17243b;
            --muted: #8490a4;
            --border: #e9edf4;
            --background: #f5f7fb;
            --green: #16a36a;
            --red: #df5b65;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'DM Sans', sans-serif;
            background: var(--background);
            color: var(--text);
        }

        button,
        input {
            font: inherit;
        }

        a {
            text-decoration: none;
        }

        .login-wrapper {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* LEFT PANEL */

        .login-brand-panel {
            background: var(--navy);
            color: white;
            padding: 45px 9%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .login-brand-panel::before {
            content: "";
            position: absolute;
            width: 420px;
            height: 420px;
            border: 1px solid rgba(255, 255, 255, .05);
            border-radius: 50%;
            top: 20%;
            right: -200px;
        }

        .login-brand-panel::after {
            content: "";
            position: absolute;
            width: 320px;
            height: 320px;
            border: 1px solid rgba(255, 255, 255, .05);
            border-radius: 50%;
            bottom: -140px;
            left: -100px;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 13px;
            position: relative;
            z-index: 2;
        }

        .brand-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: linear-gradient(145deg, #478cff, #245bd0);
            display: grid;
            place-items: center;
            font-size: 24px;
            font-weight: 800;
            font-family: Manrope, sans-serif;
            box-shadow: 0 7px 20px rgba(52, 120, 246, .3);
        }

        .brand-name {
            font-family: Manrope, sans-serif;
            font-size: 19px;
            font-weight: 800;
            letter-spacing: -.6px;
        }

        .brand-name span {
            color: #71a5ff;
        }

        .brand-caption {
            color: #94a5c1;
            font-size: 9px;
            letter-spacing: 1.6px;
            margin-top: 4px;
            text-transform: uppercase;
        }

        .brand-content {
            position: relative;
            z-index: 2;
            max-width: 540px;
            margin: 60px 0;
        }

        .brand-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 13px;
            border: 1px solid rgba(113, 165, 255, .25);
            background: rgba(52, 120, 246, .12);
            border-radius: 30px;
            color: #a9c8ff;
            font-size: 10px;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .brand-tag i {
            color: #66a0ff;
        }

        .brand-content h1 {
            font-family: Manrope, sans-serif;
            font-size: clamp(30px, 3.5vw, 47px);
            line-height: 1.2;
            letter-spacing: -1.8px;
            margin: 0 0 18px;
        }

        .brand-content h1 span {
            color: #71a5ff;
        }

        .brand-description {
            color: #a7b7d0;
            font-size: 13px;
            line-height: 1.9;
            max-width: 450px;
        }

        .feature-list {
            margin-top: 35px;
            display: grid;
            gap: 19px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #d6e1f1;
            font-size: 12px;
            font-weight: 600;
        }

        .feature-icon {
            width: 35px;
            height: 35px;
            display: grid;
            place-items: center;
            background: rgba(255, 255, 255, .07);
            color: #79aaff;
            border-radius: 10px;
        }

        .brand-footer {
            position: relative;
            z-index: 2;
            color: #7588a5;
            font-size: 10px;
        }

        /* RIGHT PANEL */

        .login-form-panel {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 45px 25px;
            position: relative;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
        }

        .mobile-brand {
            display: none;
        }

        .welcome-text {
            margin-bottom: 33px;
        }

        .welcome-text h2 {
            font-family: Manrope, sans-serif;
            font-size: 29px;
            font-weight: 800;
            letter-spacing: -1px;
            margin: 0 0 9px;
        }

        .welcome-text p {
            color: var(--muted);
            font-size: 12px;
            margin: 0;
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 21px;
        }

        .form-label {
            display: block;
            color: #536078;
            font-size: 11px;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #9aa6b8;
            font-size: 14px;
        }

        .form-control {
            width: 100%;
            height: 49px;
            padding: 0 45px;
            background: white;
            border: 1px solid #dfe5ee;
            border-radius: 10px;
            outline: none;
            color: var(--text);
            font-size: 12px;
            transition: .2s;
        }

        .form-control::placeholder {
            color: #aab3c1;
        }

        .form-control:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(52, 120, 246, .1);
        }

        .password-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #98a4b6;
            border: none;
            background: transparent;
            cursor: pointer;
            padding: 5px;
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 4px 0 25px;
            gap: 10px;
        }

        .remember-option {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #647188;
            font-size: 11px;
            cursor: pointer;
        }

        .remember-option input {
            accent-color: var(--blue);
            width: 15px;
            height: 15px;
            cursor: pointer;
        }

        .forgot-link {
            color: var(--blue);
            font-size: 11px;
            font-weight: 700;
        }

        .forgot-link:hover {
            color: var(--blue-dark);
            text-decoration: underline;
        }

        .login-button {
            width: 100%;
            height: 49px;
            border: none;
            border-radius: 10px;
            background: var(--blue);
            color: white;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 6px 15px rgba(52, 120, 246, .2);
            transition: .2s;
        }

        .login-button:hover {
            background: var(--blue-dark);
            transform: translateY(-1px);
        }

        .login-button i {
            margin-left: 8px;
        }

        .security-note {
            margin-top: 25px;
            padding: 13px;
            border: 1px solid var(--border);
            background: #fbfcfe;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .security-note i {
            color: var(--green);
            font-size: 17px;
        }

        .security-note strong {
            display: block;
            font-size: 10px;
            margin-bottom: 3px;
        }

        .security-note span {
            display: block;
            color: var(--muted);
            font-size: 9px;
        }

        .login-footer {
            text-align: center;
            margin-top: 38px;
            color: #9aa5b5;
            font-size: 10px;
            line-height: 1.8;
        }

        .login-alert {
            padding: 12px 14px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 11px;
            line-height: 1.6;
        }

        .login-alert.error {
            color: #b83c48;
            background: #fff0f1;
            border: 1px solid #f5d4d8;
        }

        .login-alert.success {
            color: #14784f;
            background: #eaf8f1;
            border: 1px solid #cceedd;
        }

        @media(max-width: 850px) {
            .login-wrapper {
                grid-template-columns: 42% 58%;
            }

            .login-brand-panel {
                padding: 35px 8%;
            }

            .brand-content h1 {
                font-size: 33px;
            }
        }

        @media(max-width: 650px) {
            .login-wrapper {
                grid-template-columns: 1fr;
            }

            .login-brand-panel {
                display: none;
            }

            .login-form-panel {
                min-height: 100vh;
                padding: 35px 23px;
            }

            .login-card {
                max-width: 430px;
            }

            .mobile-brand {
                display: flex;
                align-items: center;
                gap: 11px;
                margin-bottom: 48px;
            }

            .mobile-brand .brand-icon {
                width: 42px;
                height: 42px;
            }

            .welcome-text h2 {
                font-size: 26px;
            }

            .login-footer {
                margin-top: 35px;
            }
        }
    </style>
</head>

<body>
4621 1176 6939 2195 5981
    <div class="login-wrapper">

        <!-- LEFT BRANDING PANEL -->

        <section class="login-brand-panel">

            <a href="{{ url('/') }}" class="brand-logo">
                <div class="brand-icon">S</div>

                <div>
                    <div class="brand-name">
                        SmartStock <span>AI</span>
                    </div>
                    <div class="brand-caption">
                        Intelligent Inventory
                    </div>
                </div>
            </a>

            <div class="brand-content">

                <div class="brand-tag">
                    <i class="fa-solid fa-sparkles"></i>
                    Intelligent School Management
                </div>

                <h1>
                    Smarter inventory.<br>
                    <span>Better schools.</span>
                </h1>

                <p class="brand-description">
                    Take control of your school's resources with
                    intelligent inventory tracking, automated stock
                    management and AI-powered operational insights.
                </p>

                <div class="feature-list">

                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fa-solid fa-boxes-stacked"></i>
                        </div>
                        Real-time inventory tracking
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fa-solid fa-brain"></i>
                        </div>
                        AI-powered stock predictions
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fa-solid fa-chart-line"></i>
                        </div>
                        Intelligent reports and analytics
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fa-solid fa-school"></i>
                        </div>
                        Multi-school inventory management
                    </div>

                </div>

            </div>

            <div class="brand-footer">
                © {{ date('Y') }} SmartStock AI. All rights reserved.
            </div>

        </section>


        <!-- LOGIN FORM PANEL -->

        <section class="login-form-panel">

            <div class="login-card">

                <!-- Mobile branding -->

                <div class="mobile-brand">
                    <div class="brand-icon" style="background:var(--blue);color:white;">
                        S
                    </div>

                    <div>
                        <div class="brand-name">
                            SmartStock <span>AI</span>
                        </div>
                        <div class="brand-caption" style="color:var(--muted)">
                            Intelligent Inventory
                        </div>
                    </div>
                </div>


                <!-- Welcome -->

                <div class="welcome-text">
                    <h2>Welcome back!</h2>
                    <p>
                        Sign in to access your inventory workspace
                        and manage your school's resources.
                    </p>
                </div>


                <!-- Session messages -->

                @if (session('status'))
                    <div class="login-alert success">
                        <i class="fa-solid fa-circle-check"></i>
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="login-alert error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        {{ $errors->first() }}
                    </div>
                @endif


                <!-- Login Form -->

                <form method="POST" action="{{ route('login') }}">

                    @csrf

                    <!-- Email -->

                    <div class="form-group">

                        <label class="form-label" for="email">
                            Email address
                        </label>

                        <div class="input-wrapper">

                            <i class="fa-regular fa-envelope input-icon"></i>

                            <input type="email" id="email" name="email" class="form-control"
                                placeholder="Enter your email address" value="{{ old('email') }}"
                                autocomplete="username" required autofocus>

                        </div>

                    </div>


                    <!-- Password -->

                    <div class="form-group">

                        <label class="form-label" for="password">
                            Password
                        </label>

                        <div class="input-wrapper">

                            <i class="fa-solid fa-lock input-icon"></i>

                            <input type="password" id="password" name="password" class="form-control"
                                placeholder="Enter your password" autocomplete="current-password" required>

                            <button type="button" class="password-toggle" id="togglePassword"
                                aria-label="Show password">
                                <i class="fa-regular fa-eye"></i>
                            </button>

                        </div>

                    </div>


                    <!-- Remember / Forgot password -->

                    <div class="form-options">

                        <label class="remember-option">
                            <input type="checkbox" name="remember" value="1">
                            Remember me
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forgot-link">
                                Forgot password?
                            </a>
                        @endif

                    </div>


                    <!-- Submit -->

                    <button type="submit" class="login-button">
                        Sign in to workspace
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>


                    <div style="text-align:center; margin-top:25px; font-size:11px; color:#8490a4;">

                        Don't have an account?

                        <a href="{{ route('register.account') }}"
                            style="color:#3478f6; font-weight:800; text-decoration:none; margin-left:4px;">

                            Create an account

                        </a>

                    </div>


                </form>


                <!-- Security information -->

                <div class="security-note">

                    <i class="fa-solid fa-shield-halved"></i>

                    <div>
                        <strong>Secure workspace access</strong>
                        <span>
                            Your school inventory data is protected.
                        </span>
                    </div>

                </div>


                <div class="login-footer">
                    SmartStock AI · Intelligent Inventory Management
                    <br>
                    © {{ date('Y') }} All rights reserved.
                </div>

            </div>

        </section>

    </div>


    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        togglePassword.addEventListener('click', function() {

            const isPassword = passwordInput.type === 'password';

            passwordInput.type = isPassword ? 'text' : 'password';

            this.innerHTML = isPassword ?
                '<i class="fa-regular fa-eye-slash"></i>' :
                '<i class="fa-regular fa-eye"></i>';

            this.setAttribute(
                'aria-label',
                isPassword ? 'Hide password' : 'Show password'
            );

        });
    </script>

</body>

</html>
