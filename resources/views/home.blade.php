<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Amter | Learn Spoken English in Malayalam — Speak as Fluently as a Native</title>
    <meta name="description" content="നിങ്ങളും ഇംഗ്ലിഷ് സംസാരിക്കും - ഈ ഷാഡോ പ്രാക്ടീസിലൂടെ. Amter Spoken English — bite-sized shadow practice & AI Voice Matching for Malayalam speakers.">
    <meta name="keywords" content="amter, amter english, amter spoken english, amter.in, spoken english malayalam, shadow practice english, മലയാളത്തിലൂടെ ഇംഗ്ലീഷ് സംസാരിക്കാൻ പഠിക്കാം">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Malayalam:wght@600;700;800;900&family=Outfit:wght@600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            background-color: #090d16;
            font-family: 'Noto Sans Malayalam', 'Outfit', sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        .amter-home-stage {
            position: relative;
            width: 100%;
            height: 100dvh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            padding: calc(env(safe-area-inset-top, 0px) + 1.25rem) 1.5rem calc(env(safe-area-inset-bottom, 0px) + 5.5rem);
        }
        .amter-home-video {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            z-index: 0;
        }
        .amter-home-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                180deg,
                rgba(9, 13, 22, 0.42) 0%,
                rgba(9, 13, 22, 0.28) 40%,
                rgba(9, 13, 22, 0.72) 74%,
                rgba(9, 13, 22, 0.92) 100%
            );
            z-index: 1;
        }
        .amter-home-brand {
            position: relative;
            z-index: 2;
            padding-top: 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }
        .amter-home-content {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 520px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1.5rem;
        }
        .amter-home-title {
            margin: 0;
            color: #ffffff;
            font-size: clamp(1.7rem, 5.8vw, 2.75rem);
            font-weight: 900;
            line-height: 1.38;
            letter-spacing: -0.01em;
            text-shadow: 0 4px 24px rgba(0, 0, 0, 0.65);
        }
        .amter-home-subtitle {
            display: block;
            margin-top: 0.35rem;
            font-size: clamp(1.1rem, 3.8vw, 1.55rem);
            font-weight: 800;
            background: linear-gradient(90deg, #38bdf8 0%, #67e8f9 50%, #a5f3fc 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-shadow: none;
            filter: drop-shadow(0 2px 12px rgba(0, 194, 232, 0.35));
        }
        @keyframes amterCtaPulse {
            0%, 100% {
                transform: translateY(0) scale(1);
                box-shadow: 0 14px 36px -6px rgba(0, 194, 232, 0.6), 0 0 0 0 rgba(56, 189, 248, 0.55);
            }
            50% {
                transform: translateY(-2px) scale(1.03);
                box-shadow: 0 18px 42px -4px rgba(0, 194, 232, 0.78), 0 0 0 12px rgba(56, 189, 248, 0);
            }
        }
        @keyframes amterShimmer {
            0% { transform: translateX(-140%) skewX(-20deg); }
            100% { transform: translateX(240%) skewX(-20deg); }
        }
        @keyframes amterArrowNudge {
            0%, 100% { transform: translateX(0); }
            50% { transform: translateX(4px); }
        }
        .amter-cta-btn {
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.7rem;
            padding: 1.05rem 2.25rem;
            border-radius: 9999px;
            background: linear-gradient(135deg, #00c2e8 0%, #2563eb 100%);
            color: #ffffff;
            font-family: 'Outfit', sans-serif;
            font-size: 1.08rem;
            font-weight: 800;
            letter-spacing: 0.02em;
            text-decoration: none;
            border: 1.5px solid rgba(255, 255, 255, 0.35);
            animation: amterCtaPulse 2.4s ease-in-out infinite;
            transition: filter 0.2s ease;
        }
        .amter-cta-btn:hover {
            filter: brightness(1.08);
        }
        .amter-cta-btn:active {
            transform: scale(0.97);
        }
        .amter-cta-shimmer {
            position: absolute;
            top: 0;
            left: 0;
            width: 45%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.35), transparent);
            animation: amterShimmer 3.2s ease-in-out infinite;
            pointer-events: none;
        }
        .amter-cta-arrow {
            width: 1.2rem;
            height: 1.2rem;
            animation: amterArrowNudge 1.4s ease-in-out infinite;
        }
    </style>
</head>
<body>
    <main class="amter-home-stage">
        {{-- Full-screen Background Video --}}
        <video
            class="amter-home-video"
            src="https://amter.in/storage/media-library/01M93E3CTZKPW0JNZC1RN2YTN1.mp4"
            autoplay
            muted
            loop
            playsinline
            preload="auto"
        ></video>

        <div class="amter-home-overlay" aria-hidden="true"></div>

        {{-- Minimalist Top Brand --}}
        <a href="{{ route('home') }}" class="amter-home-brand" aria-label="Amter">
            <img src="{{ asset('images/full-logo.png?v=1.0.2') }}" alt="Amter" style="height: 36px; width: auto; object-fit: contain; filter: drop-shadow(0 2px 10px rgba(0,0,0,0.5));">
        </a>

        {{-- Minimalist Copy + Single Animated CTA --}}
        <section class="amter-home-content">
            <h1 class="amter-home-title">
                നിങ്ങളും ഇംഗ്ലിഷ് സംസാരിക്കും
                <span class="amter-home-subtitle">ഈ ഷാഡോ പ്രാക്ടീസിലൂടെ</span>
            </h1>

            <a
                href="{{ auth()->check() ? route('filament.student.pages.dashboard') : route('public.play-area') }}"
                class="amter-cta-btn"
            >
                <span class="amter-cta-shimmer" aria-hidden="true"></span>
                <span>Go to Play Area</span>
                <svg class="amter-cta-arrow" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </a>
        </section>
    </main>
</body>
</html>
