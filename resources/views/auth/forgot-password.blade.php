<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <meta name="csrf-token" content="{{ csrf_token() }}">
 <title>Forgot Password | FuelFlow Management</title>
 <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
 <link rel="stylesheet" href="{{ asset('assets/css/forgot-password.css') }}">
</head>
<body>
 <div class="hero-bg"></div>
 <div class="container">
 <div class="left-section">
 <h1 class="welcome-title">
 Reset Your <span class="text-amber">Password</span>
 </h1>
 <p class="welcome-subtitle">Enter your email address and we'll send you a link to reset your password.</p>
 </div>
 <div class="right-section">
 <div class="reset-card" id="cardContainer">
 <div class="card-header">
 <h2>Forgot Password</h2>
 <p>We'll email you a reset link</p>
 </div>
 <form id="forgotPasswordForm" novalidate>
 @csrf
 <div class="input-group">
 <input type="email" id="email" name="email" required
 class="input-underline" placeholder=" " autocomplete="email">
 <label for="email" class="floating-label">Email Address</label>
 <span class="field-error" id="emailError"></span>
 </div>
 <div id="statusMessage" class="status-message hidden">
 <span id="statusText"></span>
 </div>
 <div id="successMessage" class="success-message hidden">
 <i class="fas fa-check-circle"></i>
 <span id="successText">Reset link sent! Check your inbox.</span>
 </div>
 <button type="submit" id="resetBtn" class="btn-reset">
 Send Reset Link
 </button>
 <div class="back-link">
 <a href="{{ url('/login') }}">
 Back to Login
 </a>
 </div>
 </form>
 </div>
 </div>
 </div>
 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 <script src="{{ asset('assets/js/forgot-password.js') }}"></script>
</body>
</html>