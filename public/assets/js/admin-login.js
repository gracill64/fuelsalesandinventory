$(document).ready(function () {
 $.ajaxSetup({
 headers: {
 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
 }
 });
 $('#togglePassword').on('click', function () {
 var $input = $('#password');
 var $icon = $(this).find('i');
 if ($input.attr('type') === 'password') {
 $input.attr('type', 'text');
 $icon.removeClass('fa-eye').addClass('fa-eye-slash');
 } else {
 $input.attr('type', 'password');
 $icon.removeClass('fa-eye-slash').addClass('fa-eye');
 }
 });
 function isValidEmail(email) {
 var regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
 return regex.test(email);
 }
 function clearErrors() {
 $('#emailError').text('');
 $('#passwordError').text('');
 $('#email').removeClass('error-border');
 $('#password').removeClass('error-border');
 }
 function validateForm() {
 var isValid = true;
 var email = $('#email').val().trim();
 var password = $('#password').val();
 clearErrors();
 if (!email) {
 $('#emailError').text('Email address is required.');
 $('#email').addClass('error-border');
 isValid = false;
 } else if (!isValidEmail(email)) {
 $('#emailError').text('Please enter a valid email address.');
 $('#email').addClass('error-border');
 isValid = false;
 }
 if (!password) {
 $('#passwordError').text('Password is required.');
 $('#password').addClass('error-border');
 isValid = false;
 } else if (password.length < 6) {
 $('#passwordError').text('Password must be at least 6 characters.');
 $('#password').addClass('error-border');
 isValid = false;
 }
 return isValid;
 }
 $('#adminLoginForm').on('submit', function (e) {
 e.preventDefault();
 $('#statusMessage').addClass('hidden');
 $('#successMessage').addClass('hidden');
 if (!validateForm()) {
 $('#cardContainer').addClass('shake');
 setTimeout(function () {
 $('#cardContainer').removeClass('shake');
 }, 600);
 return;
 }
 var $btn = $('#adminLoginBtn');
 $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Signing in...');
 var formData = {
 email: $('#email').val().trim(),
 password: $('#password').val(),
 remember: $('#rememberMe').is(':checked') ? 1 : 0,
 _token: $('input[name="_token"]').val()
 };
 $.ajax({
 url: '/admin/login',
 type: 'POST',
 data: formData,
 dataType: 'json',
 success: function (response) {
 if (response.success) {
 $('#successMessage').removeClass('hidden');
 $btn.html('<i class="fas fa-check"></i> Success');
 setTimeout(function () {
 window.location.href = response.redirect || '/admin/dashboard';
 }, 800);
 } else {
 showError(response.message || 'Invalid credentials.');
 resetButton();
 }
 },
 error: function (xhr) {
 var message = 'An error occurred. Please try again.';
 if (xhr.status === 422) {
 var errors = xhr.responseJSON ? xhr.responseJSON.errors : null;
 if (errors) {
 if (errors.email) {
 $('#emailError').text(errors.email[0]);
 $('#email').addClass('error-border');
 }
 if (errors.password) {
 $('#passwordError').text(errors.password[0]);
 $('#password').addClass('error-border');
 }
 message = 'Please correct the errors above.';
 }
 } else if (xhr.status === 401) {
 message = xhr.responseJSON ? xhr.responseJSON.message : 'Invalid email or password.';
 } else if (xhr.status === 403) {
 message = 'Access denied. Admin accounts only.';
 } else if (xhr.status === 429) {
 message = 'Too many attempts. Please wait and try again.';
 } else if (xhr.status === 500) {
 message = 'Server error. Please try again later.';
 }
 showError(message);
 resetButton();
 }
 });
 });
 function showError(message) {
 $('#statusText').text(message);
 $('#statusMessage').removeClass('hidden');
 $('#cardContainer').addClass('shake');
 setTimeout(function () {
 $('#cardContainer').removeClass('shake');
 }, 600);
 }
 function resetButton() {
 $('#adminLoginBtn').prop('disabled', false).html('Sign In');
 }
 $('#email').on('focus input', function () {
 $('#emailError').text('');
 $(this).removeClass('error-border');
 });
 $('#password').on('focus input', function () {
 $('#passwordError').text('');
 $(this).removeClass('error-border');
 });
 $('#email, #password').on('keypress', function (e) {
 if (e.which === 13) {
 $('#adminLoginForm').trigger('submit');
 }
 });
});