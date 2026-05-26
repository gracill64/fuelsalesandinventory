<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign Up | FuelFlow Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/register.css') }}">
</head>
<body>
    <div class="hero-bg"></div>
    <div class="container">
        <div class="left-section">
            <h1 class="welcome-title">
                Join <span class="text-amber">FuelFlow</span>
            </h1>
            <p class="welcome-subtitle">Create your staff account to start managing sales and inventory.</p>
        </div>
        <div class="right-section">
            <div class="register-card" id="cardContainer">
                <div class="card-header">
                    <h2>Create Account</h2>
                    <p>Fill in your details to get started</p>
                </div>
                <form id="registerForm" novalidate>
                    @csrf
                    <div class="name-row">
                        <div class="input-group">
                            <input type="text" id="first_name" name="first_name" required
                                   class="input-underline" placeholder=" " autocomplete="given-name">
                            <label for="first_name" class="floating-label">First Name</label>
                            <span class="field-error" id="firstNameError"></span>
                        </div>
                        <div class="input-group">
                            <input type="text" id="last_name" name="last_name" required
                                   class="input-underline" placeholder=" " autocomplete="family-name">
                            <label for="last_name" class="floating-label">Last Name</label>
                            <span class="field-error" id="lastNameError"></span>
                        </div>
                    </div>
                    <div class="input-group">
                        <input type="email" id="email" name="email" required
                               class="input-underline" placeholder=" " autocomplete="email">
                        <label for="email" class="floating-label">Email Address</label>
                        <span class="field-error" id="emailError"></span>
                    </div>
                    <div class="input-group">
                        <input type="tel" id="phone" name="phone"
                               class="input-underline" placeholder=" " autocomplete="tel">
                        <label for="phone" class="floating-label">Phone Number (Optional)</label>
                        <span class="field-error" id="phoneError"></span>
                    </div>
                    <div class="input-group">
                        <input type="password" id="password" name="password" required
                               class="input-underline" placeholder=" " autocomplete="new-password">
                        <label for="password" class="floating-label">Password</label>
                        <button type="button" id="togglePassword" class="toggle-password">
                            <i class="far fa-eye"></i>
                        </button>
                        <span class="field-error" id="passwordError"></span>
                    </div>
                    <div class="input-group">
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                               class="input-underline" placeholder=" " autocomplete="new-password">
                        <label for="password_confirmation" class="floating-label">Confirm Password</label>
                        <button type="button" id="toggleConfirmPassword" class="toggle-password">
                            <i class="far fa-eye"></i>
                        </button>
                        <span class="field-error" id="confirmPasswordError"></span>
                    </div>
                    <div id="statusMessage" class="status-message hidden">
                        <span id="statusText"></span>
                    </div>
                    <div id="successMessage" class="success-message hidden">
                        <i class="fas fa-check-circle"></i>
                        <span>Account created! Redirecting to login...</span>
                    </div>
                    <button type="submit" id="registerBtn" class="btn-register">
                        Sign Up
                    </button>
                    <div class="login-link">
                        <p>
                            Already have an account?
                            <a href="{{ url('/login') }}">Log in</a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('assets/js/register.js') }}"></script>
</body>
</html>