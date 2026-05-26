$(document).ready(function () {
 $.ajaxSetup({
 headers: {
 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
 }
 });
 // Update Profile
 $('#profileForm').on('submit', function (e) {
 e.preventDefault();
 var $btn = $('#profileBtn');
 $btn.prop('disabled', true).text('Updating...');
 $('#firstNameError').text('');
 $('#lastNameError').text('');
 $.ajax({
 url: '/staff/profile',
 type: 'PUT',
 data: {
 first_name: $('#first_name').val().trim(),
 last_name: $('#last_name').val().trim(),
 phone: $('#phone').val().trim(),
 address: $('#address').val().trim(),
 _token: $('input[name="_token"]').first().val()
 },
 dataType: 'json',
 success: function (response) {
 showStatus('#profileStatus', response.message || 'Profile updated!', 'success');
 $btn.prop('disabled', false).text('Update Profile');
 },
 error: function (xhr) {
 if (xhr.status === 422) {
 var errors = xhr.responseJSON ? xhr.responseJSON.errors : null;
 if (errors) {
 if (errors.first_name) $('#firstNameError').text(errors.first_name[0]);
 if (errors.last_name) $('#lastNameError').text(errors.last_name[0]);
 }
 }
 showStatus('#profileStatus', 'Failed to update profile.', 'error');
 $btn.prop('disabled', false).text('Update Profile');
 }
 });
 });
 // Change Password
 $('#passwordForm').on('submit', function (e) {
 e.preventDefault();
 var $btn = $('#passwordBtn');
 $btn.prop('disabled', true).text('Updating...');
 $('#currentPasswordError').text('');
 $('#newPasswordError').text('');
 $('#confirmPasswordError').text('');
 var newPass = $('#new_password').val();
 var confirmPass = $('#password_confirmation').val();
 if (newPass.length < 6) {
 $('#newPasswordError').text('Password must be at least 6 characters.');
 $btn.prop('disabled', false).text('Change Password');
 return;
 }
 if (newPass !== confirmPass) {
 $('#confirmPasswordError').text('Passwords do not match.');
 $btn.prop('disabled', false).text('Change Password');
 return;
 }
 $.ajax({
 url: '/staff/profile/password',
 type: 'PUT',
 data: {
 current_password: $('#current_password').val(),
 password: newPass,
 password_confirmation: confirmPass,
 _token: $('input[name="_token"]').last().val()
 },
 dataType: 'json',
 success: function (response) {
 showStatus('#passwordStatus', response.message || 'Password changed!', 'success');
 $('#passwordForm')[0].reset();
 $btn.prop('disabled', false).text('Change Password');
 },
 error: function (xhr) {
 var message = 'Failed to change password.';
 if (xhr.status === 422) {
 var errors = xhr.responseJSON ? xhr.responseJSON.errors : null;
 if (errors) {
 if (errors.current_password) $('#currentPasswordError').text(errors.current_password[0]);
 if (errors.password) $('#newPasswordError').text(errors.password[0]);
 } else if (xhr.responseJSON && xhr.responseJSON.message) {
 message = xhr.responseJSON.message;
 }
 }
 showStatus('#passwordStatus', message, 'error');
 $btn.prop('disabled', false).text('Change Password');
 }
 });
 });
 function showStatus(selector, message, type) {
 var $el = $(selector);
 $el.removeClass('hidden bg-rose-50 text-rose-700 border-rose-300 bg-emerald-50 text-emerald-700 border-emerald-300');
 if (type === 'error') {
 $el.addClass('bg-rose-50 text-rose-700 border border-rose-300');
 } else {
 $el.addClass('bg-emerald-50 text-emerald-700 border border-emerald-300');
 }
 $el.text(message);
 }
});