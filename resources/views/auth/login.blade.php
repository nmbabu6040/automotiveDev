<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Automotive</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            background: #080d18;
            color: #fff;
        }

        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 15px;
            background:
                radial-gradient(circle at 15% 20%, rgba(220, 38, 38, .16), transparent 35%),
                radial-gradient(circle at 85% 80%, rgba(30, 64, 175, .15), transparent 35%),
                #080d18;
        }

        .auth-container {
            width: 100%;
            max-width: 1100px;
            min-height: 650px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #111a2b;
            border: 1px solid rgba(255, 255, 255, .09);
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 35px 90px rgba(0, 0, 0, .55);
        }

        .auth-visual {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 45px;
            overflow: hidden;
            background:
                linear-gradient(145deg, rgba(8, 13, 24, .15), #080d18 95%),
                radial-gradient(circle at 50% 50%, #263b59, #111a2b 70%);
        }

        .auth-visual::before {
            content: "";
            position: absolute;
            width: 420px;
            height: 420px;
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 50%;
            top: 100px;
            left: 50%;
            transform: translateX(-50%);
            box-shadow: 0 0 0 35px rgba(255, 255, 255, .018),
                0 0 0 70px rgba(255, 255, 255, .015);
        }

        .auth-visual::after {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(220, 38, 38, .15);
            filter: blur(100px);
            bottom: 40px;
            left: 20%;
        }

        .brand-logo {
            position: relative;
            z-index: 2;
            color: #fff;
            text-decoration: none;
            font-size: 25px;
            font-weight: 900;
            letter-spacing: -1px;
        }

        .brand-logo span {
            color: #ef3434;
        }

        .visual-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .visual-car {
            height: 230px;
            display: flex;
            align-items: center;
            justify-content: center;
            perspective: 600px;
        }

        .visual-car i {
            font-size: 175px;
            color: #e8edf5;
            text-shadow: 0 15px 0 #8a96a8,
                0 25px 35px rgba(0, 0, 0, .8),
                0 0 45px rgba(239, 52, 52, .35);
            transform: rotateY(-15deg) rotateX(5deg);
            animation: carFloat 4s ease-in-out infinite;
        }

        @keyframes carFloat {

            0%,
            100% {
                transform: translateY(0) rotateY(-15deg) rotateX(5deg);
            }

            50% {
                transform: translateY(-13px) rotateY(-8deg) rotateX(5deg);
            }
        }

        .visual-content h2 {
            font-size: 31px;
            font-weight: 900;
            margin: 20px 0 12px;
        }

        .visual-content h2 span {
            color: #ef3434;
        }

        .visual-content p {
            color: #aeb9ca;
            font-size: 14px;
            line-height: 1.8;
            max-width: 350px;
            margin: auto;
        }

        .visual-footer {
            position: relative;
            z-index: 2;
            color: #8390a5;
            font-size: 11px;
            letter-spacing: 1px;
        }

        .auth-form-area {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 55px 50px;
            background: linear-gradient(145deg, #151f32, #101827);
        }

        .auth-form {
            width: 100%;
            max-width: 390px;
        }

        .auth-heading h1 {
            font-size: 34px;
            font-weight: 900;
            margin-bottom: 10px;
        }

        .auth-heading p {
            color: #94a3b8;
            font-size: 13px;
            margin-bottom: 32px;
        }

        .form-label {
            color: #dbe3ef;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 22px;
        }

        .input-group-custom input {
            width: 100%;
            height: 52px;
            background: #0c1422;
            border: 1px solid #29364b;
            border-radius: 9px;
            color: #fff;
            padding: 0 45px 0 45px;
            font-size: 13px;
            outline: none;
            transition: .3s;
        }

        .input-group-custom input:focus {
            border-color: #ef3434;
            box-shadow: 0 0 0 3px rgba(239, 52, 52, .12);
        }

        .input-group-custom input::placeholder {
            color: #69778d;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 18px;
            color: #75849a;
            font-size: 14px;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 16px;
            color: #8492a8;
            cursor: pointer;
            font-size: 15px;
        }

        .auth-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin: 5px 0 25px;
        }

        .remember-label {
            color: #aab5c6;
            font-size: 12px;
        }

        .remember-label input {
            accent-color: #ef3434;
            margin-right: 5px;
        }

        .forgot-link,
        .auth-link {
            color: #ef5555;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
        }

        .forgot-link:hover,
        .auth-link:hover {
            color: #fff;
        }

        .auth-btn {
            width: 100%;
            height: 52px;
            border: 0;
            border-radius: 9px;
            background: linear-gradient(135deg, #f04444, #bd1717);
            color: #fff;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 1px;
            box-shadow: 0 8px 25px rgba(220, 38, 38, .25);
            transition: .3s;
        }

        .auth-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(220, 38, 38, .4);
        }

        .auth-bottom {
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
            margin-top: 27px;
        }

        .auth-error {
            color: #ff7777;
            font-size: 11px;
            margin-top: 7px;
        }

        .auth-alert {
            background: rgba(34, 197, 94, .1);
            border: 1px solid rgba(34, 197, 94, .3);
            color: #86efac;
            padding: 12px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 20px;
        }

        @media(max-width: 767px) {
            .auth-container {
                grid-template-columns: 1fr;
            }

            .auth-visual {
                min-height: 270px;
                padding: 25px;
            }

            .visual-car {
                height: 100px;
            }

            .visual-car i {
                font-size: 75px;
            }

            .visual-content h2 {
                font-size: 23px;
                margin-top: 10px;
            }

            .visual-content p {
                font-size: 11px;
            }

            .visual-footer {
                margin-top: 20px;
            }

            .auth-form-area {
                padding: 40px 25px;
            }

            .auth-heading h1 {
                font-size: 29px;
            }
        }
    </style>
</head>

<body>
    <div class="auth-wrapper">
        <div class="auth-container">

            <div class="auth-visual">
                <a href="{{ route('home') }}" class="brand-logo">
                    AUTO<span>MOTIVE.</span>
                </a>

                <div class="visual-content">
                    <div class="visual-car">
                        <i class="fas fa-car-side"></i>
                    </div>
                    <h2>DRIVE YOUR <span>DREAM.</span></h2>
                    <p>Discover premium vehicles, explore your options and experience the road in a whole new way.</p>
                </div>

                <div class="visual-footer">
                    PREMIUM AUTOMOTIVE EXPERIENCE
                </div>
            </div>

            <div class="auth-form-area">
                <div class="auth-form">

                    <div class="auth-heading">
                        <h1>Welcome Back!</h1>
                        <p>Sign in to continue your automotive journey.</p>
                    </div>

                    @if (session('status'))
                        <div class="auth-alert">{{ session('status') }}</div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <label class="form-label" for="email">EMAIL ADDRESS</label>
                        <div class="input-group-custom">
                            <i class="fas fa-envelope input-icon"></i>
                            <input id="email" type="email" name="email" value="{{ old('email') }}"
                                placeholder="Enter your email address" required autofocus autocomplete="username">
                        </div>
                        @error('email')
                            <div class="auth-error">{{ $message }}</div>
                        @enderror

                        <label class="form-label" for="password">PASSWORD</label>
                        <div class="input-group-custom">
                            <i class="fas fa-lock input-icon"></i>
                            <input id="password" type="password" name="password" placeholder="Enter your password"
                                required autocomplete="current-password">
                            <i class="fas fa-eye toggle-password" onclick="togglePassword('password', this)"></i>
                        </div>
                        @error('password')
                            <div class="auth-error">{{ $message }}</div>
                        @enderror

                        <div class="auth-options">
                            <label class="remember-label">
                                <input type="checkbox" name="remember">
                                Remember me
                            </label>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="forgot-link">
                                    Forgot Password?
                                </a>
                            @endif
                        </div>

                        <button type="submit" class="auth-btn">
                            SIGN IN <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    </form>

                    <div class="auth-bottom">
                        Don't have an account?
                        <a href="{{ route('register') }}" class="auth-link">Create Account</a>
                        <div class="mt-4">
                            <a href="{{ route('home') }}" class="auth-link">
                                <i class="fas fa-arrow-left me-1"></i> Back to Website
                            </a>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <script>
        function togglePassword(id, icon) {
            const input = document.getElementById(id);
            input.type = input.type === 'password' ? 'text' : 'password';
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        }
    </script>
</body>

</html>
