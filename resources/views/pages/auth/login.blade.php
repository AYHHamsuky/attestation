<x-layouts::auth.simple :title="__('Login')">
    <style>
        .logo-container {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo-image {
            display: block;
            width: min(240px, 100%);
            height: auto;
            margin: 0 auto;
        }
        .form-header {
            margin-bottom: 30px;
            text-align: center;
        }

        .form-header h1 {
            font-size: 26px;
            color: #1a202c;
            margin-bottom: 8px;
            font-weight: 700;
        }

        .form-header p {
            font-size: 14px;
            color: #718096;
            line-height: 1.5;
        }

        .info-box {
            background: linear-gradient(135deg, #ecfdf5, #d1fae5);
            border-left: 4px solid #059669;
            padding: 16px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .info-box-title {
            font-size: 14px;
            font-weight: 600;
            color: #065f46;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-box p {
            font-size: 13px;
            color: #047857;
            line-height: 1.5;
        }

        .info-box ul {
            margin-top: 8px;
            list-style: none;
        }

        .info-box li {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #047857;
            margin-bottom: 4px;
        }

        .info-box .check-icon {
            color: #10b981;
            font-weight: bold;
        }

        .error-box {
            background: #fef2f2;
            border-left: 4px solid #ef4444;
            padding: 16px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .error-box-title {
            font-size: 14px;
            font-weight: 600;
            color: #dc2626;
            margin-bottom: 6px;
        }

        .error-box p {
            font-size: 13px;
            color: #b91c1c;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .form-input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #f9fafb;
            color: #1f2937;
        }

        .form-input:focus {
            outline: none;
            border-color: #10b981;
            background: white;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
        }

        .form-input::placeholder {
            color: #9ca3af;
        }

        .password-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .forgot-link {
            font-size: 12px;
            color: #059669;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        .forgot-link:hover {
            color: #047857;
            text-decoration: underline;
        }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }

        .remember-checkbox {
            width: 18px;
            height: 18px;
            accent-color: #059669;
            cursor: pointer;
        }

        .remember-label {
            font-size: 14px;
            color: #4b5563;
            cursor: pointer;
        }

        .submit-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(16, 185, 129, 0.4);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .submit-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 25px 0;
        }

        .divider-line {
            flex: 1;
            height: 1px;
            background: #e5e7eb;
        }

        .divider-text {
            padding: 0 16px;
            font-size: 13px;
            color: #9ca3af;
        }

        .register-btn {
            width: 100%;
            padding: 12px;
            background: white;
            color: #059669;
            border: 2px solid #10b981;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .register-btn:hover {
            background: #ecfdf5;
            border-color: #059669;
        }

        .form-footer {
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
        }

        .form-footer p {
            font-size: 12px;
            color: #9ca3af;
            line-height: 1.6;
        }

        /* Status message */
        .status-box {
            background: #ecfdf5;
            border-left: 4px solid #10b981;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .status-box p {
            font-size: 13px;
            color: #065f46;
        }
    </style>

    <!-- Logo -->
    <div class="logo-container">
        <img src="{{ asset('images/kaduna-electric-logo.png') }}" alt="Kaduna Electric logo" class="logo-image">
    </div>

    <div class="form-header">
        <h1>{{ __('Welcome Back') }}</h1>
        <p>{{ __('Sign in to access the Attestation Management System') }}</p>
    </div>

    <!-- Info Box -->
    <div class="info-box">
        <div class="info-box-title">
            <span>&#x1F512;</span>
            {{ __('Webmail Authentication') }}
        </div>
        <p>{{ __('Use your official Kaduna Electric cPanel webmail email and password to login. Only approved application users can sign in.') }}</p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="status-box">
            <p>{{ session('status') }}</p>
        </div>
    @endif

    <!-- Error Messages -->
    @if ($errors->any())
        <div class="error-box">
            <div class="error-box-title">&#x274C; {{ __('Login Failed') }}</div>
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Login Form -->
    <form method="POST" action="{{ route('login.store') }}" id="loginForm">
        @csrf

        <!-- Email Field -->
        <div class="form-group">
            <label class="form-label" for="email">{{ __('Email Address') }}</label>
            <input
                type="email"
                id="email"
                name="email"
                class="form-input"
                placeholder="yourname@kadunaelectric.com"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="email"
            >
        </div>

        <!-- Password Field -->
        <div class="form-group">
            <div class="password-header">
                <label class="form-label" for="password" style="margin-bottom: 0;">{{ __('Password') }}</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-link">{{ __('Forgot password?') }}</a>
                @endif
            </div>
            <input
                type="password"
                id="password"
                name="password"
                class="form-input"
                placeholder="{{ __('Enter your password') }}"
                required
                autocomplete="current-password"
            >
        </div>

        <!-- Remember Me -->
        <div class="remember-row">
            <input
                type="checkbox"
                id="remember"
                name="remember"
                class="remember-checkbox"
                {{ old('remember') ? 'checked' : '' }}
            >
            <label for="remember" class="remember-label">{{ __('Remember me') }}</label>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="submit-btn" id="submitBtn" data-test="login-button">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
            </svg>
            <span id="btnText">{{ __('Sign In') }}</span>
        </button>
    </form>

    <!-- Footer -->
    <div class="form-footer">
        <p>{{ __('Use your official Kaduna Electric webmail credentials to sign in.') }}</p>
        <p style="margin-top: 8px;">{{ __('If your email is valid but access is denied, contact IT Support to enable your app account.') }}</p>
        <p style="margin-top: 8px;">{{ __('Need help? Contact IT Support') }}</p>
    </div>
</x-layouts::auth.simple>



