<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Sign in to Sesna Universe</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" />
    <link href="<?= base_url('') ?>/assets-back/css/style.bundle.css" rel="stylesheet" type="text/css" />

    <style>
        * {
            font-family: 'Poppins', sans-serif;
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        body {
            background-color: #030712;
            color: #ffffff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        /* ============================================================
           1. BAGIAN BACKGROUND UTAMA (Mencegah Gambar Terpotong)
           ============================================================ */
        .stars-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background-image: url('<?= base_url('public/assets/bg.jpg') ?>');
            background-repeat: no-repeat;
            background-position: bottom center;
            /* Mengatur agar seluruh background pas di layar tanpa terpotong */
            background-size: 100% 100%;
            z-index: -1;
        }

        /* Overlay halus untuk mempertegas kontras card login */
        .bg-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: radial-gradient(circle at center, rgba(3, 7, 18, 0.1) 0%, rgba(3, 7, 18, 0.5) 100%);
            z-index: 0;
            pointer-events: none;
        }

        /* 2. Form Container Wrapper */
        .login-container {
            width: 100%;
            max-width: 420px;
            padding: 20px;
            text-align: center;
            position: relative;
            z-index: 2;
            margin-bottom: 20px;
        }

        /* 3. Logo & Canvas Wrapper */
        .sesna-logo-wrapper {
            position: relative;
            width: 280px;
            height: 200px;
            margin: 0 auto -25px auto;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Logo Diperkecil */
        .logo-img-inner {
            width: 130px;
            height: 130px;
            object-fit: contain;
            position: relative;
            z-index: 2;
        }

        /* Canvas Orbit Diperbesar */
        #sesnaOrbitCanvas {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 3;
            pointer-events: none;
        }

        /* 4. Card Dark Glassmorphism */
        .card-login {
            background: rgba(8, 15, 28, 0.75);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(0, 180, 255, 0.25);
            border-radius: 20px;
            padding: 30px 28px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.8),
                0 0 30px rgba(0, 150, 255, 0.15);
        }

        .login-title {
            font-size: 19px;
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 22px;
            letter-spacing: 0.3px;
        }

        /* 5. Custom Glowing Input Fields */
        .input-group-custom {
            position: relative;
            margin-bottom: 16px;
            text-align: left;
        }

        .input-field {
            width: 100%;
            background: rgba(5, 12, 24, 0.8) !important;
            border: 1.2px solid rgba(0, 140, 255, 0.35) !important;
            border-radius: 12px !important;
            color: #ffffff !important;
            padding: 13px 16px !important;
            font-size: 13.5px;
            outline: none;
            transition: all 0.3s ease;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.4);
        }

        .input-field:focus {
            border-color: #00a2ff !important;
            box-shadow: 0 0 12px rgba(0, 162, 255, 0.4), inset 0 2px 4px rgba(0, 0, 0, 0.5) !important;
        }

        .input-field::placeholder {
            color: #4a607a;
        }

        .pass-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            opacity: 0.6;
            transition: opacity 0.2s;
        }

        .pass-toggle:hover {
            opacity: 1;
        }

        /* 6. Glowing Rounded Button */
        .btn-submit-glow {
            width: 100%;
            padding: 12px;
            border: 1.5px solid #ff9900;
            border-radius: 25px;
            background: linear-gradient(90deg, #102a45 0%, #1a3f6d 100%);
            color: #ffffff;
            font-size: 14.5px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 8px;
            box-shadow: 0 0 15px rgba(255, 153, 0, 0.25);
            transition: all 0.3s ease;
        }

        .btn-submit-glow:hover {
            box-shadow: 0 0 22px rgba(255, 153, 0, 0.5);
            border-color: #ffcc00;
            transform: translateY(-1px);
        }

        /* Links */
        .link-text {
            display: block;
            color: #5c7b9d;
            font-size: 12.5px;
            margin-top: 16px;
            text-decoration: none;
            transition: color 0.2s;
        }

        .link-text:hover {
            color: #00a2ff;
        }

        .signup-text {
            font-size: 12.5px;
            color: #5c7b9d;
            margin-top: 10px;
        }

        .signup-text a {
            color: #ff9900;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>

<body>

    <!-- Layer Gambar Background -->
    <div class="stars-bg"></div>
    <div class="bg-overlay"></div>

    <div class="login-container">

        <!-- Sesna Universe Animated Orbit Logo Container -->
        <div class="sesna-logo-wrapper">
            <!-- Logo Image (Ukuran Diperkecil) -->
            <img src="<?= base_url('public/assets/logo.svg') ?>" alt="Sesna Logo" class="logo-img-inner" />

            <!-- Orbit Canvas Layer (Ukuran Ring Diperbesar) -->
            <canvas id="sesnaOrbitCanvas"></canvas>
        </div>

        <!-- Main Card Form -->
        <div class="card-login">
            <div class="login-title">Sign in to Sesna Universe</div>

            <?= session()->getFlashdata('message'); ?>

            <form action="<?= base_url('backoffice/login') ?>" method="POST">

                <div class="input-group-custom">
                    <input class="input-field" required placeholder="Username or Email" id="username" type="text" name="username" autocomplete="off" />
                </div>

                <div class="input-group-custom">
                    <input type="password" id="id_password" required class="input-field" name="password" placeholder="Password" autocomplete="off" />
                    <span class="pass-toggle" onclick="togglePassword()">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4a607a" stroke-width="2">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </span>
                </div>

                <button type="submit" class="btn-submit-glow">
                    Masuk
                </button>

                <a href="#" class="link-text">Forgot Password?</a>
                <div class="signup-text">Don't have an account? <a href="#">Sign Up</a></div>

            </form>
        </div>

    </div>

    <script>
        function togglePassword() {
            const pwd = document.getElementById('id_password');
            pwd.type = pwd.type === 'password' ? 'text' : 'password';
        }

        (function() {
            const canvas = document.getElementById('sesnaOrbitCanvas');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');

            let angle = 0;
            const config = {
                speed: 1.5,
                tiltX: 62,
                /* Derajat kemiringan vertikal */
                tiltY: -18,
                /* Derajat rotasi horizontal */
                glow: 80,
                particles: 3,
                c1: '#00D2FF',
                c2: '#FF9900'
            };

            function resize() {
                const dpr = window.devicePixelRatio || 1;
                canvas.width = canvas.clientWidth * dpr;
                canvas.height = canvas.clientHeight * dpr;
                ctx.scale(dpr, dpr);
            }
            resize();
            window.addEventListener('resize', resize);

            function draw() {
                const w = canvas.clientWidth;
                const h = canvas.clientHeight;
                const cx = w / 2;
                const cy = h / 2;

                /* Radius ring orbit dinaikkan menjadi 0.46 agar melingkar lebih luas dari logo */
                const radius = Math.min(w, h) * 0.46;

                ctx.clearRect(0, 0, w, h);
                angle += 0.015 * config.speed;

                ctx.save();
                ctx.translate(cx, cy);
                ctx.rotate((config.tiltY * Math.PI) / 180);

                const rx = radius;
                const ry = radius * Math.cos((config.tiltX * Math.PI) / 180);

                ctx.shadowBlur = (config.glow / 100) * 20;
                ctx.shadowColor = config.c1;

                const grad = ctx.createLinearGradient(-rx, 0, rx, 0);
                grad.addColorStop(0, config.c1);
                grad.addColorStop(0.5, config.c2);
                grad.addColorStop(1, config.c1);

                ctx.beginPath();
                ctx.ellipse(0, 0, rx, ry, 0, 0, Math.PI * 2);
                ctx.lineWidth = 3;
                ctx.strokeStyle = grad;
                ctx.stroke();

                for (let i = 0; i < config.particles; i++) {
                    const pAngle = angle + (i * (Math.PI * 2 / config.particles));
                    const px = rx * Math.cos(pAngle);
                    const py = ry * Math.sin(pAngle);

                    ctx.save();
                    ctx.translate(px, py);
                    const flare = ctx.createRadialGradient(0, 0, 0, 0, 0, 12);
                    flare.addColorStop(0, '#FFFFFF');
                    flare.addColorStop(0.4, i % 2 === 0 ? config.c1 : config.c2);
                    flare.addColorStop(1, 'transparent');

                    ctx.fillStyle = flare;
                    ctx.beginPath();
                    ctx.arc(0, 0, 12, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.restore();
                }

                ctx.restore();
                requestAnimationFrame(draw);
            }
            draw();
        })();
    </script>

</body>

</html>