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

    $('#loginForm').on('submit', function (e) {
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
        var $btn = $('#loginBtn');
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Signing in...');
        var formData = {
            email: $('#email').val().trim(),
            password: $('#password').val(),
            remember: $('#rememberMe').is(':checked') ? 1 : 0,
            _token: $('input[name="_token"]').val()
        };
        $.ajax({
            url: '/login',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    $('#successMessage').removeClass('hidden');
                    $btn.html('<i class="fas fa-check"></i> Success');
                    setTimeout(function () {
                        window.location.href = response.redirect || '/staff/dashboard';
                    }, 800);
                } else {
                    showError(response.message || 'Invalid email or password. Please try again.');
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
                    message = 'Your account has been deactivated. Please contact the administrator.';
                } else if (xhr.status === 429) {
                    message = 'Too many login attempts. Please wait and try again.';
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
        $('#loginBtn').prop('disabled', false).html('Sign In');
    }

    $('#forgotPasswordLink').on('click', function (e) {
        e.preventDefault();
        $('#forgotModal').removeClass('hidden');
        $('#resetEmail').val('').focus();
        $('#resetEmailError').text('');
    });

    $('#closeModal').on('click', function () {
        $('#forgotModal').addClass('hidden');
    });

    $('#forgotModal').on('click', function (e) {
        if (e.target === this) {
            $(this).addClass('hidden');
        }
    });

    $(document).on('keydown', function (e) {
        if (e.key === 'Escape' && !$('#forgotModal').hasClass('hidden')) {
            $('#forgotModal').addClass('hidden');
        }
    });

    $('#sendResetBtn').on('click', function () {
        var email = $('#resetEmail').val().trim();
        $('#resetEmailError').text('');
        if (!email) {
            $('#resetEmailError').text('Please enter your email address.');
            return;
        }
        if (!isValidEmail(email)) {
            $('#resetEmailError').text('Please enter a valid email address.');
            return;
        }
        var $btn = $(this);
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Sending...');
        $.ajax({
            url: '/password/email',
            type: 'POST',
            data: {
                email: email,
                _token: $('input[name="_token"]').val()
            },
            dataType: 'json',
            success: function (response) {
                $btn.html('<i class="fas fa-check"></i> Sent!');
                setTimeout(function () {
                    $('#forgotModal').addClass('hidden');
                    $btn.prop('disabled', false).html('Send Reset Link');
                }, 1500);
            },
            error: function (xhr) {
                var errMsg = 'Unable to send reset link. Try again.';
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors && xhr.responseJSON.errors.email) {
                    errMsg = xhr.responseJSON.errors.email[0];
                } else if (xhr.status === 404) {
                    errMsg = 'No account found with that email address.';
                } else if (xhr.status === 429) {
                    errMsg = 'Too many requests. Please wait before trying again.';
                }
                $('#resetEmailError').text(errMsg);
                $btn.prop('disabled', false).html('Send Reset Link');
            }
        });
    });

    $('#email').on('focus input', function () {
        $('#emailError').text('');
        $(this).removeClass('error-border');
    });

    $('#password').on('focus input', function () {
        $('#passwordError').text('');
        $(this).removeClass('error-border');
    });

    $('#resetEmail').on('focus input', function () {
        $('#resetEmailError').text('');
    });

    $('#email, #password').on('keypress', function (e) {
        if (e.which === 13) {
            $('#loginForm').trigger('submit');
        }
    });

    $('#resetEmail').on('keypress', function (e) {
        if (e.which === 13) {
            $('#sendResetBtn').trigger('click');
        }
    });
});