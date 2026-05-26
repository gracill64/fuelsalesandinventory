$(document).ready(function () {
 $.ajaxSetup({
 headers: {
 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
 }
 });
 function isValidEmail(email) {
 var regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
 return regex.test(email);
 }
 function clearErrors() {
 $('#emailError').text('');
 $('#email').removeClass('error-border');
 }
 function validateForm() {
 var isValid = true;
 var email = $('#email').val().trim();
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
 return isValid;
 }
 $('#forgotPasswordForm').on('submit', function (e) {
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
 var $btn = $('#resetBtn');
 $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Sending...');
 var formData = {
 email: $('#email').val().trim(),
 _token: $('input[name="_token"]').val()
 };
 $.ajax({
 url: '/password/email',
 type: 'POST',
 data: formData,
 dataType: 'json',
 success: function (response) {
 if (response.success) {
 $('#successMessage').removeClass('hidden');
 $btn.html('<i class="fas fa-check"></i> Sent!');
 setTimeout(function () {
 $btn.prop('disabled', false).html('Send Reset Link');
 }, 3000);
 } else {
 showError(response.message || 'Unable to send reset link.');
 resetButton();
 }
 },
 error: function (xhr) {
 var message = 'An error occurred. Please try again.';
 if (xhr.status === 422) {
 var errors = xhr.responseJSON ? xhr.responseJSON.errors : null;
 if (errors && errors.email) {
 $('#emailError').text(errors.email[0]);
 $('#email').addClass('error-border');
 message = 'Please correct the error above.';
 }
 } else if (xhr.status === 404) {
 message = 'No account found with that email address.';
 } else if (xhr.status === 429) {
 message = 'Too many requests. Please wait before trying again.';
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
 $('#resetBtn').prop('disabled', false).html('Send Reset Link');
 }
 $('#email').on('focus input', function () {
 $('#emailError').text('');
 $(this).removeClass('error-border');
 });
 $('#email').on('keypress', function (e) {
 if (e.which === 13) {
 $('#forgotPasswordForm').trigger('submit');
 }
 });
});