
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital - Login & Signup</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/><circle cx="10" cy="60" r="0.5" fill="white" opacity="0.1"/><circle cx="90" cy="40" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            pointer-events: none;
        }

        .main-title {
            position: absolute;
            top: 30px;
            left: 20px;
            font-size: 20px;
            font-weight: 700;
            color: white;
            z-index: 10;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
            letter-spacing: 0.5px;
        }

        .container {
            width: 100%;
            max-width: 420px;
            position: relative;
            z-index: 1;
        }

        .form-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            position: relative;
            margin-bottom: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 140px;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        .card-header-content {
            position: relative;
            z-index: 2;
            text-align: center;
            color: white;
        }

        .logo {
            width: 76px;
            height: 76px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .logo img {
            width: 64px;
            height: 64px;
            object-fit: cover;
            display: block;
            border-radius: 50%;
        }

        .header-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .header-subtitle {
            font-size: 14px;
            opacity: 0.9;
            font-weight: 400;
        }

        .form-content {
            padding: 40px 30px;
        }

        .form-title {
            text-align: center;
            color: #2d3748;
            margin-bottom: 35px;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .input-group {
            position: relative;
            margin-bottom: 25px;
        }

        .input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            font-size: 18px;
            z-index: 2;
            transition: color 0.3s ease;
        }

        .form-input, .select-input {
            width: 100%;
            padding: 18px 18px 18px 55px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 16px;
            background: #f8fafc;
            transition: all 0.3s ease;
            font-weight: 500;
            color: #2d3748;
        }

        .form-input:focus, .select-input:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-input:focus + .input-icon,
        .select-input:focus + .input-icon {
            color: #667eea;
        }

        .password-toggle {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #a0aec0;
            cursor: pointer;
            font-size: 18px;
            padding: 5px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .password-toggle:hover {
            color: #667eea;
            background: rgba(102, 126, 234, 0.1);
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #4a5568;
            font-weight: 500;
        }

        .checkbox {
            width: 20px;
            height: 20px;
            accent-color: #667eea;
            border-radius: 4px;
        }

        .forgot-password {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .forgot-password:hover {
            color: #5a67d8;
            text-decoration: underline;
        }

        .submit-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 25px;
            position: relative;
            overflow: hidden;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .submit-btn:hover::before {
            left: 100%;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .toggle-form {
            text-align: center;
            font-size: 15px;
            color: #4a5568;
        }

        .toggle-form a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .toggle-form a:hover {
            color: #5a67d8;
            text-decoration: underline;
        }

        .error {
            background: linear-gradient(135deg, #fed7d7 0%, #feb2b2 100%);
            color: #c53030;
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 25px;
            border-left: 4px solid #e53e3e;
            font-size: 14px;
            font-weight: 500;
            box-shadow: 0 4px 12px rgba(197, 48, 48, 0.1);
        }

        .success {
            background: linear-gradient(135deg, #c6f6d5 0%, #9ae6b4 100%);
            color: #22543d;
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 25px;
            border-left: 4px solid #38a169;
            font-size: 14px;
            font-weight: 500;
            box-shadow: 0 4px 12px rgba(56, 161, 105, 0.1);
        }

        .form-section {
            display: none;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.4s ease;
        }

        .form-section.active {
            display: block;
            opacity: 1;
            transform: translateY(0);
        }

        .row {
            display: flex;
            gap: 15px;
        }

        .row .input-group {
            flex: 1;
        }

        .select-input {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: none;
            padding-right: 18px;
            cursor: pointer;
        }

        .select-input:focus {
            background-image: none;
        }

        .select-input::-ms-expand {
            display: none;
        }

        @media (max-width: 480px) {
            body {
                padding: 15px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }

            .main-title {
                font-size: 18px;
                top: 20px;
                left: 15px;
                right: 15px;
                text-align: center;
            }

            .container {
                max-width: 100%;
                margin-top: 60px;
            }

            .form-content {
                padding: 30px 20px;
            }

            .row {
                flex-direction: column;
                gap: 0;
            }

            .card-header {
                height: 120px;
            }

            .form-title {
                font-size: 24px;
                margin-bottom: 30px;
            }

            .form-input, .select-input {
                padding: 16px 16px 16px 50px;
                font-size: 16px;
            }

            .input-icon {
                left: 16px;
                font-size: 16px;
            }

            .submit-btn {
                padding: 16px;
                font-size: 16px;
            }

            .form-options {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
        }

        @media (min-width: 768px) {
            .main-title {
                font-size: 24px;
                top: 40px;
                left: 40px;
            }

            .container {
                max-width: 480px;
            }

            .form-card {
                box-shadow: 0 25px 80px rgba(0, 0, 0, 0.2);
            }
        }

        .submit-btn.loading {
            pointer-events: none;
        }

        .submit-btn.loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            top: 50%;
            left: 50%;
            margin-left: -10px;
            margin-top: -10px;
            border: 2px solid transparent;
            border-top: 2px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.75);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            backdrop-filter: blur(2px);
        }

        .loading-overlay.active {
            display: flex;
        }

        .loading-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 14px;
            padding: 24px 28px;
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(0,0,0,0.06);
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        }

        .loading-spinner {
            width: 42px;
            height: 42px;
            border: 3px solid rgba(102, 126, 234, 0.25);
            border-top-color: #667eea;
            border-radius: 50%;
            animation: spin 0.9s linear infinite;
        }

        .loading-text {
            color: #2d3748;
            font-weight: 600;
            letter-spacing: 0.2px;
        }

        html {
            scroll-behavior: smooth;
        }

        .form-input:focus-visible,
        .select-input:focus-visible,
        .submit-btn:focus-visible {
            outline: 2px solid #667eea;
            outline-offset: 2px;
        }

        .form-input:-webkit-autofill,
        .form-input:-webkit-autofill:hover,
        .form-input:-webkit-autofill:focus,
        .form-input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 30px #f8fafc inset !important;
            -webkit-text-fill-color: #2d3748 !important;
            background-color: #f8fafc !important;
        }

        .form-input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 30px white inset !important;
            -webkit-text-fill-color: #2d3748 !important;
            background-color: white !important;
        }
    </style>
</head>

<body>

    <div class="main-title">Healthcare Portal</div>

    <div id="loadingOverlay" class="loading-overlay" aria-hidden="true">
        <div class="loading-box" role="status" aria-live="polite">
            <div class="loading-spinner"></div>
            <div class="loading-text" id="loadingText">
                Sending a verification code to confirm your identity
            </div>
        </div>
    </div>

    <div class="container">

        <!-- LOGIN FORM -->
        <div id="loginForm" class="form-section <?php echo e(request('verify') == '1' ? '' : 'active'); ?>">
            <div class="form-card">

                <div class="card-header">
                    <div class="card-header-content">
                        <div class="logo">
                            <img src="<?php echo e(asset('images/logohealth.png')); ?>" alt="Healthcare Logo">
                        </div>
                        <div class="header-title">Welcome Back</div>
                        <div class="header-subtitle">Sign in to your account</div>
                    </div>
                </div>

                <div class="form-content">
                    <h2 class="form-title">Login</h2>

                    <?php if(session('error')): ?>
                        <div class="error"><?php echo e(session('error')); ?></div>
                    <?php endif; ?>

                    <?php if($errors->any() && !request('verify')): ?>
                        <div class="error"><?php echo e($errors->first()); ?></div>
                    <?php endif; ?>

                    <?php if(session('success')): ?>
                        <div class="success"><?php echo e(session('success')); ?></div>
                    <?php endif; ?>

                    <form action="<?php echo e(route('custom.login')); ?>" method="POST" autocomplete="off">
                        <?php echo csrf_field(); ?>

                        <div class="input-group">
                            <i class="fas fa-user-md input-icon"></i>
                            <select class="select-input" name="user_type" required autocomplete="off">
                                <option value="patient" <?php echo e(old('user_type', 'patient') == 'patient' ? 'selected' : ''); ?>>Patient</option>
                                <option value="doctor" <?php echo e(old('user_type') == 'doctor' ? 'selected' : ''); ?>>Doctor</option>
                            </select>
                        </div>

                        <div class="input-group">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email"
                                   class="form-input"
                                   name="email"
                                   placeholder="Enter your email"
                                   required
                                   autocomplete="off"
                                   value="<?php echo e(old('email')); ?>">
                        </div>

                        <div class="input-group">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password"
                                   class="form-input"
                                   name="password"
                                   placeholder="Enter your password"
                                   required
                                   autocomplete="off">

                            <button type="button" class="password-toggle" onclick="togglePassword(this)">
                                <i class="fas fa-eye-slash"></i>
                            </button>
                        </div>

                        <div class="form-options">
                            <label class="remember-me">
                                <input type="checkbox" class="checkbox" name="remember">
                                Remember me
                            </label>

                            <a href="#" class="forgot-password">Forgot password?</a>
                        </div>

                        <button type="submit" class="submit-btn">Sign In</button>
                    </form>

                    <div class="toggle-form">
                        <p>
                            Don't have an account?
                            <a href="#" onclick="toggleForm('signup'); return false;">Create Account</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- SIGNUP FORM -->
        <div id="signupForm" class="form-section">
            <div class="form-card">

                <div class="card-header">
                    <div class="card-header-content">
                        <div class="logo">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div class="header-title">Join Us</div>
                        <div class="header-subtitle">Create your account</div>
                    </div>
                </div>

                <div class="form-content">
                    <h2 class="form-title">Create Account</h2>

                    <?php if($errors->any() && !request('verify')): ?>
                        <div class="error"><?php echo e($errors->first()); ?></div>
                    <?php endif; ?>

                    <form action="<?php echo e(route('custom.register')); ?>" method="POST" id="signupFormElement">
                        <?php echo csrf_field(); ?>

                        <div class="row">
                            <div class="input-group">
                                <i class="fas fa-user input-icon"></i>
                                <input type="text"
                                       class="form-input"
                                       name="last_name"
                                       placeholder="Last Name"
                                       value="<?php echo e(old('last_name')); ?>"
                                       required>
                            </div>

                            <div class="input-group">
                                <i class="fas fa-user input-icon"></i>
                                <input type="text"
                                       class="form-input"
                                       name="first_name"
                                       placeholder="First Name"
                                       value="<?php echo e(old('first_name')); ?>"
                                       required>
                            </div>
                        </div>

                        <div class="input-group">
                            <i class="fas fa-user input-icon"></i>
                            <input type="text"
                                   class="form-input"
                                   name="middle_name"
                                   placeholder="Middle Name (Optional)"
                                   value="<?php echo e(old('middle_name')); ?>">
                        </div>

                        <div class="row">
                            <div class="input-group">
                                <i class="fas fa-calendar input-icon"></i>
                                <input type="date"
                                       class="form-input"
                                       name="birthdate"
                                       value="<?php echo e(old('birthdate')); ?>"
                                       required>
                            </div>

                            <div class="input-group">
                                <i class="fas fa-venus-mars input-icon"></i>
                                <select class="select-input" name="gender" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male" <?php echo e(old('gender') == 'Male' ? 'selected' : ''); ?>>Male</option>
                                    <option value="Female" <?php echo e(old('gender') == 'Female' ? 'selected' : ''); ?>>Female</option>
                                    <option value="Other" <?php echo e(old('gender') == 'Other' ? 'selected' : ''); ?>>Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="input-group">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email"
                                   class="form-input"
                                   name="email"
                                   placeholder="Enter your email"
                                   value="<?php echo e(old('email')); ?>"
                                   required>
                        </div>

                        <div class="input-group">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password"
                                   class="form-input"
                                   name="password"
                                   placeholder="Create password"
                                   required>
                        </div>

                        <div class="input-group">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password"
                                   class="form-input"
                                   name="confirm_password"
                                   placeholder="Confirm password"
                                   required>

                            <button type="button" class="password-toggle" onclick="togglePassword(this)">
                                <i class="fas fa-eye-slash"></i>
                            </button>
                        </div>

                        <div class="form-options">
                            <label class="remember-me">
                                <input type="checkbox" class="checkbox" required>
                                I agree to the terms and conditions
                            </label>
                        </div>

                        <button type="submit" class="submit-btn">Create Account</button>
                    </form>

                    <div class="toggle-form">
                        <p>
                            Already have an account?
                            <a href="#" onclick="toggleForm('login'); return false;">Sign In</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- EMAIL VERIFICATION FORM -->
        <div id="verificationForm" class="form-section <?php echo e(request('verify') == '1' ? 'active' : ''); ?>">
            <div class="form-card">

                <div class="card-header">
                    <div class="card-header-content">
                        <div class="logo">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div class="header-title">Email Verification</div>
                        <div class="header-subtitle">Enter your verification code</div>
                    </div>
                </div>

                <div class="form-content">
                    <h2 class="form-title">Verify Your Email</h2>

                    <?php if(request('verify') == '1' && session('error')): ?>
                        <div class="error"><?php echo e(session('error')); ?></div>
                    <?php endif; ?>

                    <?php if($errors->any() && request('verify') == '1'): ?>
                        <div class="error"><?php echo e($errors->first()); ?></div>
                    <?php endif; ?>

                    <div style="text-align: center; margin-bottom: 25px; color: #4a5568; font-size: 14px;">
                        <p>We've sent a 6-digit verification code to:</p>

                        <strong id="verification-email" style="color: #667eea; font-size: 16px;">
                            <?php echo e(request('email')); ?>

                        </strong>

                        <p style="margin-top: 10px;">
                            Please check your email and enter the code below.
                        </p>
                    </div>

                    <form action="<?php echo e(route('custom.verify')); ?>" method="POST" id="verificationFormElement">
                        <?php echo csrf_field(); ?>

                        <input type="hidden"
                               name="email"
                               id="hidden-email"
                               value="<?php echo e(request('email')); ?>">

                        <div class="input-group">
                            <i class="fas fa-key input-icon"></i>

                            <input type="text"
                                   class="form-input"
                                   name="verification_code"
                                   placeholder="Enter 6-digit code"
                                   required
                                   maxlength="6"
                                   pattern="[0-9]{6}"
                                   inputmode="numeric"
                                   style="text-align: center; font-size: 18px; letter-spacing: 2px; font-family: monospace;">
                        </div>

                        <button type="submit" class="submit-btn">Verify & Login</button>
                    </form>

                    <div class="toggle-form">
                        <p>
                            Didn't receive the code?
                            <a href="#" onclick="resendVerification(); return false;">Resend Code</a>
                        </p>

                        <p style="margin-top: 10px;">
                            Wrong email?
                            <a href="#" onclick="toggleForm('login'); return false;">Back to Login</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>

       <script>
        function toggleForm(formType) {
            const loginForm = document.getElementById('loginForm');
            const signupForm = document.getElementById('signupForm');
            const verificationForm = document.getElementById('verificationForm');

            if (loginForm) loginForm.classList.remove('active');
            if (signupForm) signupForm.classList.remove('active');
            if (verificationForm) verificationForm.classList.remove('active');

            setTimeout(() => {
                if (formType === 'signup' && signupForm) {
                    signupForm.classList.add('active');
                } else if (formType === 'verification' && verificationForm) {
                    verificationForm.classList.add('active');
                } else if (loginForm) {
                    loginForm.classList.add('active');
                }
            }, 100);
        }

        function togglePassword(button) {
            const input = button.previousElementSibling;
            const icon = button.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }

        function showOverlay(text) {
            const overlay = document.getElementById('loadingOverlay');
            const label = document.getElementById('loadingText');

            if (label && typeof text === 'string') {
                label.textContent = text;
            }

            if (overlay) {
                overlay.classList.add('active');
                overlay.setAttribute('aria-hidden', 'false');
            }
        }

        function hideOverlay() {
            const overlay = document.getElementById('loadingOverlay');

            if (overlay) {
                overlay.classList.remove('active');
                overlay.setAttribute('aria-hidden', 'true');
            }
        }

        // Signup password confirmation
        const signupFormEl = document.getElementById('signupFormElement');
        if (signupFormEl) {
            signupFormEl.addEventListener('submit', function(e) {
                const password = this.querySelector('input[name="password"]').value;
                const confirmPassword = this.querySelector('input[name="confirm_password"]').value;

                if (password !== confirmPassword) {
                    e.preventDefault();
                    alert('Passwords do not match!');
                    return;
                }

                const submitBtn = this.querySelector('.submit-btn');
                if (submitBtn) {
                    submitBtn.classList.add('loading');
                    submitBtn.textContent = 'Creating Account...';
                }
            });
        }

        // Login loading state
        const loginFormEl = document.querySelector('#loginForm form');
        if (loginFormEl) {
            loginFormEl.addEventListener('submit', function() {
                const submitBtn = this.querySelector('.submit-btn');
                if (submitBtn) {
                    submitBtn.classList.add('loading');
                    submitBtn.textContent = 'Signing In...';
                }

                showOverlay('Sending a verification code to confirm your identity...');
            });
        }

        // OTP verification loading state
        const verificationFormEl = document.getElementById('verificationFormElement');
        if (verificationFormEl) {
            verificationFormEl.addEventListener('submit', function() {
                const submitBtn = this.querySelector('.submit-btn');
                if (submitBtn) {
                    submitBtn.classList.add('loading');
                    submitBtn.textContent = 'Verifying...';
                }

                showOverlay('Verifying your code...');
            });
        }

        // Resend verification code
        function resendVerification() {
            const hiddenEmailInput = document.getElementById('hidden-email');
            const email = hiddenEmailInput ? hiddenEmailInput.value : '';

            if (!email) {
                alert('Email not found. Please login again.');
                toggleForm('login');
                return;
            }

            const resendLink = document.querySelector('a[onclick*="resendVerification"]');
            const originalText = resendLink ? resendLink.textContent : 'Resend Code';

            if (resendLink) {
                resendLink.textContent = 'Sending...';
                resendLink.style.pointerEvents = 'none';
            }

            showOverlay('Resending verification code...');

            fetch("<?php echo e(url('/patient-doctor/resend')); ?>", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                    'Accept': 'application/json'
                },
                body: 'email=' + encodeURIComponent(email)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('New verification code sent to your email!');
                } else {
                    alert('Failed to resend code: ' + (data.message || 'Please try again.'));
                }
            })
            .catch(error => {
                alert('Error resending code. Please try again.');
            })
            .finally(() => {
                if (resendLink) {
                    resendLink.textContent = originalText;
                    resendLink.style.pointerEvents = 'auto';
                }
                hideOverlay();
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Automatically hide alerts after 5 seconds
            const alerts = document.querySelectorAll('.error, .success');

            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.opacity = '0';

                    setTimeout(() => {
                        alert.remove();
                    }, 300);
                }, 5000);
            });

            // Smooth transitions
            document.querySelectorAll('.form-section').forEach(section => {
                section.style.transition = 'all 0.4s ease';
            });

            // Show OTP form when redirected with verify=1 or when pending login session exists
            const urlParams = new URLSearchParams(window.location.search);
            const pendingEmail = "<?php echo e(request('email') ?? session('pending_login.email') ?? ''); ?>";

            if (urlParams.get('verify') === '1' || pendingEmail !== '') {
                const email = urlParams.get('email') || pendingEmail;

                if (email) {
                    const emailDisplay = document.getElementById('verification-email');
                    const hiddenEmail = document.getElementById('hidden-email');

                    if (emailDisplay) emailDisplay.textContent = email;
                    if (hiddenEmail) hiddenEmail.value = email;

                    toggleForm('verification');
                }
            }

            // Only allow numeric OTP input
            const verificationInput = document.querySelector('input[name="verification_code"]');

            if (verificationInput) {
                verificationInput.addEventListener('input', function() {
                    this.value = this.value.replace(/[^0-9]/g, '');
                });
            }

            // Prevent zoom on input focus on mobile
            document.querySelectorAll('input, select').forEach(input => {
                input.addEventListener('focus', function() {
                    if (window.innerWidth <= 768) {
                        this.style.fontSize = '16px';
                    }
                });
            });
        });
    </script>


</body>
</html>
<?php /**PATH C:\xampp\htdocs\PINAKA FINAL SA IT ELECT\hospital-system\resources\views/auth/login.blade.php ENDPATH**/ ?>