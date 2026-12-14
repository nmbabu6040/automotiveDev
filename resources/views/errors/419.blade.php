<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>419 - Page Expired | Automotive</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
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
            overflow-x: hidden;
            overflow-y: auto;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 20px;
            background:
                radial-gradient(circle at 50% 35%, #263b62 0%, transparent 45%),
                linear-gradient(135deg, #080d1b, #111c35 55%, #080d1b);
            color: #fff;
            font-family: 'Inter', sans-serif;
        }

        .error-wrapper {
            width: 100%;
            max-width: 850px;
            margin: auto;
            padding: 20px 0;
            text-align: center;
        }

        .error-code {
            font-size: clamp(90px, 18vw, 180px);
            line-height: 1;
            font-weight: 900;
            letter-spacing: -12px;
            background: linear-gradient(180deg, #ffffff 10%, #7db7ff 55%, #3478e5 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 15px 20px rgba(39, 120, 255, .3));
            margin-bottom: 15px;
        }

        .clock-scene {
            position: relative;
            width: 190px;
            height: 190px;
            margin: 0 auto 30px;
            perspective: 700px;
        }

        .clock-shadow {
            position: absolute;
            width: 145px;
            height: 22px;
            background: rgba(0, 0, 0, .4);
            filter: blur(12px);
            border-radius: 50%;
            bottom: 4px;
            left: 22px;
        }

        .clock {
            position: absolute;
            width: 145px;
            height: 145px;
            top: 10px;
            left: 22px;
            border-radius: 50%;
            background: linear-gradient(145deg, #f8fbff, #9cb5d8);
            border: 9px solid #4e83c9;
            box-shadow:
                0 15px 0 #244c85,
                0 25px 35px rgba(0, 0, 0, .45),
                inset 0 5px 12px rgba(255, 255, 255, .9);
            animation: clockFloat 3s ease-in-out infinite;
        }

        .clock::before {
            content: '';
            position: absolute;
            inset: 9px;
            border-radius: 50%;
            border: 2px dashed #7b9ac1;
        }

        .clock-center {
            position: absolute;
            width: 12px;
            height: 12px;
            background: #e84b62;
            border-radius: 50%;
            top: 56px;
            left: 57px;
            z-index: 3;
        }

        .clock-hand {
            position: absolute;
            width: 5px;
            height: 42px;
            background: #1c355b;
            border-radius: 10px;
            top: 25px;
            left: 60px;
            transform-origin: bottom center;
            transform: rotate(0deg);
        }

        .clock-hand.second {
            width: 3px;
            height: 52px;
            background: #e84b62;
            top: 15px;
            left: 61px;
            transform: rotate(130deg);
            animation: tick 8s linear infinite;
        }

        .clock-number {
            position: absolute;
            color: #24436e;
            font-size: 12px;
            font-weight: 800;
        }

        .clock-number.one {
            top: 14px;
            left: 78px;
        }

        .clock-number.three {
            top: 62px;
            right: 12px;
        }

        .clock-number.six {
            bottom: 9px;
            left: 62px;
        }

        .clock-number.nine {
            top: 62px;
            left: 12px;
        }

        .floating-icon {
            position: absolute;
            color: #7db7ff;
            font-size: 25px;
            animation: floatIcon 3s ease-in-out infinite;
        }

        .floating-icon.one {
            top: 5px;
            right: -5px;
        }

        .floating-icon.two {
            bottom: 15px;
            left: -10px;
            animation-delay: 1s;
        }

        .floating-icon.three {
            top: 75px;
            right: -25px;
            animation-delay: 1.5s;
        }

        .error-title {
            font-size: clamp(25px, 5vw, 38px);
            font-weight: 800;
            margin-bottom: 12px;
        }

        .error-description {
            max-width: 550px;
            margin: 0 auto 28px;
            color: #aebdd5;
            font-size: 15px;
            line-height: 1.8;
        }

        .error-buttons {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .error-btn {
            min-width: 155px;
            padding: 13px 22px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: .3s ease;
        }

        .home-btn {
            color: #fff;
            background: linear-gradient(135deg, #3478e5, #1554b5);
            box-shadow: 0 7px 20px rgba(39, 120, 255, .3);
        }

        .home-btn:hover {
            color: #fff;
            transform: translateY(-4px);
            box-shadow: 0 12px 25px rgba(39, 120, 255, .45);
        }

        .back-btn {
            color: #fff;
            border: 1px solid rgba(255, 255, 255, .25);
            background: rgba(255, 255, 255, .06);
        }

        .back-btn:hover {
            color: #fff;
            background: rgba(255, 255, 255, .14);
            transform: translateY(-4px);
        }

        .error-footer {
            margin-top: 40px;
            color: #71819c;
            font-size: 12px;
        }

        @keyframes clockFloat {

            0%,
            100% {
                transform: translateY(0) rotateX(5deg);
            }

            50% {
                transform: translateY(-12px) rotateX(-5deg);
            }
        }

        @keyframes floatIcon {

            0%,
            100% {
                transform: translateY(0) rotate(0deg);
            }

            50% {
                transform: translateY(-12px) rotate(12deg);
            }
        }

        @keyframes tick {
            from {
                transform: rotate(130deg);
            }

            to {
                transform: rotate(490deg);
            }
        }

        @media (max-width: 575px) {
            body {
                padding: 20px 15px;
            }

            .error-code {
                letter-spacing: -6px;
            }

            .clock-scene {
                transform: scale(.85);
                margin-bottom: 15px;
            }

            .error-description {
                font-size: 14px;
            }

            .error-buttons {
                flex-direction: column;
            }

            .error-btn {
                width: 100%;
                max-width: 260px;
            }

            .error-footer {
                margin-top: 25px;
            }
        }

        @media (max-height: 700px) {
            body {
                padding-top: 15px;
                padding-bottom: 15px;
            }

            .error-code {
                font-size: clamp(75px, 13vw, 125px);
                margin-bottom: 5px;
            }

            .clock-scene {
                transform: scale(.75);
                margin-bottom: -5px;
            }

            .error-title {
                font-size: 27px;
            }

            .error-description {
                margin-bottom: 18px;
            }

            .error-footer {
                margin-top: 22px;
            }
        }
    </style>
</head>

<body>

    <div class="error-wrapper">

        <div class="error-code">419</div>

        <div class="clock-scene">
            <div class="clock-shadow"></div>

            <div class="clock">
                <span class="clock-number one">12</span>
                <span class="clock-number three">3</span>
                <span class="clock-number six">6</span>
                <span class="clock-number nine">9</span>

                <div class="clock-hand"></div>
                <div class="clock-hand second"></div>
                <div class="clock-center"></div>
            </div>

            <i class="bi bi-hourglass-split floating-icon one"></i>
            <i class="bi bi-clock-history floating-icon two"></i>
            <i class="bi bi-exclamation-circle floating-icon three"></i>
        </div>

        <h1 class="error-title">Page Session Expired!</h1>

        <p class="error-description">
            Your session has expired due to inactivity.
            Please refresh the page and try again.
            Don't worry, we're here to help you get back on track.
        </p>

        <div class="error-buttons">
            <a href="{{ route('home') }}" class="error-btn home-btn">
                <i class="bi bi-house-door-fill me-2"></i> Go to Homepage
            </a>

            <a href="javascript:window.location.reload()" class="error-btn back-btn">
                <i class="bi bi-arrow-clockwise me-2"></i> Refresh Page
            </a>
        </div>

        <div class="error-footer">
            &copy; {{ date('Y') }} Automotive. All Rights Reserved.
        </div>

    </div>

</body>

</html>
