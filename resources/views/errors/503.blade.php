<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>503 - Service Unavailable | Automotive</title>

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
                radial-gradient(circle at 50% 35%, #35402c 0%, transparent 45%),
                linear-gradient(135deg, #10170e, #1d281b 55%, #0b120b);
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
            background: linear-gradient(180deg, #fff 10%, #d3e9a4 55%, #83b83c 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 15px 20px rgba(131, 184, 60, .25));
            margin-bottom: 15px;
        }

        .maintenance-scene {
            position: relative;
            width: 230px;
            height: 190px;
            margin: 0 auto 25px;
            perspective: 800px;
        }

        .maintenance-shadow {
            position: absolute;
            width: 170px;
            height: 22px;
            bottom: 5px;
            left: 30px;
            border-radius: 50%;
            background: rgba(0, 0, 0, .45);
            filter: blur(12px);
        }

        .maintenance-box {
            position: absolute;
            width: 135px;
            height: 125px;
            left: 47px;
            top: 20px;
            border-radius: 14px;
            background: linear-gradient(145deg, #d7e5b9, #719b43);
            border: 3px solid #e4f2c8;
            box-shadow:
                0 12px 0 #46652d,
                0 25px 30px rgba(0, 0, 0, .4),
                inset 0 5px 12px rgba(255, 255, 255, .4);
            transform: rotateY(-18deg) rotateX(5deg);
            animation: boxFloat 3s ease-in-out infinite;
        }

        .box-top {
            position: absolute;
            width: 100%;
            height: 25px;
            top: -3px;
            left: 0;
            border-radius: 12px 12px 0 0;
            background: linear-gradient(90deg, #eff8db, #b9d58c);
            border-bottom: 2px solid #8cac61;
        }

        .box-icon {
            position: absolute;
            top: 39px;
            left: 38px;
            color: #355324;
            font-size: 49px;
            filter: drop-shadow(0 4px 2px rgba(0, 0, 0, .15));
        }

        .tool-icon {
            position: absolute;
            color: #c7e99a;
            font-size: 36px;
            filter: drop-shadow(0 7px 10px rgba(0, 0, 0, .3));
            animation: toolFloat 3s ease-in-out infinite;
        }

        .tool-icon.one {
            top: 5px;
            right: 0;
        }

        .tool-icon.two {
            bottom: 22px;
            left: 0;
            animation-delay: 1s;
        }

        .spark {
            position: absolute;
            color: #f4d77a;
            font-size: 20px;
            animation: sparkle 2s ease-in-out infinite;
        }

        .spark.one {
            top: 15px;
            left: 15px;
        }

        .spark.two {
            top: 65px;
            right: 0;
            animation-delay: .7s;
        }

        .spark.three {
            bottom: 20px;
            right: 20px;
            animation-delay: 1.2s;
        }

        .error-title {
            font-size: clamp(25px, 5vw, 38px);
            font-weight: 800;
            margin-bottom: 12px;
        }

        .error-description {
            max-width: 550px;
            margin: 0 auto 28px;
            color: #b8c5aa;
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
            background: linear-gradient(135deg, #83b83c, #527d25);
            box-shadow: 0 7px 20px rgba(131, 184, 60, .25);
        }

        .home-btn:hover {
            color: #fff;
            transform: translateY(-4px);
            box-shadow: 0 12px 25px rgba(131, 184, 60, .4);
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
            color: #84927a;
            font-size: 12px;
        }

        @keyframes boxFloat {

            0%,
            100% {
                transform: translateY(0) rotateY(-18deg) rotateX(5deg);
            }

            50% {
                transform: translateY(-12px) rotateY(-12deg) rotateX(8deg);
            }
        }

        @keyframes toolFloat {

            0%,
            100% {
                transform: translateY(0) rotate(-5deg);
            }

            50% {
                transform: translateY(-12px) rotate(8deg);
            }
        }

        @keyframes sparkle {

            0%,
            100% {
                opacity: .35;
                transform: scale(.8) rotate(0deg);
            }

            50% {
                opacity: 1;
                transform: scale(1.3) rotate(45deg);
            }
        }

        @media (max-width: 575px) {
            body {
                padding: 20px 15px;
            }

            .error-code {
                letter-spacing: -6px;
            }

            .maintenance-scene {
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

            .maintenance-scene {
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

        <div class="error-code">503</div>

        <div class="maintenance-scene">
            <div class="maintenance-shadow"></div>

            <div class="maintenance-box">
                <div class="box-top"></div>
                <i class="bi bi-tools box-icon"></i>
            </div>

            <i class="bi bi-wrench-adjustable tool-icon one"></i>
            <i class="bi bi-gear-fill tool-icon two"></i>

            <i class="bi bi-stars spark one"></i>
            <i class="bi bi-stars spark two"></i>
            <i class="bi bi-stars spark three"></i>
        </div>

        <h1 class="error-title">We'll Be Back Soon!</h1>

        <p class="error-description">
            {{ $maintenanceMessage ?? 'Our website is currently undergoing scheduled maintenance. Please check back again shortly.' }}
        </p>

        <div class="error-buttons">
            <a href="{{ route('home') }}" class="error-btn home-btn">
                <i class="bi bi-house-door-fill me-2"></i> Go to Homepage
            </a>

            <a href="javascript:window.location.reload()" class="error-btn back-btn">
                <i class="bi bi-arrow-clockwise me-2"></i> Check Again
            </a>
        </div>

        <div class="error-footer">
            &copy; {{ date('Y') }} Automotive. All Rights Reserved.
        </div>

    </div>

</body>

</html>
