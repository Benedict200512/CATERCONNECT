@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&family=Playfair+Display:ital,wght@1,700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    :root {
        --primary-orange: #FF7A00;
        --orange-light: #ff9f2f;
        --deep-charcoal: #1a1a1a;
        --charcoal-light: #2c2c2c;
        --pure-white: #ffffff;
        --ui-accent: #f8f9fa;
        --light-gray: #f5f5f5;
        --error-red: #e74c3c;
        --success-green: #27ae60;
        --border-gray: #e0e0e0;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    html, body {
        width: 100%;
        overflow-x: hidden;
    }

    #app, main {
        padding: 0 !important;
        margin: 0 !important;
        width: 100%;
    }

    body {
        font-family: 'Inter', sans-serif;
    }

    /* ===== ANIMATIONS (Removed floating effects) ===== */
    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes fadeInStagger {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes checkmark {
        0% {
            transform: scale(0);
        }
        50% {
            transform: scale(1.2);
        }
        100% {
            transform: scale(1);
        }
    }

    /* ===== BACKGROUND ===== */
    .register-page-wrapper {
        background: linear-gradient(135deg, var(--deep-charcoal) 0%, var(--charcoal-light) 100%);
        min-height: 100vh;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 30px 20px;
        position: relative;
        overflow: hidden;
    }

    .register-page-wrapper::before {
        content: '';
        position: absolute;
        width: 200%;
        height: 200%;
        top: -50%;
        left: -50%;
        background: 
            radial-gradient(circle at 20% 50%, rgba(255, 122, 0, 0.1) 0%, transparent 50%),
            radial-gradient(circle at 80% 80%, rgba(255, 159, 47, 0.08) 0%, transparent 50%);
        pointer-events: none;
    }



    /* ===== REGISTER CONTAINER ===== */
    .register-container {
        width: 100%;
        max-width: 950px;
        background: var(--pure-white);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
        animation: slideInUp 0.6s ease-out;
        position: relative;
        z-index: 1;
    }

    .register-wrapper {
        display: grid;
        grid-template-columns: 1fr 1.1fr;
        min-height: auto;
    }

    /* ===== LEFT SIDE: IMAGE + TAGLINE ===== */
    .register-image-section {
        background: linear-gradient(135deg, var(--primary-orange) 0%, var(--orange-light) 100%);
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 45px;
        color: white;
        min-height: 520px;
    }

    .register-image-section::before {
        content: '';
        position: absolute;
        inset: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 600"><defs><pattern id="dots" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse"><circle cx="20" cy="20" r="2" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="1200" height="600" fill="url(%23dots)"/></svg>');
        pointer-events: none;
        animation: slideInLeft 0.6s ease-out;
    }

    .register-image-section::after {
        content: '';
        position: absolute;
        width: 250px;
        height: 250px;
        top: -30px;
        right: -60px;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200"><circle cx="100" cy="100" r="90" fill="rgba(255,255,255,0.08)"/><text x="100" y="110" font-size="80" text-anchor="middle">🎉</text></svg>');
        background-size: contain;
        background-repeat: no-repeat;
        opacity: 0.15;
        pointer-events: none;
    }

    .register-tagline-content {
        position: relative;
        z-index: 2;
        animation: slideInLeft 0.8s ease-out;
    }

    .register-tagline-icon {
        font-size: 3rem;
        margin-bottom: 16px;
        display: inline-block;
    }

    .register-tagline-title {
        font-family: 'Montserrat', sans-serif;
        font-size: 2.2rem;
        font-weight: 900;
        line-height: 1.2;
        margin-bottom: 14px;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .register-tagline-text {
        font-size: 0.95rem;
        opacity: 0.95;
        line-height: 1.6;
        margin-bottom: 28px;
        font-weight: 400;
    }

    /* Features list */
    .register-features {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .register-feature {
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 600;
        font-size: 0.9rem;
        animation: fadeInStagger 0.6s ease-out backwards;
    }

    .register-feature:nth-child(1) { animation-delay: 0.2s; }
    .register-feature:nth-child(2) { animation-delay: 0.3s; }
    .register-feature:nth-child(3) { animation-delay: 0.4s; }

    .register-feature i {
        font-size: 1.2rem;
        color: white;
        flex-shrink: 0;
    }

    /* ===== RIGHT SIDE: FORM ===== */
    .register-form-section {
        padding: 40px 45px;
        display: flex;
        flex-direction: column;
        background: var(--pure-white);
        animation: slideInUp 0.6s ease-out 0.1s backwards;
        min-height: 520px;
        justify-content: flex-start;
    }

    .register-form-header {
        margin-bottom: 25px;
        animation: slideInUp 0.6s ease-out 0.2s backwards;
    }

    .register-form-title {
        font-family: 'Montserrat', sans-serif;
        font-size: 2rem;
        font-weight: 900;
        color: var(--deep-charcoal);
        margin-bottom: 6px;
        letter-spacing: -0.5px;
    }

    .register-form-title-accent {
        color: var(--primary-orange);
        background: linear-gradient(135deg, var(--primary-orange), var(--orange-light));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .register-form-subtitle {
        font-size: 0.85rem;
        color: #888;
        font-weight: 400;
    }

    /* ===== ERROR ALERT ===== */
    .alert-error {
        display: flex;
        gap: 12px;
        padding: 12px 16px;
        background: #fef2f2;
        border-left: 4px solid var(--error-red);
        border-radius: 10px;
        margin-bottom: 20px;
        animation: slideInUp 0.4s ease-out;
    }

    .alert-error i {
        color: var(--error-red);
        font-size: 1rem;
        flex-shrink: 0;
    }

    .alert-error-content {
        flex: 1;
    }

    .alert-error-message {
        font-size: 0.8rem;
        color: #c5453f;
        list-style: none;
        padding: 2px 0;
    }

    .alert-error-message:first-child {
        font-weight: 700;
        color: var(--error-red);
        margin-bottom: 4px;
    }

    /* ===== FORM ELEMENTS ===== */
    .form-group {
        margin-bottom: 18px;
        animation: fadeInStagger 0.6s ease-out backwards;
    }

    .form-group:nth-child(1) { animation-delay: 0.3s; }
    .form-group:nth-child(2) { animation-delay: 0.4s; }
    .form-group:nth-child(3) { animation-delay: 0.5s; }
    .form-group:nth-child(4) { animation-delay: 0.6s; }

    .form-label {
        display: block;
        font-family: 'Montserrat', sans-serif;
        font-size: 0.68rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 8px;
        color: var(--deep-charcoal);
    }

    .form-input-wrapper {
        position: relative;
    }

    .form-control-custom {
        width: 100%;
        background: var(--light-gray);
        border: 2px solid transparent;
        border-radius: 12px;
        padding: 13px 16px;
        font-size: 0.95rem;
        transition: all 0.3s ease-out;
        font-family: 'Inter', sans-serif;
        color: var(--deep-charcoal);
    }

    .form-control-custom::placeholder {
        color: #bbb;
    }

    .form-control-custom:focus {
        outline: none;
        background: var(--pure-white);
        border-color: var(--primary-orange);
        box-shadow: 0 6px 20px rgba(255, 122, 0, 0.12);
        transform: translateY(-1px);
    }

    .form-control-custom.error {
        border-color: var(--error-red);
        background: #fff5f5;
    }

    .form-control-custom.success {
        border-color: var(--success-green);
        background: #f0fdf4;
    }

    /* Password strength indicator */
    .password-strength {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 6px;
        font-size: 0.7rem;
        font-weight: 600;
    }

    .strength-bars {
        display: flex;
        gap: 3px;
    }

    .strength-bar {
        width: 6px;
        height: 3px;
        background: #e0e0e0;
        border-radius: 2px;
        transition: background 0.3s;
    }

    .strength-bar.weak { background: var(--error-red); }
    .strength-bar.medium { background: #f39c12; }
    .strength-bar.strong { background: var(--success-green); }

    .password-toggle-btn {
        position: absolute;
        right: 16px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #999;
        cursor: pointer;
        font-size: 1rem;
        transition: color 0.3s;
        padding: 4px;
    }

    .password-toggle-btn:hover {
        color: var(--primary-orange);
    }

    /* Password match indicator */
    .password-match-indicator {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-top: 6px;
        font-size: 0.7rem;
        font-weight: 600;
    }

    .match-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        font-size: 0.55rem;
    }

    .match-icon.match {
        background: var(--success-green);
        color: white;
        animation: checkmark 0.3s ease-out;
    }

    .match-icon.no-match {
        background: var(--error-red);
        color: white;
    }

    /* ===== BUTTONS ===== */
    .btn-register {
        width: 100%;
        background: linear-gradient(135deg, var(--primary-orange), var(--orange-light));
        color: white;
        border: none;
        border-radius: 12px;
        padding: 14px;
        font-size: 0.95rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        cursor: pointer;
        margin-top: 20px;
        transition: all 0.3s ease-out;
        font-family: 'Montserrat', sans-serif;
        box-shadow: 0 8px 25px rgba(255, 122, 0, 0.25);
        position: relative;
        overflow: hidden;
        animation: fadeInStagger 0.6s ease-out 0.7s backwards;
    }

    .btn-register::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .btn-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 35px rgba(255, 122, 0, 0.35);
    }

    .btn-register:hover::before {
        left: 100%;
    }

    .btn-register:active {
        transform: translateY(-1px);
    }

    .btn-register.loading {
        opacity: 0.8;
        cursor: not-allowed;
    }

    .btn-register.loading::after {
        content: '';
        position: absolute;
        width: 14px;
        height: 14px;
        top: 50%;
        right: 18px;
        margin-top: -7px;
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-top: 2px solid white;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    /* ===== SECURITY BADGE ===== */
    .security-badge {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        font-size: 0.75rem;
        color: var(--success-green);
        font-weight: 600;
        margin-top: 16px;
        padding: 10px;
        background: #f0fdf4;
        border-radius: 10px;
        border: 1px solid rgba(39, 174, 96, 0.2);
        animation: fadeInStagger 0.6s ease-out 0.8s backwards;
    }

    .security-badge i {
        font-size: 0.9rem;
    }

    /* ===== LOGIN REDIRECT ===== */
    .login-redirect-section {
        text-align: center;
        margin-top: auto;
        padding-top: 20px;
        border-top: 1px solid var(--border-gray);
        animation: fadeInStagger 0.6s ease-out 0.9s backwards;
    }

    .login-redirect-text {
        font-size: 0.85rem;
        color: #666;
        margin-bottom: 6px;
    }

    .login-link {
        color: var(--primary-orange);
        text-decoration: none;
        font-weight: 700;
        transition: all 0.3s;
        position: relative;
        font-size: 0.9rem;
    }

    .login-link::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 0;
        height: 2px;
        background: var(--primary-orange);
        transition: width 0.3s;
    }

    .login-link:hover::after {
        width: 100%;
    }

    /* ===== FOOTER LINKS ===== */
    .footer-links {
        display: flex;
        justify-content: center;
        gap: 20px;
        padding: 14px;
        border-top: 1px solid var(--border-gray);
        background: var(--light-gray);
        font-size: 0.75rem;
        color: #999;
    }

    .footer-links a {
        color: #666;
        text-decoration: none;
        transition: color 0.3s;
    }

    .footer-links a:hover {
        color: var(--primary-orange);
    }

    .footer-copyright {
        text-align: center;
        font-size: 0.7rem;
        color: #bbb;
    }

    /* ===== RESPONSIVE DESIGN ===== */
    @media (max-width: 1024px) {
        .register-wrapper {
            grid-template-columns: 1fr;
        }

        .register-image-section {
            display: none;
        }

        .register-container {
            max-width: 480px;
        }

        .register-form-section {
            padding: 35px 32px;
            min-height: auto;
        }
    }

    @media (max-width: 768px) {
        .register-page-wrapper {
            padding: 20px 16px;
        }

        .register-form-section {
            padding: 32px 22px;
        }

        .register-form-title {
            font-size: 1.8rem;
        }
    }

    @media (max-width: 480px) {
        .register-form-title {
            font-size: 1.6rem;
        }

        .register-form-section {
            padding: 24px 18px;
        }

        .form-label {
            font-size: 0.6rem;
        }

        .btn-register {
            padding: 12px;
            font-size: 0.85rem;
        }
    }
</style>

<div class="register-page-wrapper">
    <div class="register-container">
        <div class="register-wrapper">
            <!-- LEFT SIDE: Orange Panel with Features -->
            <div class="register-image-section">
                <div class="register-tagline-content">
                    <i class="bi bi-person-plus-fill register-tagline-icon"></i>
                    <h2 class="register-tagline-title">Join<br>CaterConnect</h2>
                    <p class="register-tagline-text">Start your Cebuano event journey. Access the best local caterers and manage your bookings in one place.</p>
                    
                    <div class="register-features">
                        <div class="register-feature">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Customized Event Packages</span>
                        </div>
                        <div class="register-feature">
                            <i class="bi bi-star-fill"></i>
                            <span>Exclusive Discounts for Members</span>
                        </div>
                        <div class="register-feature">
                            <i class="bi bi-lightning-fill"></i>
                            <span>Instant Confirmation</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT SIDE: Registration Form -->
            <div class="register-form-section">
                <div class="register-form-header">
                    <h1 class="register-form-title">Create <span class="register-form-title-accent">Account</span> 🎉</h1>
                    <p class="register-form-subtitle">Join thousands of happy event planners</p>
                </div>

                <!-- Error Messages -->
                @if ($errors->any())
                    <div class="alert-error">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <div class="alert-error-content">
                            <div class="alert-error-message">Registration failed. Please check the errors below:</div>
                            @foreach ($errors->all() as $error)
                                <div class="alert-error-message">• {{ $error }}</div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Registration Form -->
                <form action="{{ url('/register') }}" method="POST" id="registerForm">
                    @csrf

                    <!-- Full Name Input -->
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <div class="form-input-wrapper">
                            <input 
                                type="text" 
                                name="name" 
                                id="nameInput"
                                class="form-control-custom @error('name') error @enderror" 
                                placeholder="Benedict Alicante" 
                                value="{{ old('name') }}" 
                                required
                                autocomplete="name"
                            >
                        </div>
                    </div>

                    <!-- Email Input -->
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <div class="form-input-wrapper">
                            <input 
                                type="email" 
                                name="email" 
                                id="emailInput"
                                class="form-control-custom @error('email') error @enderror" 
                                placeholder="adok@gmail.com" 
                                value="{{ old('email') }}" 
                                required
                                autocomplete="email"
                            >
                        </div>
                    </div>

                    <!-- Password Input with Toggle & Strength -->
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <div class="form-input-wrapper">
                            <input 
                                type="password" 
                                name="password" 
                                id="passwordInput"
                                class="form-control-custom @error('password') error @enderror" 
                                placeholder="••••••••" 
                                required
                                autocomplete="new-password"
                            >
                            <button type="button" class="password-toggle-btn" id="passwordToggle">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>

                        <!-- Password Strength Indicator -->
                        <div class="password-strength" id="passwordStrength" style="display: none;">
                            <span class="strength-bars">
                                <div class="strength-bar"></div>
                                <div class="strength-bar"></div>
                                <div class="strength-bar"></div>
                            </span>
                            <span id="strengthText"></span>
                        </div>
                    </div>

                    <!-- Confirm Password Input -->
                    <div class="form-group">
                        <label class="form-label">Confirm Password</label>
                        <div class="form-input-wrapper">
                            <input 
                                type="password" 
                                name="password_confirmation" 
                                id="confirmPasswordInput"
                                class="form-control-custom @error('password') error @enderror" 
                                placeholder="••••••••" 
                                required
                                autocomplete="new-password"
                            >
                            <button type="button" class="password-toggle-btn" id="confirmPasswordToggle">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>

                        <!-- Password Match Indicator -->
                        <div class="password-match-indicator" id="matchIndicator" style="display: none;">
                            <span class="match-icon" id="matchIcon"></span>
                            <span id="matchText"></span>
                        </div>
                    </div>

                    <!-- Create Account Button -->
                    <button type="submit" class="btn-register" id="registerBtn">
                        <i class="bi bi-person-check"></i>
                        <span id="btnText">Create Account</span>
                    </button>

                    <!-- Security Badge -->
                    <div class="security-badge">
                        <i class="bi bi-shield-check"></i>
                         SSL Encryption - Your data is safe
                    </div>
                </form>

                <!-- Login Redirect -->
                <div class="login-redirect-section">
                    <p class="login-redirect-text">Already have an account?</p>
                    <a href="{{ route('login') }}" class="login-link">Log in here</a>
                </div>
            </div>
        </div>

        <!-- Footer Links -->
        <div class="footer-links">
            <a href="#">Privacy Policy</a>
            <a href="#">Terms & Conditions</a>
            <a href="#">Help Center</a>
            <span class="footer-copyright">© 2026 CaterConnect. All rights reserved.</span>
        </div>
    </div>
</div>

<script>
    // ===== PASSWORD TOGGLE & STRENGTH INDICATOR =====
    const passwordInput = document.getElementById('passwordInput');
    const passwordToggle = document.getElementById('passwordToggle');
    const confirmPasswordInput = document.getElementById('confirmPasswordInput');
    const confirmPasswordToggle = document.getElementById('confirmPasswordToggle');
    const passwordStrength = document.getElementById('passwordStrength');
    const strengthBars = document.querySelectorAll('.strength-bar');
    const strengthText = document.getElementById('strengthText');
    const matchIndicator = document.getElementById('matchIndicator');
    const matchIcon = document.getElementById('matchIcon');
    const matchText = document.getElementById('matchText');

    // Password visibility toggle
    if (passwordToggle && passwordInput) {
        passwordToggle.addEventListener('click', function(e) {
            e.preventDefault();
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            this.innerHTML = isPassword 
                ? '<i class="bi bi-eye-slash"></i>' 
                : '<i class="bi bi-eye"></i>';
        });
    }

    if (confirmPasswordToggle && confirmPasswordInput) {
        confirmPasswordToggle.addEventListener('click', function(e) {
            e.preventDefault();
            const isPassword = confirmPasswordInput.type === 'password';
            confirmPasswordInput.type = isPassword ? 'text' : 'password';
            this.innerHTML = isPassword 
                ? '<i class="bi bi-eye-slash"></i>' 
                : '<i class="bi bi-eye"></i>';
        });
    }

    // Password strength checker
    if (passwordInput) {
        passwordInput.addEventListener('input', function(e) {
            const password = e.target.value;
            
            if (password.length === 0) {
                passwordStrength.style.display = 'none';
                return;
            }

            passwordStrength.style.display = 'flex';

            let strength = 0;
            if (password.length >= 8) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^A-Za-z0-9]/.test(password)) strength++;

            // Reset bars
            strengthBars.forEach(bar => {
                bar.classList.remove('weak', 'medium', 'strong');
            });

            if (strength < 2) {
                strengthBars[0].classList.add('weak');
                strengthText.textContent = 'Weak';
                strengthText.style.color = '#e74c3c';
            } else if (strength < 4) {
                strengthBars[0].classList.add('medium');
                strengthBars[1].classList.add('medium');
                strengthText.textContent = 'Medium';
                strengthText.style.color = '#f39c12';
            } else {
                strengthBars[0].classList.add('strong');
                strengthBars[1].classList.add('strong');
                strengthBars[2].classList.add('strong');
                strengthText.textContent = 'Strong';
                strengthText.style.color = '#27ae60';
            }

            // Check password match
            checkPasswordMatch();
        });
    }

    // Password match checker
    function checkPasswordMatch() {
        if (!confirmPasswordInput.value) {
            matchIndicator.style.display = 'none';
            return;
        }

        matchIndicator.style.display = 'flex';

        if (passwordInput.value === confirmPasswordInput.value && passwordInput.value.length > 0) {
            matchIcon.classList.remove('no-match');
            matchIcon.classList.add('match');
            matchIcon.innerHTML = '✓';
            matchText.textContent = 'Passwords match';
            matchText.style.color = '#27ae60';
            confirmPasswordInput.classList.remove('error');
            confirmPasswordInput.classList.add('success');
        } else if (confirmPasswordInput.value) {
            matchIcon.classList.remove('match');
            matchIcon.classList.add('no-match');
            matchIcon.innerHTML = '✕';
            matchText.textContent = 'Passwords do not match';
            matchText.style.color = '#e74c3c';
            confirmPasswordInput.classList.add('error');
            confirmPasswordInput.classList.remove('success');
        }
    }

    if (confirmPasswordInput) {
        confirmPasswordInput.addEventListener('input', checkPasswordMatch);
    }

    // ===== FORM SUBMISSION WITH LOADING STATE =====
    const registerForm = document.getElementById('registerForm');
    const registerBtn = document.getElementById('registerBtn');
    const btnText = document.getElementById('btnText');

    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            // Check if passwords match
            if (passwordInput.value !== confirmPasswordInput.value) {
                e.preventDefault();
                alert('❌ Passwords do not match. Please try again.');
                return;
            }

            // Check password strength
            if (passwordInput.value.length < 8) {
                e.preventDefault();
                alert('❌ Password must be at least 8 characters long.');
                return;
            }

            registerBtn.classList.add('loading');
            btnText.textContent = 'Creating Account...';
            registerBtn.disabled = true;
        });
    }

    // ===== PREVENT MULTIPLE SUBMISSIONS =====
    if (registerBtn) {
        registerBtn.addEventListener('click', function(e) {
            if (this.disabled) {
                e.preventDefault();
            }
        });
    }

    // ===== EMAIL VALIDATION =====
    const emailInput = document.getElementById('emailInput');

    function validateEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    if (emailInput) {
        emailInput.addEventListener('blur', function() {
            if (this.value && !validateEmail(this.value)) {
                this.classList.add('error');
            } else if (this.value) {
                this.classList.remove('error');
                this.classList.add('success');
            }
        });

        emailInput.addEventListener('input', function() {
            this.classList.remove('success');
        });
    }

    // ===== NAME VALIDATION =====
    const nameInput = document.getElementById('nameInput');

    if (nameInput) {
        nameInput.addEventListener('blur', function() {
            if (this.value.trim().length < 3) {
                this.classList.add('error');
            } else {
                this.classList.remove('error');
                this.classList.add('success');
            }
        });

        nameInput.addEventListener('input', function() {
            this.classList.remove('success');
        });
    }
</script>

@endsection