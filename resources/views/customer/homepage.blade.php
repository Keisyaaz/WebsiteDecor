<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Decor - The Future of Living</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#B5733A',
                        secondary: '#E3DCD6',
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        heading: ['"Poppins"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            background-color: #ffffff;
            overflow-x: hidden;
        }

        .content-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* 1. Hero Entrance Stagger */
        @keyframes heroFadeUp {
            0% {
                opacity: 0;
                transform: translateY(28px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes heroImgReveal {
            0% {
                opacity: 0;
                transform: scale(1.06);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        .hero-animate {
            opacity: 0;
            animation: heroFadeUp 0.85s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .hero-delay-1 { animation-delay: 0.08s; }
        .hero-delay-2 { animation-delay: 0.22s; }
        .hero-delay-3 { animation-delay: 0.36s; }
        .hero-img-animate {
            opacity: 0;
            animation: heroImgReveal 1.1s cubic-bezier(0.16, 1, 0.3, 1) 0.18s forwards;
        }

        /* 3. Slow Ken Burns Zoom on Hero Image */
        @keyframes kenBurns {
            0% { transform: scale(1); }
            50% { transform: scale(1.06); }
            100% { transform: scale(1); }
        }
        .animate-ken-burns {
            animation: kenBurns 22s ease-in-out infinite;
        }

        /* 4. Gentle Float for Hero Floating Card */
        @keyframes gentleFloat {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-7px); }
        }
        .animate-float {
            animation: gentleFloat 5s ease-in-out infinite;
        }

        /* 5. Sheen Sweep Effect on Primary CTA Buttons */
        .btn-sheen {
            position: relative;
            overflow: hidden;
        }
        .btn-sheen::after {
            content: '';
            position: absolute;
            top: 0;
            left: -120%;
            width: 60%;
            height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.32), transparent);
            transition: left 0.65s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .btn-sheen:hover::after {
            left: 140%;
        }

        /* 6. Infinite Smooth Marquee Ticker */
        @keyframes marqueeScroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .marquee-track {
            display: flex;
            width: max-content;
            animation: marqueeScroll 32s linear infinite;
        }
        .marquee-wrapper:hover .marquee-track {
            animation-play-state: paused;
        }

        /* 7. Ambient Breathing Glow for AI Banner */
        @keyframes ambientPulse {
            0%, 100% {
                opacity: 0.22;
                transform: scale(1);
            }
            50% {
                opacity: 0.42;
                transform: scale(1.14);
            }
        }
        .animate-ambient-slow {
            animation: ambientPulse 7s ease-in-out infinite;
        }
        .animate-ambient-reverse {
            animation: ambientPulse 9s ease-in-out 2s infinite;
        }

        /* 7. Scroll Reveal & Motion System (IntersectionObserver) */
        /* ===== AI Banner (Premium) ===== */
        .ai-banner {
            background:
                radial-gradient(600px circle at 30% 40%, rgba(181, 115, 58, 0.18), transparent 60%),
                radial-gradient(400px circle at 90% 100%, rgba(181, 115, 58, 0.10), transparent 60%),
                #18181b;
            border: 1px solid rgba(255, 255, 255, 0.06);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08), 0 25px 50px -12px rgba(0, 0, 0, 0.35);
        }
        .ai-grid {
            opacity: 0.05;
            background-image:
                repeating-linear-gradient(0deg, transparent, transparent 39px, #fff 39px, #fff 40px),
                repeating-linear-gradient(90deg, transparent, transparent 39px, #fff 39px, #fff 40px);
            -webkit-mask-image: radial-gradient(ellipse at center, black 40%, transparent 80%);
            mask-image: radial-gradient(ellipse at center, black 40%, transparent 80%);
        }
        .ai-badge {
            color: #D9A06B;
            background: rgba(181, 115, 58, 0.10);
            border: 1px solid rgba(181, 115, 58, 0.28);
            box-shadow: 0 0 22px rgba(181, 115, 58, 0.18);
        }
        .ai-gradient-text {
            background: linear-gradient(100deg, #E0A872 0%, #B5733A 55%, #8E5428 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .ai-cta {
            background: linear-gradient(180deg, #c98445 0%, #a8672b 100%);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.25), 0 10px 26px -6px rgba(181, 115, 58, 0.45);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .ai-cta:hover {
            transform: translateY(-2px);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.3), 0 16px 38px -6px rgba(181, 115, 58, 0.75);
        }
        .ai-sparkle { transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1); }
        .ai-cta:hover .ai-sparkle { transform: rotate(20deg) scale(1.2) translateX(2px); }

        .ai-before-img { filter: grayscale(1) brightness(1.08) contrast(0.82) blur(0.5px); }

        @keyframes floatTiltA { 0%,100% { transform: rotate(-4deg) translateY(0); } 50% { transform: rotate(-4deg) translateY(-8px); } }
        @keyframes floatTiltB { 0%,100% { transform: rotate(3deg) translateY(0); } 50% { transform: rotate(3deg) translateY(-6px); } }
        @keyframes floatTiltC { 0%,100% { transform: rotate(2deg) translateY(0); } 50% { transform: rotate(2deg) translateY(-5px); } }
        .ai-float-a { animation: floatTiltA 6s ease-in-out infinite; }
        .ai-float-b { animation: floatTiltB 5s ease-in-out 0.6s infinite; }
        .ai-float-c { animation: floatTiltC 5.5s ease-in-out 1.2s infinite; }

        @keyframes particleDrift {
            0% { transform: translate(0, 0); opacity: 0; }
            20% { opacity: 0.85; }
            80% { opacity: 0.6; }
            100% { transform: translate(18px, -60px); opacity: 0; }
        }
        .ai-particle {
            position: absolute;
            width: 3px; height: 3px;
            border-radius: 9999px;
            background: #E0A872;
            box-shadow: 0 0 8px rgba(224, 168, 114, 0.9);
            animation: particleDrift 7s ease-in-out infinite;
        }
        .reveal,
        .reveal-up,
        .reveal-left,
        .reveal-right,
        .reveal-scale,
        .reveal-card {
            opacity: 0;
            transition: opacity 0.6s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.7s cubic-bezier(0.22, 1, 0.36, 1),
                        filter 0.6s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, transform;
        }

        .reveal,
        .reveal-up {
            transform: translateY(36px);
        }

        .reveal-left {
            transform: translateX(-32px);
        }

        .reveal-right {
            transform: translateX(32px);
        }

        .reveal-scale {
            transform: translateY(40px) scale(0.95);
        }

        .reveal-card {
            transform: translateY(36px) scale(0.96);
            filter: blur(2px);
        }

        .reveal.is-visible,
        .reveal-up.is-visible,
        .reveal-left.is-visible,
        .reveal-right.is-visible,
        .reveal-scale.is-visible,
        .reveal-card.is-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
            filter: blur(0);
        }

        /* Stagger delays for cascading wave effect (tighter) */
        .stagger-1 { transition-delay: 0s; }
        .stagger-2 { transition-delay: 0.06s; }
        .stagger-3 { transition-delay: 0.12s; }
        .stagger-4 { transition-delay: 0.18s; }
        .stagger-5 { transition-delay: 0.24s; }
        .stagger-6 { transition-delay: 0.30s; }

        /* After reveal finishes: drop delays so hover reacts instantly */
        .reveal-done { transition-delay: 0s !important; will-change: auto; }

        /* Aesthetic Bento Section & Cards */
        .aesthetic-section {
            background: linear-gradient(145deg, rgba(227, 220, 214, 0.42) 0%, rgba(250, 247, 244, 0.92) 55%, rgba(227, 220, 214, 0.32) 100%);
            border: 1px solid rgba(227, 220, 214, 0.75);
        }
        .aesthetic-noise {
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='1'/%3E%3C/svg%3E");
            opacity: 0.032;
        }
        .aesthetic-card {
            border: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04), 0 8px 24px rgba(0, 0, 0, 0.05);
        }
        .aesthetic-card.is-visible {
            transition: opacity 0.6s cubic-bezier(0.22, 1, 0.36, 1),
                        filter 0.6s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.6s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.35s cubic-bezier(0.22, 1, 0.36, 1),
                        border-color 0.35s ease;
        }
        .aesthetic-card.reveal-done {
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.35s cubic-bezier(0.22, 1, 0.36, 1),
                        border-color 0.35s ease;
        }
        .aesthetic-card.is-visible:hover {
            transform: translateY(-6px);
            border-color: rgba(181, 115, 58, 0.35);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08), 0 18px 36px rgba(181, 115, 58, 0.14);
        }

        /* Ecosystem Closing CTA Banner */
        .eco-banner {
            background:
                radial-gradient(520px circle at 92% 8%, rgba(181, 115, 58, 0.10), transparent 62%),
                linear-gradient(145deg, #F8F4F0 0%, #FBF9F7 52%, #EFE8E0 100%);
            border: 1px solid rgba(181, 115, 58, 0.18);
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.9),
                0 12px 32px -16px rgba(181, 115, 58, 0.14),
                0 2px 8px rgba(0, 0, 0, 0.03);
        }
        .eco-grid {
            opacity: 0.45;
            background-image:
                repeating-linear-gradient(0deg, transparent, transparent 39px, rgba(181, 115, 58, 0.07) 39px, rgba(181, 115, 58, 0.07) 40px),
                repeating-linear-gradient(90deg, transparent, transparent 39px, rgba(181, 115, 58, 0.07) 39px, rgba(181, 115, 58, 0.07) 40px);
            -webkit-mask-image: radial-gradient(ellipse at center, black 40%, transparent 82%);
            mask-image: radial-gradient(ellipse at center, black 40%, transparent 82%);
        }
        @keyframes ecoGlowDrift {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(-36px, 24px) scale(1.12); }
        }
        .eco-glow-drift {
            animation: ecoGlowDrift 16s ease-in-out infinite alternate;
        }
        @keyframes ecoFloatSlow {
            0%, 100% { transform: translateY(0px) rotate(var(--rot, 0deg)); }
            50% { transform: translateY(-7px) rotate(var(--rot, 0deg)); }
        }
        .eco-float-1 {
            --rot: 2.5deg;
            animation: ecoFloatSlow 6s ease-in-out infinite;
        }
        .eco-float-2 {
            --rot: -3.5deg;
            animation: ecoFloatSlow 6.8s ease-in-out 1.2s infinite;
        }
        .eco-btn-seller {
            background: linear-gradient(180deg, #c98445 0%, #a8672b 100%);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.25), 0 8px 20px -6px rgba(181, 115, 58, 0.42);
            transition: transform 220ms ease-out, box-shadow 220ms ease-out;
        }
        .eco-btn-seller:hover {
            transform: translateY(-2px);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.3), 0 14px 28px -6px rgba(181, 115, 58, 0.62);
        }
        .eco-btn-designer {
            background: #ffffff;
            border: 1px solid rgba(181, 115, 58, 0.22);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            transition: transform 220ms ease-out, box-shadow 220ms ease-out, border-color 220ms ease-out;
        }
        .eco-btn-designer:hover {
            transform: translateY(-2px);
            border-color: #B5733A;
            box-shadow: 0 12px 24px -8px rgba(181, 115, 58, 0.22);
        }
        .eco-icon {
            transition: transform 220ms ease-out;
        }
        .eco-btn-seller:hover .eco-icon,
        .eco-btn-designer:hover .eco-icon {
            transform: scale(1.1) rotate(-4deg);
        }
        .eco-arrow {
            transition: transform 220ms ease-out;
        }
        .eco-btn-seller:hover .eco-arrow,
        .eco-btn-designer:hover .eco-arrow {
            transform: translateX(4px);
        }

        /* Respect reduced motion preferences */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
            .reveal, .reveal-up, .reveal-left, .reveal-right, .reveal-scale, .reveal-card, .hero-animate, .hero-img-animate {
                opacity: 1 !important;
                transform: none !important;
                filter: none !important;
            }
        }
    </style>
</head>

<body class="text-gray-800">
    <?php $site_name = "DECOR"; ?>

    @include('customer.partials.navbar')

    <main class="py-12">
        <!-- HERO SECTION -->
        <section class="content-container px-6 grid md:grid-cols-12 gap-8 lg:gap-10 items-center mb-24">
            <div class="md:col-span-5 space-y-6">
                <h1 class="hero-animate hero-delay-1 hero-banner-text text-5xl md:text-[3.5rem] lg:text-[4.15rem] font-bold leading-[1.08] tracking-tight text-gray-900">
                    The Future<br>of <span class="text-primary italic">Living.</span>
                </h1>

                <p class="hero-animate hero-delay-2 text-[#5b6270] font-normal text-[15px] max-w-[400px] leading-relaxed">
                    Curating architectural excellence and sustainable craftsmanship for the modern world.
                    <span class="whitespace-nowrap">Designed by innovators,</span> for visionaries.
                </p>

                <div class="hero-animate hero-delay-3 space-y-4 pt-2">
                    <div class="flex flex-wrap items-center gap-3.5">
                        <a href="{{ route('customer.catalog') }}"
                            class="btn-sheen inline-flex items-center justify-center h-14 px-8 bg-primary text-white rounded-md font-heading text-xs font-semibold uppercase tracking-widest hover:bg-[#9D602C] hover:-translate-y-0.5 transition-all duration-300 shadow-lg shadow-primary/25">
                            Shop Collection
                        </a>
                        <a href="{{ route('download') }}"
                            class="inline-flex items-center justify-center gap-2 h-14 px-6 border border-gray-300 bg-white text-gray-700 rounded-md font-heading text-xs font-semibold uppercase tracking-widest hover:border-primary hover:text-primary hover:-translate-y-0.5 transition-all duration-300">
                            <i class="fa-solid fa-download text-[11px]"></i>
                            <span>Download App</span>
                        </a>
                    </div>
                    <div>
                        <a href="{{ route('customer.about') }}"
                            class="group inline-flex items-center gap-1.5 text-[11px] font-heading font-semibold text-gray-700 border-b border-gray-400 pb-0.5 uppercase tracking-[0.2em] hover:text-primary hover:border-primary transition-all">
                            <span>About Decor</span>
                            <span class="inline-block transition-transform duration-300 group-hover:translate-x-1">→</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="md:col-span-7 relative w-full will-change-transform" id="hero-parallax">
                <div class="relative hero-img-animate w-full" id="hero-slider">
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl border border-secondary/50 h-[430px] md:h-[470px] bg-gray-100">
                        <!-- Sliding Track (Bolak-Balik) -->
                        <div id="hero-track" class="flex h-full transition-transform duration-700 ease-out will-change-transform">
                            @foreach ($heroSlides as $slide)
                                <div class="min-w-full h-full overflow-hidden relative">
                                    <img src="{{ $slide['image'] }}" alt="{{ $slide['alt'] }}"
                                        width="1200" height="800" loading="eager" decoding="async"
                                        @if ($slide['position']) fetchpriority="high" @endif
                                        class="animate-ken-burns w-full h-full object-cover">
                                </div>
                            @endforeach
                        </div>

                        <!-- Slim Floating Caption Card (bottom-left, compact, with CTA) -->
                        <div
                            class="animate-float absolute bottom-4 left-4 z-20 bg-white/95 backdrop-blur-md px-4 py-3.5 max-w-[235px] rounded-xl shadow-xl border border-white/70 transition-all duration-300">
                            <div id="hero-caption-box" class="transition-opacity duration-300">
                                <span id="hero-badge" class="text-[9px] uppercase tracking-[0.26em] text-primary font-bold block mb-0.5">{{ $heroSlides[0]['badge'] ?? '' }}</span>
                                <h3 id="hero-title" class="font-bold text-sm text-gray-900 leading-snug">{{ $heroSlides[0]['title'] ?? '' }}</h3>
                                <p id="hero-quote" class="text-[11px] text-[#4b5563] leading-snug mt-1">{{ $heroSlides[0]['quote'] ?? '' }}</p>
                                <a id="hero-cta" href="{{ $heroSlides[0]['url'] ?? route('customer.catalog') }}"
                                    class="group/cta inline-flex items-center gap-1 text-[11px] font-semibold text-primary mt-2 hover:text-[#9D602C] transition-colors">
                                    <span>Lihat koleksi</span>
                                    <span class="transition-transform duration-200 group-hover/cta:translate-x-1">&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Carousel Controls Below Photo (High Contrast Dots + Prev/Next) -->
                    <div class="mt-3.5 flex items-center justify-between px-1">
                        <div class="flex items-center gap-2">
                            @foreach ($heroSlides as $index => $slide)
                                <button type="button" onclick="goToHeroSlide({{ $index }}, true)"
                                    class="hero-dot {{ $index === 0 ? 'h-1.5 w-6 bg-primary' : 'h-1.5 w-2 bg-[#D1C7BE] hover:bg-primary/60' }} rounded-full transition-all duration-300"
                                    aria-label="Slide {{ $index + 1 }}"></button>
                            @endforeach
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="stepHeroSlide(-1)" aria-label="Slide sebelumnya"
                                class="w-9 h-9 rounded-full border border-gray-200 bg-white text-gray-700 hover:border-primary hover:text-primary hover:bg-primary/5 flex items-center justify-center transition-all duration-200 shadow-xs">
                                <i class="fa-solid fa-chevron-left text-[11px]"></i>
                            </button>
                            <button type="button" onclick="stepHeroSlide(1)" aria-label="Slide berikutnya"
                                class="w-9 h-9 rounded-full border border-gray-200 bg-white text-gray-700 hover:border-primary hover:text-primary hover:bg-primary/5 flex items-center justify-center transition-all duration-200 shadow-xs">
                                <i class="fa-solid fa-chevron-right text-[11px]"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SHOP BY AESTHETIC -->
        <section class="content-container px-6 mb-24">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end gap-4 mb-9">
                <div class="reveal-left">
                    <p class="text-[10px] font-bold uppercase tracking-[0.28em] text-primary mb-1.5">Curated Spaces</p>
                    <h2 class="text-2xl md:text-3xl font-bold text-gray-900">Shop by Aesthetic</h2>
                    <p class="text-gray-600 text-xs md:text-sm mt-1.5">Explore our collections by room and style.</p>
                </div>
                <a href="{{ route('customer.catalog') }}"
                    class="reveal-right group inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-widest text-gray-800 border-b border-gray-500 pb-1 hover:text-primary hover:border-primary transition-all self-start sm:self-auto">
                    <span>Browse All Styles</span>
                    <span class="inline-block transition-transform duration-300 group-hover:translate-x-1">&rarr;</span>
                </a>
            </div>

            <!-- Bento Grid: 1 Hero (2x2) + 1 Wide + 4 Compact -->
            <div data-reveal-group class="grid grid-cols-2 md:grid-cols-5 auto-rows-[220px] md:auto-rows-[250px] gap-4 md:gap-5">
                @foreach ($aestheticCards as $idx => $c)
                    @php
                        $cardSize = $c['span'] === 'col-span-2 md:col-span-2 md:row-span-2' ? 'lg' : ($c['span'] === 'col-span-2 md:col-span-2' ? 'md' : 'sm');
                    @endphp
                    <a href="{{ $c['url'] }}"
                        class="aesthetic-card reveal-card stagger-{{ $idx + 1 }} {{ $c['span'] }} relative rounded-2xl overflow-hidden bg-secondary/40 group cursor-pointer block">
                        <img src="{{ asset('images/aesthetic/' . $c['img']) }}" alt="{{ $c['name'] }}" loading="lazy"
                            width="800" height="800"
                            class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">

                        <!-- Light bottom-only gradient -->
                        <div class="absolute inset-x-0 bottom-0 h-[45%] bg-gradient-to-t from-black/60 via-black/20 to-transparent"></div>

                        @if ($c['tag'])
                            <span class="absolute top-5 left-5 z-10 text-[9px] font-bold uppercase tracking-[0.22em] text-gray-900 bg-white/90 backdrop-blur-md px-3 py-1.5 rounded-full">
                                {{ $c['tag'] }}
                            </span>
                        @endif

                        <div class="absolute inset-x-0 bottom-0 z-10 {{ $cardSize === 'lg' ? 'p-7' : 'p-5' }} flex items-end justify-between gap-3">
                            <div>
                                <div class="w-6 h-0.5 bg-primary rounded-full mb-2.5 group-hover:w-10 transition-all duration-300"></div>
                                <h3 class="text-white font-bold tracking-tight leading-snug {{ $cardSize === 'lg' ? 'text-2xl md:text-3xl' : ($cardSize === 'md' ? 'text-xl md:text-2xl' : 'text-base md:text-lg') }}">
                                    {{ $c['name'] }}
                                </h3>
                                @if ($c['count'] > 0)
                                    <p class="text-[11px] text-white/85 font-medium mt-0.5 tracking-wide">{{ $c['count'] }} Produk</p>
                                @endif
                            </div>
                            <div class="w-9 h-9 rounded-full bg-primary flex items-center justify-center text-white opacity-0 -translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-300 shrink-0 shadow-lg shadow-primary/30">
                                <i class="fa-solid fa-arrow-right text-xs"></i>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        <!-- AI DESIGNER BANNER -->
        <section class="content-container px-6 mb-24" id="ai-banner-section" data-reveal-group>
            <div class="ai-banner reveal-scale rounded-[2rem] px-8 py-14 md:px-14 md:py-16 text-white relative overflow-hidden shadow-2xl">
                <!-- Grid (faded edges) + Noise + Particles -->
                <div class="ai-grid absolute inset-0 pointer-events-none"></div>
                <div class="aesthetic-noise absolute inset-0 pointer-events-none" style="opacity:0.04"></div>
                <div class="absolute inset-0 pointer-events-none">
                    <span class="ai-particle" style="top:18%; left:8%; animation-delay:0s;"></span>
                    <span class="ai-particle" style="top:72%; left:14%; animation-delay:1.8s;"></span>
                    <span class="ai-particle" style="top:30%; left:46%; animation-delay:3.2s;"></span>
                    <span class="ai-particle" style="top:84%; left:52%; animation-delay:0.9s;"></span>
                    <span class="ai-particle" style="top:12%; left:88%; animation-delay:2.4s;"></span>
                    <span class="ai-particle" style="top:60%; left:94%; animation-delay:4s;"></span>
                </div>

                <!-- Parallax Glows -->
                <div id="ai-glow-1" class="absolute top-0 right-0 -mr-32 -mt-32 pointer-events-none will-change-transform">
                    <div class="animate-ambient-slow w-96 h-96 bg-primary/25 blur-[130px] rounded-full"></div>
                </div>
                <div id="ai-glow-2" class="absolute bottom-0 left-0 -ml-32 -mb-32 pointer-events-none will-change-transform">
                    <div class="animate-ambient-reverse w-96 h-96 bg-primary/15 blur-[110px] rounded-full"></div>
                </div>

                <div class="relative z-10 grid lg:grid-cols-2 gap-12 lg:gap-10 items-center">
                    <!-- LEFT: Copy -->
                    <div class="space-y-6 text-left">
                        <span class="ai-badge reveal-up stagger-1 inline-flex items-center gap-2.5 text-[10px] uppercase tracking-[0.3em] font-bold px-4 py-2 rounded-full">
                            <span class="relative flex w-2 h-2">
                                <span class="absolute inline-flex w-full h-full rounded-full bg-primary opacity-70 animate-ping"></span>
                                <span class="relative inline-flex w-2 h-2 rounded-full bg-primary"></span>
                            </span>
                            AI Room Designer <span class="text-white/40">•</span> <span class="text-white/80">Beta</span>
                        </span>

                        <h2 class="reveal-up stagger-2 text-4xl md:text-5xl xl:text-[3.6rem] font-bold leading-[1.08] tracking-tight">
                            Your room,<br><span class="ai-gradient-text italic pr-1">reimagined</span> by AI.
                        </h2>

                        <p class="reveal-up stagger-3 text-base md:text-[17px] leading-relaxed max-w-lg" style="color: rgba(255,255,255,0.68);">
                            Unggah foto ruangan Anda dan biarkan teknologi AI kami mengkurasi furnitur yang paling sesuai dengan struktur arsitektur rumah Anda secara otomatis.
                        </p>

                        <div class="reveal-up stagger-4 flex flex-wrap items-center gap-4 pt-2">
                            <a href="{{ route('customer.design-lab') }}"
                                class="ai-cta btn-sheen group inline-flex items-center gap-3 text-white px-8 py-4 rounded-md font-bold text-xs uppercase tracking-widest">
                                <span>Launch AI Designer</span>
                                <i class="ai-sparkle fa-solid fa-wand-magic-sparkles"></i>
                            </a>
                        </div>

                        <div class="reveal-up stagger-5 flex flex-wrap items-center gap-x-5 gap-y-2 pt-1 text-[12px] text-white/60">
                            <span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-check text-primary text-[10px]"></i> Gratis</span>
                            <span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-check text-primary text-[10px]"></i> Tanpa daftar</span>
                            <span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-check text-primary text-[10px]"></i> Hasil dalam 30 detik</span>
                        </div>
                    </div>

                    <!-- RIGHT: Before / After Mockup -->
                    <div class="reveal-right stagger-3 relative mx-auto w-full max-w-[500px]" id="ai-compare">
                        <div class="ai-compare relative aspect-[4/3] rounded-2xl overflow-hidden border border-white/10 shadow-2xl select-none">
                            <!-- AFTER (AI Result: furnished) -->
                            <img src="{{ asset('images/ai/room-after.jpg') }}" width="1200" height="800"
                                loading="lazy" decoding="async"
                                alt="AI Result" class="absolute inset-0 w-full h-full object-cover" draggable="false">
                            <!-- BEFORE (Upload: empty room) -->
                            <div id="ai-before" class="absolute inset-0 overflow-hidden" style="clip-path: inset(0 50% 0 0);">
                                <img src="{{ asset('images/ai/room-before.jpg') }}" width="1200" height="800"
                                    loading="lazy" decoding="async"
                                    alt="Ruangan kosong" class="absolute inset-0 w-full h-full object-cover" draggable="false">
                            </div>

                            <!-- Labels -->
                            <span class="absolute top-4 left-4 z-10 text-[9px] font-bold uppercase tracking-[0.22em] bg-black/55 backdrop-blur-md px-3 py-1.5 rounded-full border border-white/10">
                                <i class="fa-solid fa-cloud-arrow-up mr-1 text-white/70"></i> Upload
                            </span>
                            <span class="absolute top-4 right-4 z-10 text-[9px] font-bold uppercase tracking-[0.22em] bg-primary/90 backdrop-blur-md px-3 py-1.5 rounded-full shadow-lg shadow-primary/30">
                                <i class="fa-solid fa-wand-magic-sparkles mr-1"></i> AI Result
                            </span>

                            <!-- Divider Handle -->
                            <div id="ai-divider" class="absolute top-0 bottom-0 z-10 w-[2px] bg-white/90 pointer-events-none" style="left:50%;">
                                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white text-primary shadow-xl flex items-center justify-center ring-4 ring-primary/25">
                                    <i class="fa-solid fa-left-right text-xs"></i>
                                </div>
                            </div>

                            <!-- Range Control -->
                            <input type="range" id="ai-range" min="0" max="100" value="50" aria-label="Bandingkan sebelum dan sesudah"
                                class="absolute inset-0 z-20 w-full h-full opacity-0 cursor-ew-resize">
                        </div>

                        <!-- Floating Card: Upload thumbnail -->
                        <div class="ai-float-a hidden sm:block absolute -left-8 -bottom-8 z-30 bg-white text-gray-900 p-2 pb-2.5 rounded-xl shadow-2xl w-[120px]">
                            <img src="{{ asset('images/ai/room-before.jpg') }}"
                                alt="Room upload" class="w-full h-[78px] object-cover rounded-lg">
                            <p class="text-[9px] font-bold uppercase tracking-widest text-gray-500 mt-2 px-0.5">Ruang Tamu.jpg</p>
                        </div>

                        <!-- Floating Chip: Product -->
                        <div class="ai-float-b absolute -right-4 -bottom-5 z-30 bg-white text-gray-900 pl-2 pr-4 py-2 rounded-full shadow-2xl flex items-center gap-2.5">
                            <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&q=80&w=120"
                                alt="Sofa Velvet" class="w-8 h-8 rounded-full object-cover">
                            <div class="leading-tight">
                                <p class="text-[11px] font-bold">Sofa Velvet</p>
                                <p class="text-[10px] font-semibold text-primary">Rp 4,2jt</p>
                            </div>
                        </div>

                        <!-- Floating Chip: Match score -->
                        <div class="ai-float-c hidden md:flex absolute -right-6 top-14 z-30 bg-zinc-900/90 backdrop-blur-md border border-primary/30 text-white px-3 py-2 rounded-xl shadow-2xl items-center gap-2">
                            <i class="fa-solid fa-bolt text-primary text-xs"></i>
                            <span class="text-[10px] font-bold tracking-wide">98% Style Match</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FEATURED INTERIOR DESIGNERS -->
        <section class="content-container px-6 mb-24">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                <div class="reveal-left">
                    <p class="text-[10px] font-bold uppercase tracking-[0.28em] text-primary mb-1.5">Verified Architects</p>
                    <h2 class="text-2xl md:text-3xl font-bold text-gray-900">Featured Interior Designers</h2>
                    <p class="text-[#5b6270] text-xs md:text-sm mt-1.5">Konsultasi langsung dengan desainer interior terverifikasi untuk mewujudkan ruang impian Anda.</p>
                </div>
                <a href="{{ route('customer.designers') }}"
                    class="reveal-right group inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-widest text-gray-800 border-b border-gray-500 pb-1 hover:text-primary hover:border-primary transition-all self-start sm:self-auto">
                    <span>Explore All Designers</span>
                    <span class="inline-block transition-transform duration-300 group-hover:translate-x-1">→</span>
                </a>
            </div>

            @php
                $featuredDesigners = \App\Models\Designer::with(['user', 'portfolios' => function ($q) {
                        $q->where('status', 'approved')->latest();
                    }])
                    ->where('status', 'approved')
                    ->latest()
                    ->take(3)
                    ->get();

                $designerFallbacks = [
                    'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&q=80&w=900',
                    'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&q=80&w=900',
                    'https://images.unsplash.com/photo-1600566753376-12c8ab7fb75b?auto=format&fit=crop&q=80&w=900',
                ];
            @endphp

            <div data-reveal-group class="grid grid-cols-1 md:grid-cols-3 gap-7">
                @foreach($featuredDesigners as $idx => $designer)
                    @php
                        $portfolioImg = optional($designer->portfolios->first())->image_url;
                        if ($portfolioImg) {
                            $coverUrl = str_starts_with($portfolioImg, 'http') ? $portfolioImg : asset('storage/' . $portfolioImg);
                        } else {
                            $coverUrl = $designerFallbacks[$idx % count($designerFallbacks)];
                        }

                        $designerName = $designer->user->full_name ?? $designer->studio_name;
                        $avatarUrl = $designer->designer_image
                            ? (str_starts_with($designer->designer_image, 'http') ? $designer->designer_image : asset('storage/' . $designer->designer_image))
                            : 'https://ui-avatars.com/api/?name=' . urlencode($designerName) . '&background=B5733A&color=fff&size=96';
                    @endphp

                    <a href="{{ route('customer.designer.profile', $designer->id) }}"
                        class="aesthetic-card reveal-card stagger-{{ $idx + 1 }} group flex flex-col bg-white rounded-2xl overflow-hidden cursor-pointer">
                        <!-- Portfolio Cover Visual -->
                        <div class="relative aspect-[16/10] bg-secondary/40 overflow-hidden shrink-0">
                            <img src="{{ $coverUrl }}" alt="{{ $designer->studio_name }}" loading="lazy"
                                class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">
                            <div class="absolute inset-x-0 bottom-0 h-1/3 bg-gradient-to-t from-black/35 to-transparent"></div>

                            <!-- Verified Badge -->
                            <span class="absolute top-3.5 left-3.5 inline-flex items-center gap-1.5 bg-white/95 backdrop-blur-md text-gray-900 text-[9px] font-bold uppercase tracking-[0.18em] px-3 py-1.5 rounded-full shadow-sm">
                                <i class="fa-solid fa-circle-check text-primary text-[10px]"></i>
                                Verified
                            </span>

                            <!-- Experience Pill -->
                            <span class="absolute top-3.5 right-3.5 bg-black/45 backdrop-blur-md text-white text-[10px] font-semibold px-3 py-1 rounded-full border border-white/15">
                                {{ $designer->experience_years ?? 5 }}+ Yrs Exp
                            </span>
                        </div>

                        <!-- Designer Info Body -->
                        <div class="p-6 flex flex-col flex-1">
                            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-primary mb-1.5 truncate">
                                {{ $designer->specialty ?? 'Interior Architecture' }}
                            </p>
                            <h3 class="text-lg font-bold text-gray-900 group-hover:text-primary transition-colors leading-snug line-clamp-1">
                                {{ $designer->studio_name ?? $designerName }}
                            </h3>
                            <p class="text-xs text-[#5b6270] leading-relaxed mt-2 mb-5 line-clamp-2 flex-1">
                                {{ $designer->bio ?? 'Menghadirkan tata ruang estetis yang fungsional dan selaras dengan karakter hunian modern.' }}
                            </p>

                            <div class="pt-4 border-t border-gray-100 flex items-center justify-between gap-3 mt-auto">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <img src="{{ $avatarUrl }}" alt="{{ $designerName }}"
                                        class="w-8 h-8 rounded-full object-cover border border-secondary shrink-0">
                                    <span class="text-xs font-medium text-gray-700 truncate">{{ $designerName }}</span>
                                </div>
                                <span class="inline-flex items-center gap-1 text-[11px] font-heading font-semibold text-primary shrink-0">
                                    <span>Portfolio</span>
                                    <span class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        @guest
        <!-- CLOSING ECOSYSTEM CTA STRIP -->
        <section class="content-container px-6 mb-24" data-reveal-group>
            <div class="eco-banner relative overflow-hidden rounded-3xl px-7 py-10 md:px-14 md:py-12">
                <!-- Faded Architectural Grid + Noise + Slow-Drifting Copper Glow -->
                <div class="eco-grid absolute inset-0 pointer-events-none"></div>
                <div class="aesthetic-noise absolute inset-0 pointer-events-none"></div>
                <div class="eco-glow-drift absolute -right-20 -top-24 w-80 h-80 bg-primary/15 blur-[95px] rounded-full pointer-events-none"></div>

                <div class="relative z-10 grid lg:grid-cols-12 gap-10 lg:gap-8 items-center">
                    <!-- LEFT: Copy + Two Distinct Role Cards + Customer Link -->
                    <div class="lg:col-span-7">
                        <p class="reveal-up stagger-1 text-[10px] font-bold uppercase tracking-[0.28em] text-primary mb-2.5">
                            Bergabung Bersama Kami
                        </p>
                        <h2 class="reveal-up stagger-2 text-2xl sm:text-3xl md:text-[2.15rem] font-bold text-gray-900 leading-[1.18] tracking-tight">
                            Punya brand <span class="text-primary italic">furnitur</span> atau <span class="text-primary italic">studio desain interior</span>?
                        </h2>
                        <p class="reveal-up stagger-3 text-[#4b5563] text-sm md:text-[15px] mt-3 max-w-xl leading-relaxed">
                            Bergabung bersama ekosistem DECOR untuk menjangkau lebih banyak klien, membuka peluang kolaborasi B2B, dan menampilkan karya terbaik Anda.
                        </p>

                        <!-- Two Distinct Role Cards (Full-width stacked on mobile, 2-col on sm+) -->
                        <div class="reveal-up stagger-4 grid grid-cols-1 sm:grid-cols-2 gap-3.5 mt-7">
                            <a href="{{ route('register.role', 'seller') }}"
                                class="eco-btn-seller btn-sheen flex items-center justify-between gap-3.5 px-5 py-4 rounded-xl text-white">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <div class="eco-icon w-10 h-10 rounded-lg bg-white/15 border border-white/20 flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-store text-sm text-white"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <span class="block font-heading text-xs font-bold uppercase tracking-wider leading-tight">Daftar Seller</span>
                                        <span class="block text-[11px] text-white/85 mt-0.5 truncate">Jual produk ke ribuan pembeli</span>
                                    </div>
                                </div>
                                <i class="eco-arrow fa-solid fa-arrow-right text-xs text-white/90 shrink-0"></i>
                            </a>

                            <a href="{{ route('register.role', 'designer') }}"
                                class="eco-btn-designer flex items-center justify-between gap-3.5 px-5 py-4 rounded-xl text-gray-900">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <div class="eco-icon w-10 h-10 rounded-lg bg-primary/10 border border-primary/20 flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-compass-drafting text-sm text-primary"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <span class="block font-heading text-xs font-bold uppercase tracking-wider leading-tight text-gray-900">Daftar Desainer</span>
                                        <span class="block text-[11px] text-[#5b6270] mt-0.5 truncate">Dapatkan klien & proyek baru</span>
                                    </div>
                                </div>
                                <i class="eco-arrow fa-solid fa-arrow-right text-xs text-primary shrink-0"></i>
                            </a>
                        </div>

                        <!-- Third Path: Customer (Clear Contrast, Aligned with Content) -->
                        <div class="reveal-up stagger-5 mt-5 flex items-center gap-1.5 text-xs text-[#4b5563]">
                            <span>Ingin mulai belanja & coba AI Studio?</span>
                            <a href="{{ route('register.role', 'customer') }}"
                                class="group/cust font-semibold text-primary hover:text-[#9D602C] transition-colors inline-flex items-center gap-1">
                                <span>Daftar Customer</span>
                                <span class="inline-block transition-transform duration-200 ease-out group-hover/cust:translate-x-1">→</span>
                            </a>
                        </div>
                    </div>

                    <!-- RIGHT: Floating 3-Photo Editorial Collage -->
                    <div class="reveal-right stagger-3 hidden lg:block lg:col-span-5">
                        <div class="relative h-[280px] w-full max-w-[390px] ml-auto">
                            <!-- Photo 1: Curated Living Room (Main back-right) -->
                            <div class="eco-float-1 absolute top-2 right-0 w-[235px] bg-white p-2 rounded-2xl shadow-xl border border-secondary/60 z-10">
                                <div class="relative h-[150px] rounded-xl overflow-hidden">
                                    <img src="{{ asset('images/aesthetic/living.jpg') }}" alt="Ruang Terkurasi" loading="lazy"
                                        class="w-full h-full object-cover">
                                </div>
                                <div class="flex items-center justify-between px-1.5 pt-2 pb-0.5">
                                    <span class="text-[10px] font-bold text-gray-800">Proyek Residensial</span>
                                    <span class="text-[9px] font-semibold text-primary uppercase tracking-wider">Interior</span>
                                </div>
                            </div>

                            <!-- Photo 2: Furniture Piece (Left overlapping) -->
                            <div class="eco-float-2 absolute top-14 left-0 w-[165px] bg-white p-2 rounded-2xl shadow-2xl border border-secondary/60 z-20">
                                <div class="relative h-[120px] rounded-xl overflow-hidden">
                                    <img src="{{ asset('images/aesthetic/seating.jpg') }}" alt="Produk Furnitur" loading="lazy"
                                        class="w-full h-full object-cover">
                                </div>
                                <div class="flex items-center gap-1.5 px-1 pt-2 pb-0.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                                    <span class="text-[10px] font-bold text-gray-800 truncate">Katalog Seller</span>
                                </div>
                            </div>

                            <!-- Photo 3: Verified Designer Mini Card (Bottom-right front) -->
                            <div class="absolute bottom-1 right-6 bg-white/95 backdrop-blur-md px-3.5 py-2.5 rounded-xl shadow-xl border border-primary/20 z-30 flex items-center gap-3">
                                <img src="{{ asset('images/aesthetic/decor.jpg') }}" alt="Studio Desainer" loading="lazy"
                                    class="w-10 h-10 rounded-full object-cover border-2 border-primary/30 shrink-0">
                                <div class="leading-tight">
                                    <div class="flex items-center gap-1">
                                        <span class="text-[11px] font-bold text-gray-900">Studio Terverifikasi</span>
                                        <i class="fa-solid fa-circle-check text-primary text-[10px]"></i>
                                    </div>
                                    <span class="text-[10px] text-[#5b6270]">Akses klien & tender B2B</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endguest
    </main>

    @include('customer.partials.footer')

    <script>
        // 1. Smooth Scroll Parallax Motion
        const heroParallaxEl = document.getElementById('hero-parallax');
        const aiSectionEl = document.getElementById('ai-banner-section');
        const aiGlow1 = document.getElementById('ai-glow-1');
        const aiGlow2 = document.getElementById('ai-glow-2');
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let scrollTicking = false;

        function handleScrollMotion() {
            const scrollY = window.scrollY;

            if (!prefersReducedMotion) {
                if (heroParallaxEl && scrollY < 700) {
                    heroParallaxEl.style.transform = `translate3d(0, ${scrollY * 0.07}px, 0)`;
                }

                if (aiSectionEl && aiGlow1 && aiGlow2) {
                    const rect = aiSectionEl.getBoundingClientRect();
                    const vh = window.innerHeight;
                    if (rect.top < vh && rect.bottom > 0) {
                        const progress = (vh - rect.top) / (vh + rect.height) - 0.5;
                        aiGlow1.style.transform = `translate3d(${progress * -40}px, ${progress * 35}px, 0)`;
                        aiGlow2.style.transform = `translate3d(${progress * 40}px, ${progress * -35}px, 0)`;
                    }
                }
            }
            scrollTicking = false;
        }

        window.addEventListener('scroll', () => {
            if (!scrollTicking) {
                window.requestAnimationFrame(handleScrollMotion);
                scrollTicking = true;
            }
        }, { passive: true });

        // 2. Scroll Reveal Observer (Multi-direction & Cascade)
        //    Elements inside [data-reveal-group] reveal together when the group enters,
        //    so lower rows of a grid don't lag behind.
        const REVEAL_SEL = '.reveal, .reveal-up, .reveal-left, .reveal-right, .reveal-scale, .reveal-card';

        function revealEl(el) {
            if (el.classList.contains('is-visible')) return;
            el.classList.add('is-visible');
            setTimeout(() => el.classList.add('reveal-done'), 1100);
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                if (el.hasAttribute('data-reveal-group')) {
                    el.querySelectorAll(REVEAL_SEL).forEach(revealEl);
                } else {
                    revealEl(el);
                }
                observer.unobserve(el);
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -8% 0px' });

        document.querySelectorAll('[data-reveal-group]').forEach(g => observer.observe(g));
        document.querySelectorAll(REVEAL_SEL).forEach(el => {
            if (!el.closest('[data-reveal-group]')) observer.observe(el);
        });

        // 2b. AI Before/After Compare Slider (auto-sweep until user interacts)
        const aiRange = document.getElementById('ai-range');
        const aiBefore = document.getElementById('ai-before');
        const aiDivider = document.getElementById('ai-divider');
        let aiUserTouched = false;
        let aiSweepStart = null;

        function setAiCompare(pct) {
            if (!aiBefore || !aiDivider) return;
            aiBefore.style.clipPath = `inset(0 ${100 - pct}% 0 0)`;
            aiDivider.style.left = pct + '%';
        }

        function aiSweep(ts) {
            if (aiUserTouched) return;
            if (!aiSweepStart) aiSweepStart = ts;
            const t = (ts - aiSweepStart) / 1000;
            const pct = 50 + Math.sin(t * 0.9) * 28;
            setAiCompare(pct);
            if (aiRange) aiRange.value = pct;
            requestAnimationFrame(aiSweep);
        }

        if (aiRange) {
            aiRange.addEventListener('input', (e) => {
                aiUserTouched = true;
                setAiCompare(e.target.value);
            });
            if (!prefersReducedMotion) requestAnimationFrame(aiSweep);
        }

        // 3. Auto-Switch Hero Banner Carousel (data dari produk terlaris)
        const heroSlidesData = @json($heroSlides);

        const heroTrackEl = document.getElementById('hero-track');
        const heroDotEls = document.querySelectorAll('.hero-dot');
        const heroCaptionBox = document.getElementById('hero-caption-box');
        const heroBadge = document.getElementById('hero-badge');
        const heroTitle = document.getElementById('hero-title');
        const heroQuote = document.getElementById('hero-quote');
        const heroCta = document.getElementById('hero-cta');
        let currentHeroIdx = 0;
        let heroDirection = 1; // 1 = maju, -1 = mundur (bolak-balik)
        let heroTimer = null;

        function goToHeroSlide(index, resetTimer = false) {
            if (!heroTrackEl || !heroSlidesData.length) return;
            currentHeroIdx = Math.max(0, Math.min(index, heroSlidesData.length - 1));
            heroTrackEl.style.transform = `translate3d(-${currentHeroIdx * 100}%, 0, 0)`;

            heroDotEls.forEach((dot, i) => {
                if (i === currentHeroIdx) {
                    dot.classList.remove('w-2', 'bg-[#D1C7BE]');
                    dot.classList.add('w-6', 'bg-primary');
                } else {
                    dot.classList.remove('w-6', 'bg-primary');
                    dot.classList.add('w-2', 'bg-[#D1C7BE]');
                }
            });

            if (heroCaptionBox) {
                heroCaptionBox.classList.add('opacity-0');
                setTimeout(() => {
                    const data = heroSlidesData[currentHeroIdx];
                    if (data) {
                        if (heroBadge) heroBadge.textContent = data.badge;
                        if (heroTitle) heroTitle.textContent = data.title;
                        if (heroQuote) heroQuote.textContent = data.quote;
                        if (heroCta && data.url) heroCta.href = data.url;
                    }
                    heroCaptionBox.classList.remove('opacity-0');
                }, 180);
            }

            if (resetTimer) startHeroSlider();
        }

        function stepHeroSlide(delta) {
            if (!heroSlidesData.length) return;
            const next = (currentHeroIdx + delta + heroSlidesData.length) % heroSlidesData.length;
            heroDirection = delta >= 0 ? 1 : -1;
            goToHeroSlide(next, true);
        }

        function startHeroSlider() {
            stopHeroSlider();
            if (heroSlidesData.length < 2) return;
            heroTimer = setInterval(() => {
                if (currentHeroIdx >= heroSlidesData.length - 1) {
                    heroDirection = -1;
                } else if (currentHeroIdx <= 0) {
                    heroDirection = 1;
                }
                goToHeroSlide(currentHeroIdx + heroDirection);
            }, 2500);
        }

        function stopHeroSlider() {
            if (heroTimer) clearInterval(heroTimer);
        }

        if (heroTrackEl && heroSlidesData.length) {
            startHeroSlider();
        }
    </script>
</body>

</html>
