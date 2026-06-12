<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel</title>
    <style>
        :root {
            color-scheme: dark;
            --mist: rgba(230, 244, 236, 0.68);
            --shadow: rgba(5, 20, 18, 0.82);
            --glass: rgba(255, 255, 255, 0.12);
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            height: 100%;
            margin: 0;
        }

        body {
            overflow: hidden;
            background: #061411;
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #f8fff8;
        }

        .scene {
            position: fixed;
            inset: 0;
            display: grid;
            place-items: center;
            isolation: isolate;
            background:
                radial-gradient(circle at 50% 58%, rgba(24, 68, 55, 0.18), transparent 0 32%),
                radial-gradient(circle at 68% 42%, rgba(34, 92, 116, 0.12), transparent 0 28%),
                #000;
            transform: scale(1.018);
            animation: slow-drift 28s ease-in-out infinite alternate;
        }

        .scene::before {
            content: "";
            position: absolute;
            inset: -12%;
            z-index: -1;
            background:
                radial-gradient(circle at 44% 58%, rgba(244, 255, 246, 0.22), transparent 0 13%, rgba(190, 239, 217, 0.08) 18%, transparent 37%),
                radial-gradient(circle at 62% 44%, rgba(198, 237, 255, 0.16), transparent 0 9%, rgba(255, 255, 255, 0.06) 15%, transparent 34%),
                repeating-radial-gradient(circle at 50% 58%, rgba(255, 255, 255, 0.18) 0 1px, transparent 2px 34px);
            opacity: 0.88;
            filter: blur(2.6px) saturate(1.7) contrast(1.22);
            mix-blend-mode: color-dodge;
            transform-origin: 50% 58%;
            animation: broad-ripple 6.8s cubic-bezier(.28, 0, .16, 1) infinite;
        }

        .scene::after {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(110deg, transparent 0 24%, rgba(255, 255, 255, 0.11) 34%, transparent 44% 100%),
                radial-gradient(circle at 50% 56%, transparent 0 24%, rgba(255, 255, 255, 0.14) 28%, transparent 35%),
                linear-gradient(180deg, rgba(7, 26, 21, 0.08), rgba(0, 4, 6, 0.46));
            opacity: 0.96;
            mix-blend-mode: hard-light;
            filter: blur(1.4px) saturate(1.35);
            animation: surface-swell 4.8s ease-in-out infinite alternate;
        }

        .ripples {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            opacity: 1;
            filter: blur(0.55px) saturate(1.6) contrast(1.2);
            mix-blend-mode: color-dodge;
            pointer-events: none;
        }

        .shockwave {
            position: absolute;
            inset: -10%;
            z-index: 1;
            pointer-events: none;
            opacity: 0.62;
            background:
                repeating-radial-gradient(circle at 50% 58%,
                    transparent 0 28px,
                    rgba(230, 255, 236, 0.26) 31px 34px,
                    transparent 40px 76px),
                repeating-radial-gradient(circle at 47% 61%,
                    transparent 0 54px,
                    rgba(133, 245, 255, 0.16) 58px 62px,
                    transparent 70px 124px);
            filter: blur(2px) saturate(1.8);
            mix-blend-mode: screen;
            transform-origin: 50% 58%;
            animation: shock-pulse 3.4s ease-in-out infinite;
        }

        .grain {
            position: absolute;
            inset: 0;
            z-index: 2;
            pointer-events: none;
            opacity: 0.16;
            background-image:
                linear-gradient(rgba(255,255,255,0.07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.05) 1px, transparent 1px);
            background-size: 4px 4px;
            mix-blend-mode: soft-light;
        }

        .title {
            position: relative;
            z-index: 3;
            width: min(88vw, 760px);
            padding: 0 24px;
            text-align: center;
        }

        .title h1 {
            margin: 0;
            font-size: clamp(40px, 9vw, 112px);
            line-height: 0.92;
            font-weight: 700;
            letter-spacing: 0;
            text-shadow: 0 12px 44px rgba(0, 0, 0, 0.5);
        }

        .title p {
            margin: 18px auto 0;
            max-width: 540px;
            color: rgba(248, 255, 248, 0.82);
            font-size: clamp(15px, 2.3vw, 19px);
            line-height: 1.75;
            text-shadow: 0 8px 26px rgba(0, 0, 0, 0.45);
        }

        .nav {
            position: fixed;
            top: 54px;
            left: 50%;
            z-index: 4;
            display: flex;
            gap: clamp(10px, 3vw, 34px);
            align-items: center;
            transform: translateX(-50%);
            font-family: inherit;
            font-size: clamp(15px, 1.6vw, 18px);
            font-weight: 500;
            letter-spacing: 0;
            text-transform: none;
        }

        .nav a,
        .nav span {
            display: inline-flex;
            min-height: 44px;
            align-items: center;
            justify-content: center;
            padding: 0 12px;
            color: rgba(248, 255, 248, 0.72);
            text-decoration: none;
            text-shadow: 0 6px 22px rgba(0, 0, 0, 0.75);
            transition: color 180ms ease, text-shadow 180ms ease, transform 180ms ease;
            -webkit-tap-highlight-color: transparent;
        }

        .nav a:hover,
        .nav a:focus-visible {
            color: #ffffff;
            text-shadow: 0 0 18px rgba(160, 255, 226, 0.78), 0 8px 28px rgba(0, 0, 0, 0.9);
            transform: translateY(-1px);
            outline: none;
        }

        @keyframes slow-drift {
            from {
                filter: saturate(1.06) contrast(1.03);
            }

            to {
                filter: saturate(1.2) contrast(1.08);
            }
        }

        @keyframes broad-ripple {
            0% {
                transform: scale(0.78) rotate(-2deg);
                opacity: 0.2;
            }

            48% {
                opacity: 0.95;
            }

            100% {
                transform: scale(1.52) rotate(2deg);
                opacity: 0.12;
            }
        }

        @keyframes surface-swell {
            from {
                transform: translate3d(-3%, 2%, 0) scale(1.04) skewX(-1deg);
                filter: blur(0.4px) contrast(1.08);
            }

            to {
                transform: translate3d(3%, -2%, 0) scale(1.14) skewX(1deg);
                filter: blur(3px) contrast(1.26);
            }
        }

        @keyframes shock-pulse {
            0% {
                transform: scale(0.82) rotate(0deg);
                opacity: 0.28;
            }

            42% {
                opacity: 0.78;
            }

            100% {
                transform: scale(1.34) rotate(5deg);
                opacity: 0.18;
            }
        }

        @media (max-width: 640px) {
            .nav {
                top: 36px;
                width: auto;
                justify-content: center;
                gap: 14px;
                font-size: 24px;
            }

            .nav a,
            .nav span {
                min-width: 76px;
                min-height: 54px;
                padding: 0 10px;
            }

            .title {
                width: min(86vw, 420px);
                padding: 22px 20px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .scene,
            .scene::before,
            .scene::after {
                animation: none;
            }

            .ripples {
                display: none;
            }
        }
    </style>
</head>
<body>
    <main class="scene" aria-label="Natural Laravel welcome screen">
        <nav class="nav" aria-label="Primary navigation">
            <span>Blog</span>
            <a href="https://github.com/xphiilox" target="_blank" rel="noopener noreferrer">Github</a>
            <span>Music</span>
        </nav>
        <canvas class="ripples" aria-hidden="true"></canvas>
        <div class="shockwave" aria-hidden="true"></div>
        <div class="grain" aria-hidden="true"></div>
        <section class="title">
            <h1>Lucid Journal</h1>
            <p>Clarify my thoughts, one day at a time.</p>
        </section>
    </main>

    <script>
        const canvas = document.querySelector('.ripples');
        const ctx = canvas.getContext('2d');
        const ripples = [
            { x: 0.48, y: 0.58, delay: 0, speed: 0.118, alpha: 0.76 },
            { x: 0.62, y: 0.50, delay: 0.21, speed: 0.094, alpha: 0.58 },
            { x: 0.36, y: 0.66, delay: 0.43, speed: 0.108, alpha: 0.54 },
            { x: 0.52, y: 0.44, delay: 0.68, speed: 0.086, alpha: 0.46 },
            { x: 0.72, y: 0.72, delay: 0.78, speed: 0.102, alpha: 0.36 },
        ];

        let width = 0;
        let height = 0;
        let start = performance.now();

        function resize() {
            const dpr = Math.min(window.devicePixelRatio || 1, 2);
            width = window.innerWidth;
            height = window.innerHeight;
            canvas.width = Math.floor(width * dpr);
            canvas.height = Math.floor(height * dpr);
            canvas.style.width = `${width}px`;
            canvas.style.height = `${height}px`;
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        }

        function draw(now) {
            const elapsed = (now - start) / 1000;
            const maxRadius = Math.hypot(width, height) * 0.72;

            ctx.clearRect(0, 0, width, height);
            ctx.lineWidth = Math.max(2, Math.min(width, height) * 0.006);
            ctx.shadowColor = 'rgba(212, 255, 232, 0.52)';
            ctx.shadowBlur = Math.max(12, Math.min(width, height) * 0.03);

            for (const ripple of ripples) {
                const cycle = ((elapsed * ripple.speed) + ripple.delay) % 1;
                const radius = 30 + cycle * maxRadius;
                const fade = Math.sin(cycle * Math.PI);
                const wobble = Math.sin(elapsed * 2.4 + ripple.delay * 7) * 18;
                const cx = width * ripple.x;
                const cy = height * ripple.y;

                for (let i = 0; i < 7; i += 1) {
                    const ringRadius = radius + i * 34 + wobble;
                    const alpha = ripple.alpha * fade * (1 - i * 0.11);
                    const gradient = ctx.createRadialGradient(cx, cy, ringRadius * 0.92, cx, cy, ringRadius);
                    gradient.addColorStop(0, `rgba(255,255,255,0)`);
                    gradient.addColorStop(0.42, `rgba(255,255,255,${alpha * 0.72})`);
                    gradient.addColorStop(0.58, `rgba(120,242,255,${alpha})`);
                    gradient.addColorStop(1, `rgba(255,255,255,0)`);

                    ctx.beginPath();
                    ctx.strokeStyle = gradient;
                    ctx.ellipse(cx, cy, ringRadius * (1 + Math.sin(elapsed + i) * 0.04), ringRadius * (0.78 + Math.cos(elapsed * 0.7 + i) * 0.05), Math.sin(elapsed * 0.5 + i) * 0.18, 0, Math.PI * 2);
                    ctx.stroke();
                }
            }

            requestAnimationFrame(draw);
        }

        resize();
        window.addEventListener('resize', resize);
        requestAnimationFrame(draw);
    </script>
</body>
</html>
