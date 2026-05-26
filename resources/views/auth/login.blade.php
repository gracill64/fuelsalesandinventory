<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Log in | FuelFlow Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/login.css') }}">
</head>
<body>
    <div class="hero-bg"></div>
    <div class="container">
        <div class="left-section">
            <h1 class="welcome-title">
                Welcome to <span class="text-cyan">FuelFlow</span>
            </h1>
            <p class="welcome-subtitle">Sign in to access your management system</p>
        </div>
        <div class="right-section">
            <div class="login-card" id="cardContainer">
                <div class="card-header">
                    <h2>Log in</h2>
                    <p>Enter your credentials to continue</p>
                </div>
                <form id="loginForm" novalidate>
                    @csrf
                    <div class="input-group">
                        <input type="email" id="email" name="email" required
                               class="input-underline" placeholder=" " autocomplete="email">
                        <label for="email" class="floating-label">Email Address</label>
                        <span class="field-error" id="emailError"></span>
                    </div>
                    <div class="input-group">
                        <input type="password" id="password" name="password" required
                               class="input-underline" placeholder=" " autocomplete="current-password">
                        <label for="password" class="floating-label">Password</label>
                        <button type="button" id="togglePassword" class="toggle-password">
                            <i class="far fa-eye"></i>
                        </button>
                        <span class="field-error" id="passwordError"></span>
                    </div>
                    <div class="form-options">
                        <div class="remember-me">
                            <input type="checkbox" id="rememberMe" name="remember">
                            <label for="rememberMe">Remember me</label>
                        </div>
                       <a href="{{ url('/forgot-password') }}" class="forgot-link">
                            Forgot Password?
                        </a>
                    </div>
                    <div id="statusMessage" class="status-message hidden">
                        <span id="statusText">Invalid email or password. Please try again.</span>
                    </div>
                    <div id="successMessage" class="success-message hidden">
                        <i class="fas fa-check-circle"></i>
                        <span>Login successful! Redirecting...</span>
                    </div>
                    <button type="submit" id="loginBtn" class="btn-login">
                        Sign In
                    </button>
                    <div class="signup-link">
                        <p>
                            Don't have an account?
                            <a href="{{ url('/register') }}">Sign up</a>
                        </p>
                    </div>
                    <div class="admin-link">
                        <a href="{{ url('/admin/login') }}">
                            <i class="fas fa-user-shield"></i>
                            Login as Admin
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div id="forgotModal" class="modal-overlay hidden">
        <div class="modal-content">
            <h3>Reset Password</h3>
            <p class="modal-desc">We'll send a reset link to your email.</p>
            <input type="email" id="resetEmail" class="input-underline" placeholder="your@email.com">
            <span class="field-error" id="resetEmailError"></span>
            <button id="sendResetBtn" class="btn-reset">
                Send Reset Link
            </button>
            <button id="closeModal" class="btn-cancel">
                Cancel
            </button>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('assets/js/login.js') }}"></script>
</body>
</html>