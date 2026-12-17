<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Sign in · HRIS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="robots" content="noindex, nofollow" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600&display=swap" />

    <style>
        :root {
            --bg: #050912;
            --frame: #070d18;
            --card: rgba(18, 30, 48, .78);
            --line: rgba(255, 255, 255, .07);
            --text: #eef5ff;
            --muted: #899bb3;
            --accent: #8fc5ff;
            --ok: #8fe3b4;
            --off: #ff9aa8;
            --wait: #ffd08a;
        }

        * {
            font-family: 'Outfit', sans-serif;
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
        }

        body {
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            min-height: 100dvh;
            padding: 16px;
            display: flex;
        }

        /* ===== FRAME ===== */
        .frame {
            position: relative;
            flex: 1;
            border-radius: 26px;
            background: var(--frame);
            border: 1px solid var(--line);
            overflow: hidden;
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 44px;
            padding: 48px 56px;
            isolation: isolate;
        }

        .frame::before,
        .frame::after {
            content: "";
            position: absolute;
            z-index: -1;
        }

        .frame::before {
            top: -160px;
            left: -120px;
            width: 760px;
            height: 320px;
            background: radial-gradient(ellipse at center, rgba(143, 197, 255, .85) 0%, rgba(77, 143, 240, .35) 40%, transparent 70%);
            filter: blur(40px);
            animation: glow 8s ease-in-out infinite alternate;
        }

        .frame::after {
            right: -140px;
            bottom: -180px;
            width: 700px;
            height: 360px;
            background: radial-gradient(ellipse at center, rgba(77, 143, 240, .45) 0%, transparent 70%);
            filter: blur(50px);
        }

        @keyframes glow {
            from {
                opacity: .75;
                transform: translateX(0);
            }

            to {
                opacity: 1;
                transform: translateX(30px);
            }
        }

        /* ===== LEFT: FORM ===== */
        .left {
            background: linear-gradient(180deg, rgba(11, 20, 34, .92), rgba(8, 15, 27, .92));
            border: 1px solid var(--line);
            border-radius: 18px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 48px 32px;
        }

        .form-wrap {
            width: 100%;
            max-width: 380px;
        }

        .brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 30px;
        }

        .brand img {
            width: 38px;
            height: 38px;
            object-fit: contain;
        }

        .brand span {
            font-size: 13px;
            letter-spacing: 2.2px;
            text-transform: uppercase;
            color: var(--muted);
            font-weight: 500;
        }

        h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 500;
            text-align: center;
            letter-spacing: .2px;
        }

        .sub {
            margin: 10px auto 30px;
            text-align: center;
            font-size: 16px;
            line-height: 1.45;
            color: #cbd9eb;
            font-weight: 300;
            max-width: 330px;
        }

        label {
            display: block;
            font-size: 14.5px;
            margin: 0 0 7px;
            color: #e2edf9;
            font-weight: 400;
        }

        .field {
            position: relative;
            margin-bottom: 18px;
        }

        .input {
            width: 100%;
            height: 46px;
            padding: 0 14px;
            background: #101c2c;
            border: 1px solid rgba(255, 255, 255, .06);
            border-radius: 10px;
            color: var(--text);
            font-size: 14.5px;
            font-weight: 300;
            outline: none;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }

        .input::placeholder {
            color: #58708d;
        }

        .input:focus {
            border-color: rgba(143, 197, 255, .7);
            background: #132238;
            box-shadow: 0 0 0 3px rgba(143, 197, 255, .14);
        }

        .input:-webkit-autofill {
            -webkit-text-fill-color: var(--text);
            -webkit-box-shadow: 0 0 0 40px #101c2c inset;
            caret-color: var(--text);
        }

        .field .input.has-toggle {
            padding-right: 46px;
        }

        .pass-toggle {
            position: absolute;
            right: 6px;
            bottom: 6px;
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            background: none;
            border: 0;
            border-radius: 8px;
            cursor: pointer;
            opacity: .6;
            transition: opacity .2s;
        }

        .pass-toggle:hover {
            opacity: 1;
        }

        .pass-toggle svg {
            stroke: #93abc7;
        }

        .pass-toggle .eye-off {
            display: none;
        }

        .pass-toggle.on .eye {
            display: none;
        }

        .pass-toggle.on .eye-off {
            display: block;
        }

        .row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: -2px 0 22px;
            font-size: 13.5px;
        }

        .check {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--muted);
            cursor: pointer;
            margin: 0;
            font-size: 13.5px;
        }

        .check input {
            appearance: none;
            -webkit-appearance: none;
            width: 16px;
            height: 16px;
            border-radius: 5px;
            border: 1px solid rgba(255, 255, 255, .18);
            background: #101c2c;
            display: grid;
            place-items: center;
            cursor: pointer;
            margin: 0;
        }

        .check input:checked {
            background: var(--accent);
            border-color: var(--accent);
        }

        .check input:checked::after {
            content: "";
            width: 4px;
            height: 8px;
            border: solid #0b2345;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg) translate(-1px, -1px);
        }

        .row a {
            color: var(--accent);
            text-decoration: none;
        }

        .row a:hover {
            text-decoration: underline;
        }

        .btn {
            width: 100%;
            height: 48px;
            border: 0;
            border-radius: 10px;
            background: var(--accent);
            color: #0b2345;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: background .2s, transform .15s, box-shadow .2s;
            box-shadow: 0 8px 24px -8px rgba(143, 197, 255, .55);
        }

        .btn:hover {
            background: #afd5ff;
            transform: translateY(-1px);
        }

        .btn:active {
            transform: translateY(0);
        }

        .btn.loading {
            pointer-events: none;
            opacity: .85;
        }

        .btn.loading span::after {
            content: "";
            display: inline-block;
            width: 13px;
            height: 13px;
            margin-left: 9px;
            vertical-align: -2px;
            border: 2px solid rgba(11, 35, 69, .3);
            border-top-color: #0b2345;
            border-radius: 50%;
            animation: spin .7s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .secure {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            margin-top: 26px;
            padding: 12px 14px;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: rgba(255, 255, 255, .02);
            font-size: 12.5px;
            line-height: 1.5;
            color: var(--muted);
            font-weight: 300;
        }

        .secure svg {
            flex: none;
            margin-top: 2px;
            stroke: var(--accent);
        }

        .legal {
            margin: 22px 0 0;
            text-align: center;
            font-size: 12.5px;
            color: #677e9a;
            font-weight: 300;
        }

        .legal a {
            color: #cbe2ff;
            text-decoration: underline;
        }

        .left .alert {
            font-size: 13px;
            padding: 10px 12px;
            border-radius: 10px;
            margin-bottom: 16px;
            background: rgba(255, 154, 168, .1);
            border: 1px solid rgba(255, 154, 168, .3);
            color: #ffc1ca;
        }

        /* ===== RIGHT: SHOWCASE ===== */
        .right {
            position: relative;
            border-radius: 18px;
            border: 1px solid var(--line);
            background:
                radial-gradient(ellipse 80% 45% at 50% 108%, rgba(143, 197, 255, .75) 0%, rgba(77, 143, 240, .25) 45%, transparent 75%),
                linear-gradient(180deg, #0a1422 0%, #080f1b 100%);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            padding: 36px 36px 40px;
        }

        .stage {
            position: relative;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 340px;
        }

        .gcard {
            background: var(--card);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, .09);
            border-radius: 16px;
            box-shadow: 0 24px 50px -20px rgba(0, 0, 0, .8), inset 0 1px 0 rgba(255, 255, 255, .05);
        }

        /* --- card 1: attendance --- */
        .c-attend {
            position: relative;
            width: 78%;
            padding: 18px 20px 30px;
            animation: floaty 7s ease-in-out infinite;
        }

        .c-title {
            font-size: 12.5px;
            color: #cbd9eb;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .c-title small {
            font-size: 11px;
            color: var(--muted);
        }

        .big {
            font-size: 34px;
            font-weight: 400;
            color: var(--accent);
            margin: 4px 0 0;
            letter-spacing: .3px;
        }

        .big em {
            font-style: normal;
            font-size: 12px;
            color: var(--ok);
            margin-left: 8px;
            vertical-align: middle;
        }

        .chart {
            display: block;
            width: 100%;
            height: 86px;
            margin-top: 6px;
            overflow: visible;
        }

        .chart .line {
            fill: none;
            stroke: var(--accent);
            stroke-width: 2.2;
            stroke-linecap: round;
            stroke-dasharray: 1;
            stroke-dashoffset: 1;
            animation: draw 2.6s .4s ease forwards;
        }

        @keyframes draw {
            to {
                stroke-dashoffset: 0;
            }
        }

        .chart .area {
            fill: url(#areaG);
            opacity: 0;
            animation: fadeIn 1.2s 1.6s ease forwards;
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
            }
        }

        .chart .dot {
            fill: var(--accent);
            stroke: #102a48;
            stroke-width: 3;
            opacity: 0;
            animation: fadeIn .6s 2.6s ease forwards;
        }

        .days {
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            color: #677e9a;
            margin-top: 4px;
        }

        .chip {
            position: absolute;
            top: -16px;
            right: -34px;
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 8px 12px;
            font-size: 11.5px;
            color: #d7e8fa;
            white-space: nowrap;
            border-radius: 12px;
            background: rgba(17, 32, 51, .92);
            border: 1px solid rgba(255, 255, 255, .1);
            box-shadow: 0 16px 30px -12px rgba(0, 0, 0, .8);
            animation: floaty 6s -2s ease-in-out infinite;
        }

        .chip b {
            font-weight: 500;
        }

        .chip small {
            color: var(--muted);
            font-size: 10.5px;
        }

        .pulse {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--ok);
            box-shadow: 0 0 0 0 rgba(143, 227, 180, .6);
            animation: ping 2s infinite;
        }

        @keyframes ping {
            70% {
                box-shadow: 0 0 0 8px rgba(143, 227, 180, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(143, 227, 180, 0);
            }
        }

        /* --- card 2: leave requests --- */
        .c-leave {
            align-self: flex-end;
            width: 86%;
            margin-top: -8px;
            padding: 16px 18px 10px;
            position: relative;
            z-index: 2;
            animation: floaty 8s -3s ease-in-out infinite;
        }

        .u-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
        }

        .u-head .t {
            font-size: 13px;
            color: #e2edf9;
        }

        .u-head .t small {
            color: var(--muted);
            font-size: 11px;
            margin-left: 6px;
        }

        .add {
            font-size: 11px;
            padding: 5px 10px;
            border-radius: 8px;
            background: rgba(143, 197, 255, .16);
            color: var(--accent);
            border: 1px solid rgba(143, 197, 255, .3);
            white-space: nowrap;
        }

        .u-row {
            display: grid;
            grid-template-columns: 30px 1fr auto;
            align-items: center;
            gap: 10px;
            padding: 8px 0;
            border-top: 1px solid rgba(255, 255, 255, .06);
            font-size: 12px;
        }

        .av {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 11px;
            font-weight: 500;
            color: #0b2345;
            background: linear-gradient(135deg, #afd5ff, #4d8ff0);
        }

        .av.b {
            background: linear-gradient(135deg, #a9d6ff, #6e9df0);
        }

        .av.c {
            background: linear-gradient(135deg, #ffd1a8, #f09a6e);
        }

        .av.d {
            background: linear-gradient(135deg, #b6f0d0, #6ec9a0);
        }

        .u-name {
            line-height: 1.25;
            color: #e4effc;
        }

        .u-name small {
            display: block;
            color: var(--muted);
            font-size: 10.5px;
        }

        .pill {
            font-size: 10.5px;
            padding: 3px 9px;
            border-radius: 20px;
            border: 1px solid;
        }

        .pill.on {
            color: var(--ok);
            border-color: rgba(143, 227, 180, .35);
            background: rgba(143, 227, 180, .08);
        }

        .pill.wait {
            color: var(--wait);
            border-color: rgba(255, 208, 138, .35);
            background: rgba(255, 208, 138, .08);
        }

        .pill.off {
            color: var(--off);
            border-color: rgba(255, 154, 168, .35);
            background: rgba(255, 154, 168, .08);
        }

        @keyframes floaty {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-6px);
            }
        }

        .pitch {
            text-align: center;
            margin-top: 34px;
        }

        .pitch h2 {
            margin: 0 0 10px;
            font-size: 21px;
            font-weight: 500;
            line-height: 1.3;
            color: #f1f7ff;
        }

        .pitch p {
            margin: 0 auto 14px;
            max-width: 430px;
            font-size: 14px;
            line-height: 1.55;
            color: rgba(230, 226, 247, .6);
            font-weight: 300;
        }

        .tags {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 8px;
        }

        .tags span {
            font-size: 11.5px;
            padding: 5px 12px;
            border-radius: 20px;
            color: #ddd7ff;
            background: rgba(255, 255, 255, .06);
            border: 1px solid rgba(255, 255, 255, .1);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1100px) {
            .frame {
                padding: 32px;
                gap: 28px;
            }

            .chip {
                right: -10px;
            }
        }

        @media (max-width: 900px) {
            body {
                padding: 0;
            }

            .frame {
                grid-template-columns: 1fr;
                border-radius: 0;
                border: 0;
                padding: 18px;
            }

            .right {
                display: none;
            }

            .left {
                padding: 36px 20px;
                background: rgba(11, 20, 34, .8);
            }

            h1 {
                font-size: 25px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                animation: none !important;
            }

            .chart .line {
                stroke-dashoffset: 0;
            }

            .chart .area,
            .chart .dot {
                opacity: 1;
            }
        }
    </style>
</head>

<body>

    <main class="frame">

        <!-- ================= LEFT: LOGIN FORM ================= -->
        <section class="left">
            <div class="form-wrap">

                <div class="brand">
                    <img src="<?= base_url('public/assets/logo.svg') ?>" alt="Logo" />
                    <span>Sesna HRIS</span>
                </div>

                <h1>Sign in to HRIS</h1>
                <p class="sub">Manage employees, attendance, leave, and payroll in one place.</p>

                <?= session()->getFlashdata('message'); ?>

                <form action="<?= base_url('Backoffice/login') ?>" method="POST" id="loginForm">

                    <div class="field">
                        <label for="username">Username or Work Email</label>
                        <input class="input" required id="username" type="text" name="username" placeholder="Enter your username or work email" autocomplete="username" autofocus />
                    </div>

                    <div class="field">
                        <label for="id_password">Password</label>
                        <input class="input has-toggle" required id="id_password" type="password" name="password" placeholder="Enter your password" autocomplete="current-password" />
                        <button type="button" class="pass-toggle" id="passToggle" aria-label="Show password">
                            <svg class="eye" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                            <svg class="eye-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"></path>
                                <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"></path>
                                <line x1="1" y1="1" x2="23" y2="23"></line>
                            </svg>
                        </button>
                    </div>

                    <div class="row">
                        <label class="check"><input type="checkbox" name="remember" value="1" /> Remember me</label>
                        <a href="#">Forgot password?</a>
                    </div>

                    <button type="submit" class="btn" id="btnSubmit"><span>Sign in</span></button>
                </form>

                <div class="secure">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    </svg>
                    <div>Authorized personnel only. Employee data is confidential, and all login activity is recorded. Contact HR if you need access.</div>
                </div>

                <p class="legal">By signing in, you agree to our <a href="#">Privacy Policy</a></p>
            </div>
        </section>

        <!-- ================= RIGHT: FEATURE PREVIEW ================= -->
        <aside class="right" aria-hidden="true">

            <div class="stage">

                <div class="gcard c-attend">
                    <div class="chip">
                        <span class="pulse"></span>
                        <div><b>Check-in successful</b><br><small>Head Office &bull; 07:58</small></div>
                    </div>

                    <div class="c-title">Attendance <small>This week</small></div>
                    <div class="big">95.2%<em>&#9650; 3.1%</em></div>

                    <svg class="chart" viewBox="0 0 300 90" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="areaG" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0" stop-color="#8fc5ff" stop-opacity=".35" />
                                <stop offset="1" stop-color="#8fc5ff" stop-opacity="0" />
                            </linearGradient>
                        </defs>
                        <path class="area" d="M0,62 C22,44 34,74 58,60 S92,30 114,50 S152,78 178,56 S216,30 242,42 S278,20 300,8 L300,90 L0,90 Z" />
                        <path class="line" pathLength="1" d="M0,62 C22,44 34,74 58,60 S92,30 114,50 S152,78 178,56 S216,30 242,42 S278,20 300,8" />
                        <circle class="dot" cx="300" cy="8" r="5" />
                    </svg>
                    <div class="days"><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span></div>
                </div>

                <div class="gcard c-leave">
                    <div class="u-head">
                        <div class="t">Leave requests <small>248 employees</small></div>
                        <span class="add">3 pending</span>
                    </div>

                    <div class="u-row">
                        <div class="av">DL</div>
                        <div class="u-name">Dewi Lestari<small>Annual leave &bull; 22–24 Dec</small></div>
                        <span class="pill on">Approved</span>
                    </div>

                    <div class="u-row">
                        <div class="av b">BS</div>
                        <div class="u-name">Budi Santoso<small>Sick leave &bull; 16 Dec</small></div>
                        <span class="pill wait">Pending</span>
                    </div>

                    <div class="u-row">
                        <div class="av c">RP</div>
                        <div class="u-name">Rina Pratama<small>Personal leave &bull; 18 Dec</small></div>
                        <span class="pill off">Rejected</span>
                    </div>

                    <div class="u-row">
                        <div class="av d">AW</div>
                        <div class="u-name">Andi Wijaya<small>Business trip &bull; 21–23 Dec</small></div>
                        <span class="pill on">Approved</span>
                    </div>
                </div>
            </div>

            <div class="pitch">
                <h2>One platform for<br>all your HR operations</h2>
                <p>Manage employee data, track attendance, approve leave requests, and run payroll from a single dashboard.</p>
                <div class="tags">
                    <span>Employee data</span>
                    <span>Attendance</span>
                    <span>Leave &amp; permits</span>
                    <span>Payroll</span>
                </div>
            </div>
        </aside>

    </main>

    <script>
        (function() {
            var pwd = document.getElementById('id_password');
            var toggle = document.getElementById('passToggle');
            toggle.addEventListener('click', function() {
                var show = pwd.type === 'password';
                pwd.type = show ? 'text' : 'password';
                toggle.classList.toggle('on', show);
            });

            var form = document.getElementById('loginForm');
            var btn = document.getElementById('btnSubmit');
            form.addEventListener('submit', function() {
                btn.classList.add('loading');
            });
        })();
    </script>

</body>

</html>