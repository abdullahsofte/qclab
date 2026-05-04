<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - {{ env('APP_NAME', 'Admin') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/feather-icons"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;

            /* Perfect Background Image */
            background: url('{{ asset('frontend/images/login.jpg') }}') no-repeat center center/cover;
        }

        .login-container {
            background-color: rgb(251 249 249 / 65%);
            padding: 2.5rem;
            border-radius: 12px;
            width: 100%;
            max-width: 400px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .logo img {
            height: 60px;
            width: auto;
            margin-bottom: 1.5rem;
        }

        h2 {
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #333;
        }

        p {
            color: #666;
            margin-bottom: 2rem;
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: 1.25rem;
            text-align: left;
        }

        label {
            font-size: 0.9rem;
            font-weight: 500;
            color: #333;
            display: block;
            margin-bottom: 0.5rem;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper input {
            width: 88%;
            padding: 0.75rem 1rem;
            padding-left: 2.5rem;
            border: 1px solid #ddd;
            background-color: #fff;
            border-radius: 6px;
            font-size: 1rem;
            color: #333;
        }

        .input-wrapper input:focus {
            outline: none;
            border-color: #4F46E5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
        }

        .input-wrapper .icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #888;
        }

        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #888;
        }

        .options-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            cursor: pointer;
            color: #333;
        }

        .checkbox-container input[type="checkbox"] {
            margin-right: 0.5rem;
        }

        .forgot-password {
            color: #4F46E5;
            text-decoration: none;
        }

        .forgot-password:hover {
            text-decoration: underline;
        }

        .btn-submit {
            width: 100%;
            padding: 0.9rem;
            background-color: #4F46E5;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 1.1rem;
            cursor: pointer;
            font-weight: 600;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .btn-submit:hover {
            background-color: #4338CA;
        }

        .btn-submit.loading .btn-text {
            visibility: hidden;
        }

        .spinner {
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-top: 3px solid #fff;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
            margin-left: 0.5rem;
            display: none;
        }

        .btn-submit.loading .spinner {
            display: inline-block;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to   { transform: rotate(360deg); }
        }

        .error-message {
            color: #EF4444;
            font-size: 0.85rem;
            margin-top: 0.5rem;
        }

        .alert {
            background-color: #FEE2E2;
            color: #B91C1C;
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1.5rem;
            border: 1px solid #FCA5A5;
        }

        .alert ul {
            margin: 0;
            padding: 0;
            list-style: none;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="logo">
            <img src="{{ asset($siteInfo->logo) }}" alt="{{$siteInfo->name}}">
        </div>
        <h2>Welcome to {{$siteInfo->name}}!</h2>
        <p>Please sign-in to your account and start the adventure</p>
        @if ($errors->any())
            <div class="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('admin.loginAction') }}" id="ajax_form" method="POST">
            @csrf
            <div class="form-group">
                <label for="login-email">Email/Username</label>
                <div class="input-wrapper">
                    <span class="icon" data-feather="user"></span>
                    <input type="text" id="login-email" name="userName"
                           placeholder="Username or email"
                           value="{{ old('userName', request()->userName) }}" required autofocus>
                </div>
            </div>
            <div class="form-group">
                <div class="options-row">
                    <label>Password</label>
                    <a href="#" class="forgot-password">Forgot Password?</a>
                </div>
                <div class="input-wrapper">
                    <span class="icon" data-feather="lock"></span>
                    <input type="password" id="login-password" name="password" placeholder="Password" required>
                    <span class="password-toggle" data-target="login-password">
                        <i data-feather="eye"></i>
                    </span>
                </div>
            </div>
            <div class="options-row">
                <label class="checkbox-container">
                    <input type="checkbox" name="remember">
                    Remember me
                </label>
            </div>
            <button type="submit" class="btn-submit">
                <span class="btn-text">Sign In</span>
                <span class="spinner"></span>
            </button>
        </form>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            feather.replace();
            // Password toggle
            $(document).on("click", ".password-toggle", function() {
                const input = $(this).closest(".input-wrapper").find("input");
                const icon = $(this).find("i");
                if (input.attr("type") === "password") {
                    input.attr("type", "text");
                    icon.replaceWith('<i data-feather="eye-off"></i>');
                } else {
                    input.attr("type", "password");
                    icon.replaceWith('<i data-feather="eye"></i>');
                }
                feather.replace();
            });

            // AJAX Login
            $("form#ajax_form").on("submit", function(e) {
                e.preventDefault();

                var form = $(this);
                var btn = form.find(".btn-submit");
                btn.addClass("loading").prop("disabled", true);

                $(".error-message").remove();

                $.ajax({
                    url: form.attr("action"),
                    type: form.attr("method"),
                    data: new FormData(form[0]),
                    processData: false,
                    contentType: false,

                    success: function(res) {
                        alert(res.message || "Login successful");
                        if (res.redirectUrl) {
                            window.location.href = res.redirectUrl;
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            var errors = xhr.responseJSON.errors;
                            $.each(errors, function(field, messages) {
                                $('[name="' + field + '"]').after(
                                    '<div class="error-message">' + messages.join('<br>') + '</div>'
                                );
                            });
                        } else {
                            alert("Unexpected error");
                        }
                    },

                    complete: function() {
                        btn.removeClass("loading").prop("disabled", false);
                    }
                });
            });
        });
    </script>
</body>
</html>
