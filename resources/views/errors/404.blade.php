<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 | Page Not Found - Automotive</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at 50% 40%, #263b61, #101827 65%, #080e19);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
            overflow-y: auto;
            padding: 30px 20px;
        }

        .error-wrapper {
            width: 100%;
            max-width: 850px;
            text-align: center;
            position: relative;
            z-index: 2;
            margin: auto;
            padding: 20px 0;
        }

        .brand-logo {
            font-size: 25px;
            font-weight: 900;
            letter-spacing: 2px;
            color: #fff;
            text-decoration: none;
        }

        .brand-logo span {
            color: #ef4444;
        }

        .error-number {
            font-size: clamp(100px, 20vw, 190px);
            line-height: 1;
            font-weight: 900;
            letter-spacing: -12px;
            color: transparent;
            background: linear-gradient(180deg, #ffffff 10%, #94a3b8 55%, #475569 100%);
            background-clip: text;
            -webkit-background-clip: text;
            filter: drop-shadow(0 18px 15px rgba(0, 0, 0, .45));
            margin-top: 20px;
        }

        .error-illustration {
            position: relative;
            width: 100%;
            max-width: 400px;
            height: 130px;
            margin: -5px auto 25px;
            perspective: 700px;
        }

        .road {
            position: absolute;
            width: 100%;
            height: 14px;
            bottom: 15px;
            left: 0;
            border-radius: 50%;
            background: rgba(0, 0, 0, .45);
            filter: blur(7px);
        }

        .car {
            position: absolute;
            width: 230px;
            height: 75px;
            left: 50%;
            bottom: 30px;
            transform: translateX(-50%);
            animation: carFloat 3s ease-in-out infinite;
        }

        .car-body {
            position: absolute;
            width: 220px;
            height: 45px;
            bottom: 10px;
            left: 5px;
            background: linear-gradient(180deg, #ff7373, #dc2626 55%, #991b1b);
            border-radius: 35px 45px 15px 15px;
            box-shadow: 0 12px 20px rgba(0, 0, 0, .4),
                inset 0 5px 7px rgba(255, 255, 255, .3);
        }

        .car-roof {
            position: absolute;
            width: 110px;
            height: 48px;
            left: 58px;
            bottom: 42px;
            background: linear-gradient(135deg, #fca5a5, #b91c1c);
            clip-path: polygon(20% 0, 80% 0, 100% 100%, 0 100%);
            border-radius: 15px 15px 0 0;
        }

        .car-window {
            position: absolute;
            width: 75px;
            height: 34px;
            left: 76px;
            bottom: 45px;
            background: linear-gradient(135deg, #bfdbfe, #334155);
            clip-path: polygon(20% 0, 80% 0, 100% 100%, 0 100%);
        }

        .wheel {
            position: absolute;
            width: 40px;
            height: 40px;
            bottom: 0;
            background: radial-gradient(circle, #64748b 0 25%, #111827 27% 65%, #020617 68%);
            border: 4px solid #334155;
            border-radius: 50%;
            animation: wheelSpin 5s linear infinite;
        }

        .wheel-left {
            left: 35px;
        }

        .wheel-right {
            right: 35px;
        }

        .light {
            position: absolute;
            width: 16px;
            height: 10px;
            right: 7px;
            bottom: 35px;
            background: #fef08a;
            border-radius: 5px;
            box-shadow: 0 0 18px #fde047;
        }

        .error-title {
            font-size: clamp(25px, 5vw, 38px);
            font-weight: 800;
            margin-bottom: 12px;
        }

        .error-description {
            max-width: 500px;
            margin: 0 auto 28px;
            color: #aab8cc;
            font-size: 15px;
            line-height: 1.8;
        }

        .error-actions {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .error-btn {
            padding: 13px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            transition: .3s;
        }

        .home-btn {
            background: #dc2626;
            color: #fff;
            box-shadow: 0 7px 20px rgba(220, 38, 38, .3);
        }

        .home-btn:hover {
            background: #b91c1c;
            color: #fff;
            transform: translateY(-4px);
        }

        .back-btn {
            border: 1px solid #64748b;
            color: #fff;
        }

        .back-btn:hover {
            background: #fff;
            color: #111827;
            transform: translateY(-4px);
        }

        .error-footer {
            margin-top: 50px;
            font-size: 12px;
            color: #718096;
        }

        .glow {
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: #2563eb;
            filter: blur(140px);
            opacity: .12;
            z-index: 1;
        }

        .glow-one {
            top: -100px;
            left: -100px;
        }

        .glow-two {
            bottom: -100px;
            right: -100px;
            background: #dc2626;
        }

        @keyframes carFloat {

            0%,
            100% {
                transform: translate(-50%, 0) rotateX(0deg);
            }

            50% {
                transform: translate(-50%, -9px) rotateX(3deg);
            }
        }

        @keyframes wheelSpin {
            to {
                transform: rotate(360deg);
            }
        }

        @media (max-width: 575px) {
            body {
                padding: 20px 15px;
            }

            .error-number {
                letter-spacing: -5px;
                margin-top: 25px;
            }

            .error-illustration {
                height: 110px;
                margin-bottom: 20px;
            }

            .error-description {
                font-size: 14px;
            }

            .error-footer {
                margin-top: 30px;
            }
        }

        @media (max-height: 700px) {
            .error-wrapper {
                padding: 10px 0;
            }

            .error-number {
                margin-top: 10px;
                font-size: clamp(85px, 16vw, 140px);
            }

            .error-illustration {
                height: 100px;
                margin-bottom: 15px;
            }

            .error-footer {
                margin-top: 25px;
            }
        }
    </style>
</head>

<body>

    <div class="glow glow-one"></div>
    <div class="glow glow-two"></div>

    <div class="error-wrapper">

        <a href="{{ route('home') }}" class="brand-logo">
            AUTO<span>MOTIVE.</span>
        </a>

        <div class="error-number">404</div>

        <div class="error-illustration">

            <div class="road"></div>

            <div class="car">
                <div class="car-roof"></div>
                <div class="car-window"></div>

                <div class="car-body"></div>

                <div class="light"></div>

                <div class="wheel wheel-left"></div>
                <div class="wheel wheel-right"></div>
            </div>

        </div>

        <h1 class="error-title">Oops! Page Not Found</h1>

        <p class="error-description">
            Looks like you've taken a wrong turn!
            The page you're looking for doesn't exist or may have been moved.
            Let's get you back on the road.
        </p>

        <div class="error-actions">

            <a href="{{ route('home') }}" class="error-btn home-btn">
                <i class="bi bi-house-door-fill me-2"></i>
                Back to Home
            </a>

            <a href="javascript:history.back()" class="error-btn back-btn">
                <i class="bi bi-arrow-left me-2"></i>
                Go Back
            </a>

        </div>

        <div class="error-footer">
            &copy; {{ date('Y') }} Automotive. All Rights Reserved.
        </div>

    </div>

</body>

</html>
