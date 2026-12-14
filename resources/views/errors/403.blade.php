<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 | Access Forbidden - Automotive</title>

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
            background: radial-gradient(circle at 50% 40%, #3b294c, #171827 65%, #090c18);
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
            font-size: clamp(100px, 20vw, 180px);
            line-height: 1;
            font-weight: 900;
            letter-spacing: -10px;
            color: transparent;
            background: linear-gradient(180deg, #fff 10%, #c4b5fd 55%, #6d28d9 100%);
            background-clip: text;
            -webkit-background-clip: text;
            filter: drop-shadow(0 18px 15px rgba(0, 0, 0, .4));
            margin-top: 30px;
        }

        /* 3D Security Shield */

        .shield-scene {
            width: 190px;
            height: 190px;
            margin: -5px auto 25px;
            perspective: 700px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .shield {
            position: relative;
            width: 115px;
            height: 135px;
            background: linear-gradient(145deg, #c4b5fd, #7c3aed 50%, #4c1d95);
            clip-path: polygon(50% 0, 95% 18%, 90% 65%, 50% 100%, 10% 65%, 5% 18%);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 20px 35px rgba(0, 0, 0, .5);
            animation: shieldFloat 3s ease-in-out infinite;
        }

        .shield-inner {
            width: 88px;
            height: 105px;
            background: linear-gradient(145deg, #8b5cf6, #4c1d95);
            clip-path: polygon(50% 0, 95% 18%, 90% 65%, 50% 100%, 10% 65%, 5% 18%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .shield-inner i {
            font-size: 42px;
            color: #fff;
            filter: drop-shadow(0 5px 5px rgba(0, 0, 0, .4));
        }

        .shield-shadow {
            position: absolute;
            width: 120px;
            height: 15px;
            bottom: 5px;
            background: rgba(0, 0, 0, .4);
            filter: blur(10px);
            border-radius: 50%;
            animation: shadowPulse 3s ease-in-out infinite;
        }

        .error-title {
            font-size: clamp(25px, 5vw, 38px);
            font-weight: 800;
            margin-bottom: 12px;
        }

        .error-description {
            max-width: 510px;
            margin: 0 auto 28px;
            color: #b6b3c7;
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
            background: #7c3aed;
            color: #fff;
            box-shadow: 0 7px 20px rgba(124, 58, 237, .3);
        }

        .home-btn:hover {
            background: #6d28d9;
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
            margin-top: 45px;
            font-size: 12px;
            color: #85849b;
        }

        .glow {
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: #8b5cf6;
            filter: blur(140px);
            opacity: .15;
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

        @keyframes shieldFloat {

            0%,
            100% {
                transform: translateY(0) rotateY(-8deg) rotateX(4deg);
            }

            50% {
                transform: translateY(-12px) rotateY(8deg) rotateX(-4deg);
            }
        }

        @keyframes shadowPulse {

            0%,
            100% {
                transform: scaleX(1);
                opacity: .7;
            }

            50% {
                transform: scaleX(.7);
                opacity: .3;
            }
        }

        @media (max-width: 575px) {
            body {
                padding: 20px 15px;
            }

            .error-number {
                letter-spacing: -5px;
            }

            .shield-scene {
                width: 160px;
                height: 160px;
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

            .shield-scene {
                height: 140px;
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

        <div class="error-number">403</div>

        <div class="shield-scene">

            <div class="shield-shadow"></div>

            <div class="shield">
                <div class="shield-inner">
                    <i class="bi bi-lock-fill"></i>
                </div>
            </div>

        </div>

        <h1 class="error-title">Access Forbidden!</h1>

        <p class="error-description">
            Sorry! You don't have permission to access this page.
            This area is restricted. Please contact the administrator
            if you believe this is a mistake.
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
