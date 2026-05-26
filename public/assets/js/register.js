$(document).ready(function () {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    // Password toggles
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
    $('#toggleConfirmPassword').on('click', function () {
        var $input = $('#password_confirmation');
        var $icon = $(this).find('i');
        if ($input.attr('type') === 'password') {
            $input.attr('type', 'text');
            $icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            $input.attr('type', 'password');
            $icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });
    // Validation
    function isValidEmail(email) {
        var regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email);
    }
    function clearErrors() {
        $('#firstNameError').text('');
        $('#lastNameError').text('');
        $('#emailError').text('');
        $('#phoneError').text('');
        $('#passwordError').text('');
        $('#confirmPasswordError').text('');
        $('.input-underline').removeClass('error-border');
    }
    function validateForm() {
        var isValid = true;
        var firstName = $('#first_name').val().trim();
        var lastName = $('#last_name').val().trim();
        var email = $('#email').val().trim();
        var phone = $('#phone').val().trim();
        var password = $('#password').val();
        var confirmPassword = $('#password_confirmation').val();
        clearErrors();
        if (!firstName) {
            $('#firstNameError').text('First name is required.');
            $('#first_name').addClass('error-border');
            isValid = false;
        } else if (firstName.length < 2) {
            $('#firstNameError').text('Must be at least 2 characters.');
            $('#first_name').addClass('error-border');
            isValid = false;
        }
        if (!lastName) {
            $('#lastNameError').text('Last name is required.');
            $('#last_name').addClass('error-border');
            isValid = false;
        } else if (lastName.length < 2) {
            $('#lastNameError').text('Must be at least 2 characters.');
            $('#last_name').addClass('error-border');
            isValid = false;
        }
        if (!email) {
            $('#emailError').text('Email address is required.');
            $('#email').addClass('error-border');
            isValid = false;
        } else if (!isValidEmail(email)) {
            $('#emailError').text('Please enter a valid email address.');
            $('#email').addClass('error-border');
            isValid = false;
        }
        if (phone && phone.length < 10) {
            $('#phoneError').text('Phone number must be at least 10 digits.');
            $('#phone').addClass('error-border');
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
        if (!confirmPassword) {
            $('#confirmPasswordError').text('Please confirm your password.');
            $('#password_confirmation').addClass('error-border');
            isValid = false;
        } else if (password !== confirmPassword) {
            $('#confirmPasswordError').text('Passwords do not match.');
            $('#password_confirmation').addClass('error-border');
            isValid = false;
        }
        return isValid;
    }
    // Form submission
    $('#registerForm').on('submit', function (e) {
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
        var $btn = $('#registerBtn');
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Creating account...');
        var formData = {
            first_name: $('#first_name').val().trim(),
            last_name: $('#last_name').val().trim(),
            email: $('#email').val().trim(),
            phone: $('#phone').val().trim(),
            password: $('#password').val(),
            password_confirmation: $('#password_confirmation').val(),
            _token: $('input[name="_token"]').val()
        };
        $.ajax({
            url: '/register',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    $('#successMessage').removeClass('hidden');
                    $btn.html('<i class="fas fa-check"></i> Success');
                    setTimeout(function () {
                        window.location.href = response.redirect || '/login';
                    }, 1200);
                } else {
                    showError(response.message || 'Registration failed. Please try again.');
                    resetButton();
                }
            },
            error: function (xhr) {
                var message = 'An error occurred. Please try again.';
                if (xhr.status === 422) {
                    var errors = xhr.responseJSON ? xhr.responseJSON.errors : null;
                    if (errors) {
                        if (errors.first_name) {
                            $('#firstNameError').text(errors.first_name[0]);
                            $('#first_name').addClass('error-border');
                        }
                        if (errors.last_name) {
                            $('#lastNameError').text(errors.last_name[0]);
                            $('#last_name').addClass('error-border');
                        }
                        if (errors.email) {
                            $('#emailError').text(errors.email[0]);
                            $('#email').addClass('error-border');
                        }
                        if (errors.phone) {
                            $('#phoneError').text(errors.phone[0]);
                            $('#phone').addClass('error-border');
                        }
                        if (errors.password) {
                            $('#passwordError').text(errors.password[0]);
                            $('#password').addClass('error-border');
                        }
                        message = 'Please correct the errors above.';
                    }
                } else if (xhr.status === 409) {
                    message = 'An account with this email already exists.';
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
        $('#registerBtn').prop('disabled', false).html('Sign Up');
    }
    // Clear errors on focus
    $('#first_name').on('focus input', function () {
        $('#firstNameError').text('');
        $(this).removeClass('error-border');
    });
    $('#last_name').on('focus input', function () {
        $('#lastNameError').text('');
        $(this).removeClass('error-border');
    });
    $('#email').on('focus input', function () {
        $('#emailError').text('');
        $(this).removeClass('error-border');
    });
    $('#phone').on('focus input', function () {
        $('#phoneError').text('');
        $(this).removeClass('error-border');
    });
    $('#password').on('focus input', function () {
        $('#passwordError').text('');
        $(this).removeClass('error-border');
    });
    $('#password_confirmation').on('focus input', function () {
        $('#confirmPasswordError').text('');
        $(this).removeClass('error-border');
    });
    // Enter key
    $('input').on('keypress', function (e) {
        if (e.which === 13) {
            $('#registerForm').trigger('submit');
        }
    });
});