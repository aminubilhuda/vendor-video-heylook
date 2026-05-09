<!DOCTYPE html>
<html lang="id" id="admin-html">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <title>@yield('title', 'Dashboard') — {{ $settings['brand_name'] ?? 'LUMIÈRE' }} Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cinzel:wght@400;700&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Prevent flash of wrong admin theme -->
    <script>
        (function() {
            var t = localStorage.getItem('admin_theme');
            if (t === 'light') document.getElementById('admin-html').classList.add('admin-light');
            else document.getElementById('admin-html').classList.add('admin-dark');
        })();
    </script>
    <style>
        * { font-family: 'Inter', sans-serif; -webkit-tap-highlight-color: transparent; }
        .brand-font { font-family: 'Cinzel', serif; }
        body { padding-bottom: env(safe-area-inset-bottom, 0); }
        .hide-scroll::-webkit-scrollbar { display: none; }
        .hide-scroll { -ms-overflow-style: none; scrollbar-width: none; }

        /* Page transition */
        .page-enter { animation: fadeInScale 0.3s ease-out; }
        @keyframes fadeInScale {
            from { opacity: 0; transform: scale(0.98); }
            to { opacity: 1; transform: scale(1); }
        }

        /* Modal backdrop */
        .modal-backdrop { animation: fadeIn 0.2s ease-out; }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* Modal sheet */
        .modal-sheet { animation: sheetUp 0.3s cubic-bezier(0.32, 0.72, 0, 1); }
        @keyframes sheetUp {
            from { transform: translateY(100%); }
            to { transform: translateY(0); }
        }
        @media (min-width: 768px) {
            .modal-sheet { animation: modalPop 0.3s cubic-bezier(0.32, 0.72, 0, 1); }
            @keyframes modalPop {
                from { transform: scale(0.95); opacity: 0; }
                to { transform: scale(1); opacity: 1; }
            }
        }

        /* Active nav */
        .nav-active { color: #f59e0b; }
        .nav-active-mobile::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 50%;
            transform: translateX(-50%);
            width: 4px;
            height: 4px;
            background: #f59e0b;
            border-radius: 50%;
        }

        /* ── DARK MODE (default) ── */
        html.admin-dark body { background-color: #0a0a0a; color: #ffffff; }
        html.admin-dark .adm-bg-base    { background-color: #0a0a0a; }
        html.admin-dark .adm-bg-surface { background-color: #111111; }
        html.admin-dark .adm-bg-elevated{ background-color: #1a1a1a; }
        html.admin-dark .adm-border     { border-color: rgba(55,65,81,0.5); }
        html.admin-dark .adm-border-top { border-top-color: rgba(55,65,81,0.5); }
        html.admin-dark .adm-border-b   { border-bottom-color: rgba(55,65,81,0.5); }
        html.admin-dark .adm-border-r   { border-right-color: rgba(55,65,81,0.5); }
        html.admin-dark .adm-text-primary   { color: #ffffff; }
        html.admin-dark .adm-text-secondary { color: #9ca3af; }
        html.admin-dark .adm-text-muted     { color: #6b7280; }
        html.admin-dark .adm-nav-bg  { background-color: rgba(10,10,10,0.9); }
        html.admin-dark .adm-sidebar-bg { background-color: rgba(10,10,10,0.95); }
        html.admin-dark .adm-input-bg { background-color: #0a0a0a; border-color: #374151; color: #ffffff; }
        html.admin-dark .adm-input-bg::placeholder { color: #4b5563; }
        html.admin-dark .adm-btn-secondary { background-color: rgba(31,41,55,0.5); color: #d1d5db; }
        html.admin-dark .adm-btn-secondary:hover { background-color: rgba(55,65,81,0.5); color: #ffffff; }
        html.admin-dark .adm-icon-btn { background-color: rgba(31,41,55,0.8); }
        html.admin-dark .adm-icon-btn:hover { background-color: #374151; }
        html.admin-dark .adm-nav-item-inactive { color: #9ca3af; }
        html.admin-dark .adm-nav-item-inactive:hover { background-color: rgba(31,41,55,0.5); color: #d1d5db; }
        html.admin-dark .adm-bottomnav-bg { background-color: rgba(17,17,17,0.95); }
        html.admin-dark .adm-bottomnav-inactive { color: #6b7280; }
        html.admin-dark .adm-notes-bg { background-color: #0a0a0a; border-color: #1f2937; }
        html.admin-dark .adm-progress-track { background-color: #1f2937; }
        html.admin-dark .adm-empty-icon-bg { background-color: rgba(31,41,55,0.8); }
        html.admin-dark .adm-empty-text { color: #9ca3af; }
        html.admin-dark .adm-empty-subtext { color: #6b7280; }
        html.admin-dark .adm-toast-bg { background-color: rgba(16,185,129,0.1); border-color: rgba(16,185,129,0.2); color: #34d399; }

        /* ── LIGHT MODE ── */
        html.admin-light body { background-color: #f3f4f6; color: #111827; }
        html.admin-light .adm-bg-base    { background-color: #f3f4f6; }
        html.admin-light .adm-bg-surface { background-color: #ffffff; }
        html.admin-light .adm-bg-elevated{ background-color: #f9fafb; }
        html.admin-light .adm-border     { border-color: #e5e7eb; }
        html.admin-light .adm-border-top { border-top-color: #e5e7eb; }
        html.admin-light .adm-border-b   { border-bottom-color: #e5e7eb; }
        html.admin-light .adm-border-r   { border-right-color: #e5e7eb; }
        html.admin-light .adm-text-primary   { color: #111827; }
        html.admin-light .adm-text-secondary { color: #6b7280; }
        html.admin-light .adm-text-muted     { color: #9ca3af; }
        html.admin-light .adm-nav-bg  { background-color: rgba(255,255,255,0.92); }
        html.admin-light .adm-sidebar-bg { background-color: rgba(255,255,255,0.98); }
        html.admin-light .adm-input-bg { background-color: #f9fafb; border-color: #d1d5db; color: #111827; }
        html.admin-light .adm-input-bg::placeholder { color: #9ca3af; }
        html.admin-light .adm-btn-secondary { background-color: #f3f4f6; color: #374151; }
        html.admin-light .adm-btn-secondary:hover { background-color: #e5e7eb; color: #111827; }
        html.admin-light .adm-icon-btn { background-color: #f3f4f6; }
        html.admin-light .adm-icon-btn:hover { background-color: #e5e7eb; }
        html.admin-light .adm-nav-item-inactive { color: #6b7280; }
        html.admin-light .adm-nav-item-inactive:hover { background-color: #f3f4f6; color: #111827; }
        html.admin-light .adm-bottomnav-bg { background-color: rgba(255,255,255,0.97); }
        html.admin-light .adm-bottomnav-inactive { color: #9ca3af; }
        html.admin-light .adm-notes-bg { background-color: #f9fafb; border-color: #e5e7eb; }
        html.admin-light .adm-progress-track { background-color: #e5e7eb; }
        html.admin-light .adm-empty-icon-bg { background-color: #f3f4f6; }
        html.admin-light .adm-empty-text { color: #374151; }
        html.admin-light .adm-empty-subtext { color: #9ca3af; }
        html.admin-light .adm-toast-bg { background-color: rgba(16,185,129,0.08); border-color: rgba(16,185,129,0.25); color: #059669; }

        /* ── LIGHT MODE: override hardcoded dark Tailwind classes in dashboard ── */
        html.admin-light .bg-\[\#111\]   { background-color: #ffffff !important; }
        html.admin-light .bg-\[\#0a0a0a\] { background-color: #f9fafb !important; }
        html.admin-light .bg-\[\#1a1a1a\] { background-color: #f3f4f6 !important; }
        html.admin-light .border-gray-800\/50 { border-color: #e5e7eb !important; }
        html.admin-light .border-gray-800 { border-color: #d1d5db !important; }
        html.admin-light .border-gray-700 { border-color: #d1d5db !important; }
        html.admin-light .bg-gray-800\/50 { background-color: #f3f4f6 !important; }
        html.admin-light .bg-gray-800\/40 { background-color: #f3f4f6 !important; }
        html.admin-light .bg-gray-800\/80 { background-color: #e5e7eb !important; }
        html.admin-light .bg-gray-900\/80 { background-color: #f3f4f6 !important; }
        html.admin-light .text-white      { color: #111827 !important; }
        html.admin-light .text-gray-300   { color: #374151 !important; }
        html.admin-light .text-gray-400   { color: #6b7280 !important; }
        html.admin-light .text-gray-500   { color: #9ca3af !important; }
        html.admin-light .text-gray-600   { color: #9ca3af !important; }
        html.admin-light .bg-gray-800     { background-color: #e5e7eb !important; }
        html.admin-light .hover\:border-gray-700:hover { border-color: #d1d5db !important; }
        html.admin-light .hover\:border-gray-600:hover { border-color: #9ca3af !important; }
        html.admin-light .hover\:bg-gray-800\/50:hover { background-color: #e5e7eb !important; }
        html.admin-light .hover\:text-white:hover { color: #111827 !important; }
        html.admin-light .border-gray-700 { border-color: #d1d5db !important; }
        /* Modal/sheet backgrounds */
        html.admin-light .bg-\[\#0a0a0a\]\/90 { background-color: rgba(249,250,251,0.92) !important; }
        html.admin-light .bg-\[\#0a0a0a\]\/95 { background-color: rgba(255,255,255,0.97) !important; }
        html.admin-light .bg-\[\#111\]\/95 { background-color: rgba(255,255,255,0.97) !important; }
        /* Input fields in modals */
        html.admin-light input[class*="bg-[#0a0a0a]"],
        html.admin-light input[class*="bg-[#111]"],
        html.admin-light select[class*="bg-[#0a0a0a]"],
        html.admin-light select[class*="bg-[#111]"],
        html.admin-light textarea[class*="bg-[#0a0a0a]"],
        html.admin-light textarea[class*="bg-[#111]"] {
            background-color: #f9fafb !important;
            color: #111827 !important;
            border-color: #d1d5db !important;
        }
    </style>
    @stack('styles')
</head>

<body class="adm-bg-base adm-text-primary min-h-screen md:flex transition-colors duration-200" x-data="adminApp()" x-init="initTheme()" x-cloak>

    {{-- Desktop Sidebar --}}
    @include('admin.layouts.sidebar')

    {{-- Mobile Header --}}
    @include('admin.layouts.header')

    {{-- Main Content Area --}}
    <div class="flex-1 md:ml-64 flex flex-col min-h-screen">
        <main class="flex-1 pt-16 md:pt-10 pb-24 md:pb-12 px-4 sm:px-8 max-w-7xl mx-auto w-full relative">

            {{-- Success Toast --}}
            @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="fixed top-20 md:top-8 left-4 right-4 md:left-auto md:right-8 z-[60] max-w-sm">
                <div class="adm-toast-bg text-sm rounded-xl px-4 py-3 text-center backdrop-blur-xl">
                    {{ session('success') }}
                </div>
            </div>
            @endif

            @yield('content')

        </main>
    </div>

    {{-- Mobile Bottom Navigation --}}
    @include('admin.layouts.bottomnav')

    {{-- Modals --}}
    @yield('modals')

    {{-- Alpine.js App --}}
    <script>
        function adminApp() {
            return {
                tab: '{{ request()->get('tab', 'dashboard') }}',
                isDark: true,
                initTheme() {
                    const t = localStorage.getItem('admin_theme');
                    this.isDark = t !== 'light';
                },
                toggleTheme() {
                    this.isDark = !this.isDark;
                    const html = document.getElementById('admin-html');
                    if (this.isDark) {
                        html.classList.remove('admin-light');
                        html.classList.add('admin-dark');
                        localStorage.setItem('admin_theme', 'dark');
                    } else {
                        html.classList.remove('admin-dark');
                        html.classList.add('admin-light');
                        localStorage.setItem('admin_theme', 'light');
                    }
                },
                openCreateOrder: false,
                openCreatePortfolio: false,
                editingOrder: null,
                editingPortfolio: null,
                orderForm: {
                    client_name: '',
                    project_title: '',
                    package_id: '',
                    current_status_id: '',
                    duration_days: 1,
                    accommodation_cost: 0,
                    accommodation_days: 0,
                    total_price: 0,
                    dp_amount: 0,
                    payment_status: 'unpaid',
                    estimated_completion_date: '',
                    notes: ''
                },
                portfolioForm: {
                    title: '',
                    category: '',
                    youtube_url: '',
                    thumbnail_url: '',
                    is_featured: true
                },
                openCreatePackage: false,
                editingPackage: null,
                packageForm: {
                    name: '',
                    description: '',
                    price: '',
                    features_text: '',
                    is_popular: false,
                    is_active: true
                },
                openCreateInstagram: false,
                editingInstagram: null,
                instagramForm: {
                    title: '',
                    instagram_url: '',
                    thumbnail_url: '',
                    is_active: true,
                    uploadPreview: null,
                    uploadFile: null
                },
                openCreatePhase: false,
                editingPhase: null,
                phaseForm: {
                    name: '',
                    sort_order: ''
                },
                openCreateStatus: false,
                editingStatus: null,
                statusForm: {
                    phase_id: '',
                    name: '',
                    sort_order: ''
                },
                @stack('alpine-data')
            }
        }
    </script>
    @stack('scripts')
</body>

</html>
