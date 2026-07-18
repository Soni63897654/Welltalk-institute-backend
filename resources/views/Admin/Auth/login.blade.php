<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        :root {
            --primary: #dc3545;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #5551E815, #ffffff);
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
        }

        .login-wrapper {
            width: 100%;
            max-width: 420px;
            padding: 15px;
        }

        .login-card {
            background: #fff;
            border-radius: 20px;
            padding: 40px 35px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.10);
            border-top: 4px solid var(--primary);
        }

        .login-logo {
            width: 70px;
            height: 70px;
            background: var(--primary);
            color: #fff;
            font-size: 28px;
            font-weight: bold;
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-title {
            text-align: center;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .login-subtitle {
            text-align: center;
            color: #6c757d;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .form-control {
            height: 48px;
            border-radius: 10px;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem #de161620;
        }

        .btn-login {
            width: 100%;
            height: 48px;
            border-radius: 10px;
            font-weight: 600;
            background-color: var(--primary);
            border: none;
        }

        .btn-login:hover {
            background-color: #dc3545;
        }

        .error {
            color: red;
            font-size: 13px;
            margin-top: 5px;
        }

        #responseMessage {
            margin-top: 15px;
        }

        .forgot-password {
            text-decoration: none;
            font-size: 14px;
            color: var(--primary);
        }

        .forgot-password:hover {
            text-decoration: underline;
        }

    </style>
</head>

<body>

<div class="login-wrapper">
    <div class="login-card">

        <div class="login-logo">
            A
        </div>

        <h3 class="login-title">Welcome Back</h3>
        <p class="login-subtitle">Sign in to continue to your account</p>

        <div id="responseMessage"></div>

        <form id="loginForm">

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email">
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter your password">
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remember" name="remember">
                    <label class="form-check-label" for="remember">Remember Me</label>
                </div>

                <a href="#" class="forgot-password">Forgot Password?</a>

            </div>

            <button type="submit" class="btn btn-login text-white">
                Login
            </button>

        </form>

    </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- jQuery Validation -->
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>

<script>
$(document).ready(function () {

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $("#loginForm").validate({

        rules: {
            email: {
                required: true,
                email: true
            },
            password: {
                required: true,
                minlength: 6
            }
        },

        messages: {
            email: {
                required: "Please enter your email.",
                email: "Please enter a valid email address."
            },
            password: {
                required: "Please enter your password.",
                minlength: "Password must be at least 6 characters."
            }
        },

        submitHandler: function () {

            $.ajax({
                url: "{{ route('loginData') }}",
                type: "POST",
                data: {
                    email: $("input[name='email']").val(),
                    password: $("input[name='password']").val(),
                    remember: $("#remember").is(":checked") ? 1 : 0
                },

                beforeSend: function () {
                    $(".btn-login")
                        .prop("disabled", true)
                        .text("Logging in...");
                },

                success: function (response) {

                    $("#responseMessage").html(
                        '<div class="alert alert-success">' +
                        response.message +
                        '</div>'
                    );

                    if (response.redirect) {
                        setTimeout(() => {
                            window.location.href = response.redirect;
                        }, 1000);
                    }
                },

                error: function (xhr) {

                    let message = "Invalid email or password.";

                    if (xhr.responseJSON?.message) {
                        message = xhr.responseJSON.message;
                    }

                    $("#responseMessage").html(
                        '<div class="alert alert-danger">' +
                        message +
                        '</div>'
                    );
                },

                complete: function () {
                    $(".btn-login")
                        .prop("disabled", false)
                        .text("Login");
                }
            });

            return false;
        }
    });

});
</script>

</body>
</html>