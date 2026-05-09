<!DOCTYPE html>
<html lang="id" class="scroll-smooth" x-data="themeManager()" :class="{ 'dark': isDark }" x-init="init()">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings['brand_name'] ?? 'LUMIÈRE' }} | Cinematic Videography</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Prevent flash of wrong theme -->
    <script>
        (function() {
            var theme = localStorage.getItem('theme');
            if (theme === 'light') {
                document.documentElement.classList.add('light');
            } else {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Inter:wght@300;400;600&display=swap');

        body {
            font-family: 'Inter', sans-serif;
            background-color: #050505;
            /* Deep cinematic black */
        }

        h1,
        h2,
        h3,
        .brand-font {
            font-family: 'Cinzel', serif;
        }

        /* Subtle gradient overlay for hero background */
        .hero-overlay {
            background: linear-gradient(to bottom, rgba(5, 5, 5, 0.2) 0%, rgba(5, 5, 5, 1) 100%);
        }

        .hero-video-shell {
            position: absolute;
            inset: 0;
            overflow: hidden;
        }

        .hero-video-frame {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 177.78vh;
            height: 56.25vw;
            min-width: 100vw;
            min-height: 100vh;
            transform: translate(-50%, -50%) scale(1.08);
            pointer-events: none;
        }

        .hide-scroll::-webkit-scrollbar { display: none; }
        .hide-scroll { -ms-overflow-style: none; scrollbar-width: none; }

        [x-cloak] {
            display: none !important;
        }

        /* Light mode overrides */
        html.light body {
            background-color: #f8f7f4;
            color: #1a1a1a;
        }
        html.light .light-bg-primary { background-color: #f8f7f4; }
        html.light .light-bg-secondary { background-color: #f0ede8; }
        html.light .light-bg-card { background-color: #ffffff; }
        html.light .light-text-primary { color: #1a1a1a; }
        html.light .light-text-secondary { color: #4a4a4a; }
        html.light .light-text-muted { color: #888888; }
        html.light .light-border { border-color: #e0dbd4; }
        html.light .light-nav { background-color: rgba(248, 247, 244, 0.92); border-color: #e0dbd4; }
        html.light .light-input-bg { background-color: #ffffff; }
        html.light .light-tracking-card { background-color: #ffffff; border-color: #e0dbd4; }
        html.light .light-package-card { background-color: #ffffff; border-color: #e0dbd4; }
        html.light .light-footer { background-color: #f0ede8; border-color: #e0dbd4; }
        html.light .light-mobile-menu { background-color: rgba(248, 247, 244, 0.98); border-color: #e0dbd4; }
        html.light .light-mobile-menu-item { border-color: #e0dbd4; color: #1a1a1a; }
        html.light .light-mobile-menu-item:hover { border-color: #b0a898; color: #000000; }
        html.light .light-progress-track { background-color: #e0dbd4; }
        html.light .light-phase-pending { background-color: #e0dbd4; border-color: #f8f7f4; }
        html.light .light-phase-current { background-color: #ffffff; border-color: #f59e0b; }
        html.light .light-divider { border-color: #e0dbd4; }
        html.light .light-btn-secondary { border-color: #c0b8b0; color: #4a4a4a; }
        html.light .light-btn-secondary:hover { border-color: #f59e0b; color: #d97706; }
        html.light .light-social-link { border-color: #e0dbd4; color: #4a4a4a; }
        html.light .light-social-link:hover { border-color: #f59e0b; color: #d97706; }
        html.light .light-admin-link { border-color: #e0dbd4; color: #888888; }
        html.light .light-admin-link:hover { border-color: #b0a898; color: #1a1a1a; }
        html.light .light-separator { color: #d0cbc4; }
        html.light .light-hero-overlay {
            background: linear-gradient(to bottom, rgba(248, 247, 244, 0.15) 0%, rgba(248, 247, 244, 0.95) 100%);
        }
        html.light .light-hero-text { color: #1a1a1a; }
        html.light .light-hero-subtitle { color: #555555; }
        html.light .light-search-border { border-color: #c0b8b0; }
        html.light .light-search-border:focus-within { border-color: #f59e0b; }
        html.light .light-search-input { color: #1a1a1a; }
        html.light .light-search-input::placeholder { color: #b0a898; }
        html.light .light-order-id-label { color: #888888; }
        html.light .light-order-id-value { color: #1a1a1a; }
        html.light .light-package-name { color: #1a1a1a; }
        html.light .light-package-desc { color: #888888; }
        html.light .light-package-price { color: #1a1a1a; }
        html.light .light-feature-text { color: #4a4a4a; }
        html.light .light-package-btn-outline { border-color: #c0b8b0; color: #4a4a4a; }
        html.light .light-package-btn-outline:hover { border-color: #f59e0b; color: #d97706; }
        html.light .light-portfolio-title { color: #1a1a1a; }
        html.light .light-portfolio-subtitle { color: #555555; }
        html.light .light-section-title { color: #1a1a1a; }
        html.light .light-section-subtitle { color: #555555; }
        html.light .light-no-content { color: #888888; }
        html.light .light-footer-text { color: #888888; }
        html.light .light-footer-brand { color: #1a1a1a; }
        html.light .light-glow-bg { background-color: rgba(245, 158, 11, 0.03); }
        html.light .light-fade-left  { background: linear-gradient(to right, #f8f7f4, transparent) !important; }
        html.light .light-fade-right { background: linear-gradient(to left,  #f8f7f4, transparent) !important; }
    </style>
</head>

@php
    $heroMedia = \App\Models\SiteSetting::heroMediaData($settings);
    $brandLogoUrl = \App\Models\SiteSetting::brandLogoUrl($settings['brand_logo'] ?? null);
    $socialLinks = collect(\App\Models\SiteSetting::socialPlatforms())
        ->map(fn ($label, $key) => [
            'label' => $label,
            'url' => $settings[$key] ?? '',
        ])
        ->filter(fn ($item) => filled($item['url']))
        ->values();
@endphp

<body class="text-gray-300 antialiased transition-colors duration-300">

    <!-- Navbar -->
    <nav x-data="{ mobileMenuOpen: false }" class="fixed w-full z-50 transition-all duration-300 bg-black/80 backdrop-blur-md border-b border-gray-800 light-nav">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex-shrink-0 flex items-center cursor-pointer">
                    @if($brandLogoUrl)
                        <img src="{{ $brandLogoUrl }}" alt="{{ $settings['brand_name'] ?? 'Brand Logo' }}" class="h-11 w-auto object-contain">
                    @else
                        <span class="brand-font text-2xl font-bold tracking-widest text-white">{{ $settings['brand_name'] ?? 'HeyLook' }}</span>
                    @endif
                </div>
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="#services"
                        class="text-gray-300 hover:text-white transition-colors text-sm uppercase tracking-wider light-text-secondary">Layanan</a>
                    <a href="#portfolio"
                        class="text-gray-300 hover:text-white transition-colors text-sm uppercase tracking-wider light-text-secondary">Portofolio</a>
                    <a href="#track-order"
                        class="text-amber-500 hover:text-amber-400 transition-colors text-sm uppercase tracking-wider font-semibold">Lacak
                        Pesanan</a>
                    <span class="text-gray-700 light-separator">|</span>
                    <!-- Dark/Light Toggle -->
                    <button @click="toggle()" class="w-9 h-9 flex items-center justify-center rounded-full border border-gray-800 light-border text-gray-400 hover:text-white hover:border-gray-600 transition-colors" :aria-label="isDark ? 'Switch to Light Mode' : 'Switch to Dark Mode'">
                        <!-- Sun icon (shown in dark mode) -->
                        <svg x-show="isDark" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                        </svg>
                        <!-- Moon icon (shown in light mode) -->
                        <svg x-show="!isDark" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
                        </svg>
                    </button>
                    <a href="{{ url('/admin/login') }}"
                        class="text-gray-400 border border-gray-800 hover:border-gray-500 hover:text-white px-4 py-1.5 transition-colors text-xs uppercase tracking-wider font-semibold light-admin-link">Login
                        Admin</a>
                </div>
                <div class="flex items-center gap-2 md:hidden">
                    <!-- Dark/Light Toggle Mobile -->
                    <button @click="toggle()" class="w-9 h-9 flex items-center justify-center rounded-full border border-gray-800 light-border text-gray-400 hover:text-white transition-colors">
                        <svg x-show="isDark" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                        </svg>
                        <svg x-show="!isDark" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
                        </svg>
                    </button>
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="inline-flex items-center justify-center w-11 h-11 rounded-full border border-gray-800 light-border text-gray-300 hover:text-white hover:border-gray-600 transition-colors" aria-label="Toggle menu">
                        <svg x-show="!mobileMenuOpen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16"></path>
                        </svg>
                        <svg x-show="mobileMenuOpen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <div x-show="mobileMenuOpen" x-cloak x-transition.opacity class="md:hidden absolute inset-x-0 top-full border-b border-gray-800 bg-black/95 backdrop-blur-xl light-mobile-menu">
            <div class="px-4 py-5 space-y-3">
                <a @click="mobileMenuOpen = false" href="#services" class="block rounded-xl border border-gray-800 px-4 py-3 text-sm uppercase tracking-wider text-gray-200 hover:border-gray-600 hover:text-white transition-colors light-mobile-menu-item">Layanan</a>
                <a @click="mobileMenuOpen = false" href="#portfolio" class="block rounded-xl border border-gray-800 px-4 py-3 text-sm uppercase tracking-wider text-gray-200 hover:border-gray-600 hover:text-white transition-colors light-mobile-menu-item">Portofolio</a>
                <a @click="mobileMenuOpen = false" href="#track-order" class="block rounded-xl border border-amber-500/30 bg-amber-500/10 px-4 py-3 text-sm uppercase tracking-wider text-amber-400 hover:bg-amber-500/15 transition-colors">Lacak Pesanan</a>
                <a @click="mobileMenuOpen = false" href="{{ url('/admin/login') }}" class="block rounded-xl border border-gray-800 px-4 py-3 text-sm uppercase tracking-wider text-gray-400 hover:border-gray-600 hover:text-white transition-colors light-mobile-menu-item">Login Admin</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative h-screen flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 bg-gray-900">
            @if($heroMedia['type'] === 'youtube')
                <div class="hero-video-shell">
                    <iframe
                        src="{{ $heroMedia['url'] }}"
                        title="Hero Background Video"
                        class="hero-video-frame opacity-45"
                        allow="autoplay; encrypted-media; picture-in-picture"
                        referrerpolicy="strict-origin-when-cross-origin"
                        tabindex="-1"></iframe>
                </div>
            @elseif($heroMedia['type'] === 'file')
                <video class="w-full h-full object-cover opacity-45" autoplay muted loop playsinline>
                    <source src="{{ $heroMedia['url'] }}">
                </video>
            @else
                <img src="{{ $heroMedia['url'] }}"
                    alt="Cinematic Setup" class="w-full h-full object-cover opacity-40">
            @endif

            <div class="absolute inset-0 hero-overlay light-hero-overlay"></div>
        </div>

        <div class="relative z-10 text-center px-4 max-w-4xl mx-auto mt-16">
            <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 tracking-tight light-hero-text">
                {{ $settings['hero_title'] ?? 'Capturing Moments,' }} <br><span
                    class="text-amber-500 text-4xl md:text-6xl italic">{{ $settings['hero_title_accent'] ?? 'Crafting Masterpieces.' }}</span>
            </h1>
            <p class="mt-4 text-lg md:text-xl text-gray-400 font-light mb-10 max-w-2xl mx-auto light-hero-subtitle">
                {{ $settings['hero_subtitle'] ?? 'Layanan produksi video profesional. Pantau proses karya Anda secara real-time dari meja editing kami.' }}
            </p>
            <a href="#track-order"
                class="inline-block border border-amber-500 text-amber-500 px-8 py-3 uppercase tracking-widest text-sm hover:bg-amber-500 hover:text-black transition-all duration-300">
                {{ $settings['hero_cta_text'] ?? 'Lacak Pesanan Anda' }}
            </a>
        </div>
    </section>

    <!-- Track Order Portal Section -->
    <section id="track-order" class="py-24 bg-[#0a0a0a] light-bg-secondary" x-data="trackOrder()">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4 light-section-title">Status Proyek Anda</h2>
                <p class="text-gray-400 light-section-subtitle">Masukkan ID Pesanan Anda untuk melihat progres pengerjaan video.</p>
            </div>

            <!-- Search Form -->
            <div class="max-w-xl mx-auto mb-16">
                <div class="flex border-b border-gray-700 focus-within:border-amber-500 transition-colors light-search-border">
                    <input type="text" placeholder="Contoh: ORD-20260420-001" x-model="orderId"
                        class="w-full bg-transparent border-none text-white px-4 py-3 focus:outline-none focus:ring-0 text-lg placeholder-gray-600 light-search-input"
                        @keydown.enter="track()">
                    <button @click="track()"
                        class="px-6 py-3 text-amber-500 hover:text-white font-semibold uppercase tracking-wider transition-colors">
                        Lacak
                    </button>
                </div>
                <p x-show="error" x-text="error" class="text-red-400 text-sm mt-3 text-center" x-cloak></p>
            </div>

            <!-- Tracking Timeline Widget -->
            <div x-show="order" x-transition
                class="bg-[#111] border border-gray-800 p-8 md:p-12 shadow-2xl rounded-sm relative overflow-hidden light-tracking-card"
                x-cloak>
                <!-- Subtle background glow -->
                <div
                    class="absolute top-0 right-0 w-64 h-64 bg-amber-500/5 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none light-glow-bg">
                </div>

                <div
                    class="flex flex-col md:flex-row justify-between items-start md:items-center border-b border-gray-800 pb-6 mb-10 gap-4 light-divider">
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wider mb-1 light-order-id-label">ID Pesanan</p>
                        <p class="text-xl text-white font-semibold light-order-id-value" x-text="order?.order_id"></p>
                    </div>
                    <div class="md:text-right">
                        <p class="text-xs text-gray-500 uppercase tracking-wider mb-1 light-order-id-label">Klien</p>
                        <p class="text-white light-order-id-value" x-text="order?.client_name"></p>
                    </div>
                </div>

                <!-- Timeline -->
                <div class="relative overflow-x-auto pb-4">
                    <div class="min-w-[600px] xl:min-w-0">
                        <!-- Progress Bar Line -->
                        <div class="absolute left-0 top-8 w-full h-1 bg-gray-800 rounded light-progress-track">
                            <div class="h-full bg-amber-500 transition-all duration-1000 shadow-[0_0_10px_rgba(245,158,11,0.5)]"
                                :style="'width:' + getProgressBarWidth() + '%'">
                            </div>
                        </div>

                        <div class="relative flex justify-between items-start">
                            <template x-for="(phase, index) in phases" :key="phase.id">
                                <div class="flex flex-col items-center w-28 relative group">
                                    <!-- Completed -->
                                    <template x-if="getPhaseState(phase.sort_order) === 'completed'">
                                        <div class="w-8 h-8 rounded-full bg-amber-500 flex items-center justify-center border-4 border-[#111] z-10 shadow-[0_0_15px_rgba(245,158,11,0.5)]">
                                            <svg class="w-4 h-4 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        </div>
                                    </template>
                                    <!-- Current -->
                                    <template x-if="getPhaseState(phase.sort_order) === 'current'">
                                        <div class="w-8 h-8 rounded-full bg-black border-2 border-amber-500 flex items-center justify-center z-10 animate-pulse">
                                            <div class="w-3 h-3 rounded-full bg-amber-500"></div>
                                        </div>
                                    </template>
                                    <!-- Pending -->
                                    <template x-if="getPhaseState(phase.sort_order) === 'pending'">
                                        <div class="w-8 h-8 rounded-full bg-gray-800 border-4 border-[#111] flex items-center justify-center z-10 light-phase-pending"></div>
                                    </template>

                                    <!-- Label -->
                                    <p class="mt-4 text-[11px] uppercase tracking-wide font-bold text-center leading-tight"
                                        :class="getPhaseState(phase.sort_order) === 'current' ? 'text-amber-500' : (getPhaseState(phase.sort_order) === 'completed' ? 'text-white' : 'text-gray-600')"
                                        x-text="phase.name">
                                    </p>
                                    
                                    <!-- Detail (if current) -->
                                    <template x-if="getPhaseState(phase.sort_order) === 'current' && order.current_status_name">
                                        <p class="text-[10px] text-amber-500/80 mt-1 text-center font-medium leading-tight px-1">
                                            Tahap: <span x-text="order.current_status_name"></span>
                                        </p>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-800 pt-6 light-divider">
                    <p class="text-white text-sm font-medium light-order-id-value">Estimasi Selesai: <span class="text-amber-500 font-semibold" x-text="order?.estimated_completion_date || 'Belum diatur'"></span></p>
                </div>

                <!-- Action Buttons -->
                <div class="mt-8 pt-8 border-t border-gray-800 flex flex-wrap gap-4 justify-center light-divider">
                    <a :href="'/order/' + encodeURIComponent(order?.order_id) + '/invoice.pdf'"
                        class="flex items-center gap-2 border border-gray-700 hover:border-amber-500 hover:text-amber-500 bg-transparent px-6 py-3 text-sm text-gray-300 transition-all duration-300 group no-underline light-btn-secondary"
                        download>
                        <svg class="w-4 h-4 group-hover:animate-bounce" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                        Unduh Invoice PDF
                    </a>
                    <a :href="'/order/' + encodeURIComponent(order?.order_id) + '/receipt.pdf'"
                        class="flex items-center gap-2 border border-gray-700 hover:border-amber-500 hover:text-amber-500 bg-transparent px-6 py-3 text-sm text-gray-300 transition-all duration-300 group no-underline light-btn-secondary"
                        download>
                        <svg class="w-4 h-4 group-hover:animate-bounce" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                        Unduh Kwitansi PDF
                    </a>
                </div>
            </div>
        </div>
    </section>
    <!-- Instagram Showcase Section -->
    @if($instagramPosts->isNotEmpty())
    <section id="instagram" class="py-20 bg-black light-bg-primary overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between mb-10">
                <div>
                    <p class="text-amber-500 text-xs font-semibold tracking-[0.3em] uppercase mb-3 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                        Instagram
                    </p>
                    <h2 class="text-3xl md:text-4xl font-bold text-white light-section-title">Sedang Tren Sekarang</h2>
                </div>
                <a href="https://instagram.com" target="_blank"
                    class="hidden md:flex items-center gap-2 text-amber-500 hover:text-white transition-colors text-sm uppercase tracking-wider font-semibold">
                    Lihat Semua <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>

            <!-- Horizontal Scroll Container -->
            <div class="relative">
                <!-- Fade edges -->
                <div class="absolute left-0 top-0 bottom-0 w-8 bg-gradient-to-r from-black to-transparent z-10 pointer-events-none light-fade-left"></div>
                <div class="absolute right-0 top-0 bottom-0 w-8 bg-gradient-to-l from-black to-transparent z-10 pointer-events-none light-fade-right"></div>

                <div class="flex gap-4 overflow-x-auto pb-4 hide-scroll snap-x snap-mandatory" id="instagram-scroll">
                    @foreach($instagramPosts as $i => $post)
                    <a href="{{ $post->instagram_url }}" target="_blank" rel="noopener noreferrer"
                        class="group relative flex-shrink-0 snap-start cursor-pointer"
                        style="width: 180px;">

                        <!-- Card -->
                        <div class="relative overflow-hidden rounded-xl" style="aspect-ratio: 9/16;">
                            <!-- Thumbnail -->
                            <img src="{{ $post->thumbnail_url }}"
                                alt="{{ $post->title ?? 'Instagram Post ' . ($i + 1) }}"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                loading="lazy">

                            <!-- Dark overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/10 to-transparent opacity-70 group-hover:opacity-90 transition-opacity duration-300"></div>

                            <!-- Number badge -->
                            <div class="absolute bottom-3 left-3 z-10">
                                <span class="text-white font-black leading-none select-none"
                                    style="font-size: 3.5rem; opacity: 0.9; text-shadow: 0 2px 8px rgba(0,0,0,0.8); font-family: 'Cinzel', serif;">{{ $i + 1 }}</span>
                            </div>

                            <!-- Instagram icon top-right -->
                            <div class="absolute top-3 right-3 z-10 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div class="w-8 h-8 rounded-full bg-black/60 backdrop-blur-sm flex items-center justify-center">
                                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                    </svg>
                                </div>
                            </div>

                            <!-- Title on hover -->
                            @if($post->title)
                            <div class="absolute bottom-0 left-0 right-0 p-3 z-10 translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                                <p class="text-white text-xs font-semibold leading-tight line-clamp-2 mt-8">{{ $post->title }}</p>
                            </div>
                            @endif
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>

            <!-- Mobile: Lihat Semua -->
            <div class="mt-6 text-center md:hidden">
                <a href="https://instagram.com" target="_blank"
                    class="inline-flex items-center gap-2 text-amber-500 hover:text-white transition-colors text-sm uppercase tracking-wider font-semibold">
                    Lihat Semua <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
    </section>
    @endif

    <!-- Packages / Pricing Section -->
    <section id="services" class="py-24 bg-black light-bg-primary relative overflow-hidden">
        <!-- Background decorative elements -->
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-amber-500/5 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-amber-500/3 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16">
                <p class="text-amber-500 text-xs font-semibold tracking-[0.3em] uppercase mb-4">Paket Layanan</p>
                <h2 class="text-3xl md:text-5xl font-bold text-white mb-4 light-section-title">Pilih Paket Yang Sesuai</h2>
                <p class="text-gray-400 max-w-2xl mx-auto text-lg light-section-subtitle">Setiap paket dirancang untuk memenuhi kebutuhan yang berbeda. Dari dokumentasi sederhana hingga produksi sinematik penuh.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-{{ min(count($packages), 3) }} gap-6 lg:gap-8 max-w-5xl mx-auto">
                @forelse($packages as $package)
                    <div class="relative group">
                        {{-- Popular badge --}}
                        @if($package->is_popular)
                        <div class="absolute -top-4 left-1/2 -translate-x-1/2 z-20">
                            <span class="bg-amber-500 text-black text-[10px] font-bold uppercase tracking-[0.2em] px-5 py-1.5 inline-block shadow-lg shadow-amber-500/30">Populer</span>
                        </div>
                        @endif

                        <div class="h-full bg-[#111] border {{ $package->is_popular ? 'border-amber-500/50' : 'border-gray-800' }} p-8 relative overflow-hidden transition-all duration-500 hover:border-amber-500/30 {{ $package->is_popular ? 'shadow-[0_0_40px_rgba(245,158,11,0.08)]' : '' }} flex flex-col light-package-card">
                            {{-- Subtle glow for popular --}}
                            @if($package->is_popular)
                            <div class="absolute top-0 right-0 w-40 h-40 bg-amber-500/5 rounded-full blur-3xl -mr-10 -mt-10 pointer-events-none light-glow-bg"></div>
                            @endif

                            {{-- Package name --}}
                            <h3 class="text-lg font-bold text-white uppercase tracking-wider mb-2 relative z-10 light-package-name">{{ $package->name }}</h3>

                            @if($package->description)
                            <p class="text-gray-500 text-sm mb-6 relative z-10 light-package-desc">{{ $package->description }}</p>
                            @endif

                            {{-- Price --}}
                            <div class="mb-8 relative z-10">
                                <div class="flex items-baseline gap-1">
                                    <span class="text-xs text-gray-500 uppercase light-package-desc">Rp</span>
                                    <span class="text-4xl font-bold text-white light-package-price">{{ number_format($package->price, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            {{-- Features --}}
                            @if($package->features && count($package->features) > 0)
                            <ul class="space-y-3 mb-8 flex-1 relative z-10">
                                @foreach($package->features as $feature)
                                <li class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span class="text-gray-300 text-sm light-feature-text">{{ $feature }}</span>
                                </li>
                                @endforeach
                            </ul>
                            @endif

                            {{-- CTA Button --}}
                            <a href="https://wa.me/?text={{ urlencode('Halo, saya tertarik dengan paket ' . $package->name . ' (' . $package->formattedPrice() . '). Bisakah saya mendapatkan informasi lebih lanjut?') }}"
                               target="_blank"
                               class="block w-full text-center py-3.5 text-sm font-semibold uppercase tracking-wider transition-all duration-300 relative z-10
                                      {{ $package->is_popular
                                          ? 'bg-amber-500 text-black hover:bg-amber-400 shadow-lg shadow-amber-500/20'
                                          : 'border border-gray-700 text-gray-300 hover:border-amber-500 hover:text-amber-500 light-package-btn-outline' }}">
                                Pilih Paket
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-16">
                        <p class="text-gray-500 light-no-content">Paket layanan belum tersedia.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Portfolio / YouTube Cards Section -->
    <section id="portfolio" class="py-24 bg-black light-bg-primary">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-end mb-12">
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-2 light-portfolio-title">
                        {{ $settings['portfolio_title'] ?? 'Featured Masterpieces' }}</h2>
                    <p class="text-gray-400 light-portfolio-subtitle">
                        {{ $settings['portfolio_subtitle'] ?? 'Eksplorasi karya visual terbaik kami dari berbagai project.' }}
                    </p>
                </div>
                <a href="#"
                    class="hidden md:inline-block text-amber-500 hover:text-white transition-colors text-sm uppercase tracking-wider font-semibold">Lihat
                    Semua Karya &rarr;</a>
            </div>

            <!-- Video Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($portfolios as $portfolio)
                    <a href="{{ $portfolio->youtube_url ?? '#' }}" target="_blank"
                        class="group relative overflow-hidden cursor-pointer rounded-sm bg-gray-900 aspect-video block">
                        <img src="{{ $portfolio->thumbnail_url }}"
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                            alt="{{ $portfolio->title }}">

                        <!-- Dark Gradient Overlay -->
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent opacity-80 group-hover:opacity-90 transition-opacity duration-500">
                        </div>

                        <!-- Play Button Indicator -->
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div
                                class="w-16 h-16 rounded-full bg-amber-500/90 flex items-center justify-center opacity-0 group-hover:opacity-100 transform scale-75 group-hover:scale-100 transition-all duration-500 shadow-[0_0_20px_rgba(245,158,11,0.6)] backdrop-blur-sm">
                                <svg class="w-8 h-8 text-black ml-1" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7z" />
                                </svg>
                            </div>
                        </div>

                        <!-- Text Info -->
                        <div
                            class="absolute bottom-0 left-0 p-6 w-full transform translate-y-2 group-hover:translate-y-0 transition-transform duration-500">
                            <p class="text-amber-500 text-xs font-semibold tracking-widest uppercase mb-2">
                                {{ $portfolio->category }}</p>
                            <h3 class="text-white text-xl md:text-2xl font-bold brand-font">{{ $portfolio->title }}</h3>
                        </div>
                    </a>
                @empty
                    <!-- Fallback if no portfolios -->
                    <div class="col-span-3 text-center py-16">
                        <p class="text-gray-500 light-no-content">Belum ada portfolio yang ditambahkan.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-8 text-center md:hidden">
                <a href="#"
                    class="inline-block text-amber-500 hover:text-white transition-colors text-sm uppercase tracking-wider font-semibold">Lihat
                    Semua Karya &rarr;</a>
            </div>
        </div>
    </section>

    <!-- Footer Simple -->
    <footer class="bg-[#0a0a0a] border-t border-gray-900 light-footer">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="flex flex-col md:flex-row md:items-start gap-10">

                {{-- Kiri: Brand + Sosial + Copyright --}}
                <div class="flex-1 text-center md:text-left">
                    @if($brandLogoUrl)
                        <img src="{{ $brandLogoUrl }}" alt="{{ $settings['brand_name'] ?? 'Brand Logo' }}" class="h-14 w-auto object-contain mx-auto md:mx-0 mb-4">
                    @else
                        <span class="brand-font text-xl font-bold tracking-widest text-white mb-4 block light-footer-brand">{{ $settings['brand_name'] ?? 'LUMIÈRE' }}</span>
                    @endif

                    @if($socialLinks->isNotEmpty())
                        <div class="flex flex-wrap items-center justify-center md:justify-start gap-3 mb-6">
                            @foreach($socialLinks as $socialLink)
                                <a href="{{ $socialLink['url'] }}" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center rounded-full border border-gray-800 px-4 py-2 text-xs uppercase tracking-wider text-gray-300 hover:border-amber-500 hover:text-amber-400 transition-colors light-social-link">
                                    {{ $socialLink['label'] }}
                                </a>
                            @endforeach
                        </div>
                    @endif

                    <p class="text-gray-600 text-sm light-footer-text">
                        {{ $settings['footer_text'] ?? '© 2026 Lumière Videography. All rights reserved.' }}
                    </p>
                </div>

                {{-- Kanan: Maps --}}
                @if(!empty($settings['maps_embed_url']))
                <div class="w-full md:w-72 lg:w-80 flex-shrink-0">
                    <p class="text-xs text-gray-500 uppercase tracking-wider mb-2 flex items-center gap-1.5 justify-center md:justify-start light-text-muted">
                        <svg class="w-3.5 h-3.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        Lokasi Kami
                    </p>
                    <div class="rounded-xl overflow-hidden border border-gray-800 light-border" style="height: 200px;">
                        <iframe
                            src="{{ $settings['maps_embed_url'] }}"
                            width="100%"
                            height="100%"
                            style="border:0; display:block;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Lokasi Kami">
                        </iframe>
                    </div>
                </div>
                @endif

            </div>
        </div>
    </footer>

    <!-- Alpine.js for Track Order -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        function themeManager() {
            return {
                isDark: true,
                init() {
                    const saved = localStorage.getItem('theme');
                    if (saved === 'light') {
                        this.isDark = false;
                        document.documentElement.classList.remove('dark');
                        document.documentElement.classList.add('light');
                    } else {
                        this.isDark = true;
                        document.documentElement.classList.add('dark');
                        document.documentElement.classList.remove('light');
                    }
                },
                toggle() {
                    this.isDark = !this.isDark;
                    if (this.isDark) {
                        document.documentElement.classList.add('dark');
                        document.documentElement.classList.remove('light');
                        localStorage.setItem('theme', 'dark');
                    } else {
                        document.documentElement.classList.remove('dark');
                        document.documentElement.classList.add('light');
                        localStorage.setItem('theme', 'light');
                    }
                }
            }
        }

        function trackOrder() {
            return {
                orderId: '',
                order: null,
                phases: [],
                error: '',
                async track() {
                    if (!this.orderId.trim()) {
                        this.error = 'Masukkan ID Pesanan terlebih dahulu.';
                        return;
                    }
                    this.error = '';
                    try {
                        const res = await fetch('{{ route("track.order") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: JSON.stringify({ order_id: this.orderId.trim() })
                        });
                        const data = await res.json();
                        if (data.found) {
                            this.order = data.order;
                            this.phases = data.phases;
                        } else {
                            this.order = null;
                            this.phases = [];
                            this.error = 'Pesanan tidak ditemukan. Periksa kembali ID Anda.';
                        }
                    } catch (e) {
                        this.error = 'Terjadi kesalahan. Coba lagi nanti.';
                    }
                },
                getPhaseState(phaseSortOrder) {
                    if (!this.order) return 'pending';
                    
                    const currentPhaseOrder = this.order.current_phase_sort_order;
                    
                    if (!currentPhaseOrder) {
                        return 'pending';
                    }
                    
                    if (phaseSortOrder < currentPhaseOrder) return 'completed';
                    if (phaseSortOrder === currentPhaseOrder) return 'current';
                    return 'pending';
                },
                getProgressBarWidth() {
                    if (!this.order || !this.phases || this.phases.length === 0) return 0;
                    const currentIndex = this.phases.findIndex(p => p.sort_order === this.order.current_phase_sort_order);
                    if (currentIndex === -1) return 0;
                    if (this.phases.length <= 1) return 100;
                    // Because justify-between space elements evenly along 100% width,
                    // we calculate percentage directly out of Max Index.
                    return (currentIndex / (this.phases.length - 1)) * 100;
                }
            }
        }
    </script>

</body>

</html>
