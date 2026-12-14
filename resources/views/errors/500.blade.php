<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Server Error | Automotive</title>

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
                radial-gradient(circle at 50% 35%, #512b39 0%, transparent 45%),
                linear-gradient(135deg, #160b17, #29131f 55%, #100a16);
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
            background: linear-gradient(180deg, #fff 10%, #ffb3a7 55%, #e34d63 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 15px 20px rgba(255, 70, 90, .25));
            margin-bottom: 15px;
        }

        .server-scene {
            position: relative;
            width: 220px;
            height: 185px;
            margin: 0 auto 25px;
            perspective: 800px;
        }

        .server-shadow {
            position: absolute;
            width: 170px;
            height: 22px;
            bottom: 5px;
            left: 25px;
            border-radius: 50%;
            background: rgba(0, 0, 0, .45);
            filter: blur(12px);
        }

        .server-stack {
            position: absolute;
            width: 125px;
            height: 145px;
            left: 48px;
            top: 10px;
            transform: rotateY(-18deg) rotateX(5deg);
            animation: serverFloat 3s ease-in-out infinite;
        }

        .server-unit {
            position: absolute;
            width: 125px;
            height: 42px;
            left: 0;
            border-radius: 8px;
            background: linear-gradient(145deg, #46546c, #202a3c);
            border: 2px solid #718099;
            box-shadow: 0 7px 0 #101827, 0 12px 18px rgba(0, 0, 0, .35);
        }

        .server-unit:nth-child(1) {
            top: 0;
        }

        .server-unit:nth-child(2) {
            top: 48px;
        }

        .server-unit:nth-child(3) {
            top: 96px;
        }

        .server-light {
            position: absolute;
            width: 8px;
            height: 8px;
            top: 15px;
            left: 14px;
            border-radius: 50%;
            background: #ff4d61;
            box-shadow: 0 0 12px #ff4d61;
            animation: blink 1s infinite alternate;
        }

        .server-line {
            position: absolute;
            width: 48px;
            height: 5px;
            top: 16px;
            left: 32px;
            border-radius: 5px;
            background: #71849e;
        }

        .server-slot {
            position: absolute;
            width: 17px;
            height: 5px;
            right: 10px;
            top: 16px;
            border-radius: 3px;
            background: #172131;
        }

        .warning-icon {
            position: absolute;
            top: 22px;
            right: 5px;
            font-size: 43px;
            color: #ff6879;
            filter: drop-shadow(0 8px 12px rgba(255, 60, 80, .3));
            animation: warningFloat 2.5s ease-in-out infinite;
        }

        .gear-icon {
            position: absolute;
            bottom: 20px;
            left: 5px;
            font-size: 35px;
            color: #a7b4c9;
            animation: gearSpin 9s linear infinite;
        }

        .error-title {
            font-size: clamp(25px, 5vw, 38px);
            font-weight: 800;
            margin-bottom: 12px;
        }

        .error-description {
            max-width: 550px;
            margin: 0 auto 28px;
            color: #c0aeb8;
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
            background: linear-gradient(135deg, #e34d63, #a92143);
            box-shadow: 0 7px 20px rgba(227, 77, 99, .25);
        }

        .home-btn:hover {
            color: #fff;
            transform: translateY(-4px);
            box-shadow: 0 12px 25px rgba(227, 77, 99, .4);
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
            color: #907e8a;
            font-size: 12px;
        }

        @keyframes serverFloat {

            0%,
            100% {
                transform: translateY(0) rotateY(-18deg) rotateX(5deg);
            }

            50% {
                transform: translateY(-12px) rotateY(-12deg) rotateX(8deg);
            }
        }

        @keyframes blink {
            from {
                opacity: .35;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes warningFloat {

            0%,
            100% {
                transform: translateY(0) rotate(-5deg);
            }

            50% {
                transform: translateY(-10px) rotate(5deg);
            }
        }

        @keyframes gearSpin {
            to {
                transform: rotate(360deg);
            }
        }

        @media (max-width: 575px) {
            body {
                padding: 20px 15px;
            }

            .error-code {
                letter-spacing: -6px;
            }

            .server-scene {
                transform: scale(.85);
                margin-bottom: 10px;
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

            .server-scene {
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

        <div class="error-code">500</div>

        <div class="server-scene">
            <div class="server-shadow"></div>

            <div class="server-stack">
                <div class="server-unit">
                    <span class="server-light"></span>
                    <span class="server-line"></span>
                    <span class="server-slot"></span>
                </div>

                <div class="server-unit">
                    <span class="server-light"></span>
                    <span class="server-line"></span>
                    <span class="server-slot"></span>
                </div>

                <div class="server-unit">
                    <span class="server-light"></span>
                    <span class="server-line"></span>
                    <span class="server-slot"></span>
                </div>
            </div>

            <i class="bi bi-exclamation-triangle-fill warning-icon"></i>
            <i class="bi bi-gear-fill gear-icon"></i>
        </div>

        <h1 class="error-title">Internal Server Error!</h1>

        <p class="error-description">
            Something went wrong on our server.
            Our technical team is working to fix the issue.
            Please try again in a few moments.
        </p>

        <div class="error-buttons">
            <a href="{{ route('home') }}" class="error-btn home-btn">
                <i class="bi bi-house-door-fill me-2"></i> Go to Homepage
            </a>

            <a href="javascript:window.location.reload()" class="error-btn back-btn">
                <i class="bi bi-arrow-clockwise me-2"></i> Try Again
            </a>
        </div>

        <div class="error-footer">
            &copy; {{ date('Y') }} Automotive. All Rights Reserved.
        </div>

    </div>

</body>

</html>
