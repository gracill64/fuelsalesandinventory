<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <meta name="csrf-token" content="{{ csrf_token() }}">
 <title>Admin Login | FuelFlow Management</title>
 <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
 <link rel="stylesheet" href="{{ asset('assets/css/admin-login.css') }}">
</head>
<body>
 <div class="hero-bg"></div>
 <div class="container">
 <div class="left-section">
 <h1 class="welcome-title">
 <span class="text-accent">FuelFlow</span> Admin
 </h1>
 <p class="welcome-subtitle">Authorized personnel only. Sign in to manage the system.</p>
 </div>
 <div class="right-section">
 <div class="login-card" id="cardContainer">
 <div class="card-header">
 <h2>Admin Login</h2>
 <p>Enter your admin credentials</p>
 </div>
 <form id="adminLoginForm" novalidate>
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
 </div>
 <div id="statusMessage" class="status-message hidden">
 <span id="statusText"></span>
 </div>
 <div id="successMessage" class="success-message hidden">
 <i class="fas fa-check-circle"></i>
 <span>Login successful! Redirecting...</span>
 </div>
 <button type="submit" id="adminLoginBtn" class="btn-login">
 Sign In
 </button>
 <div class="staff-link">
 <a href="{{ url('/login') }}">
 Back to Staff Login
 </a>
 </div>
 </form>
 </div>
 </div>
 </div>
 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 <script src="{{ asset('assets/js/admin-login.js') }}"></script>
</body>
</html>