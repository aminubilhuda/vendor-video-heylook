{{-- ══════════════════════════════════════════════════════
     MOBILE HEADER (Sticky)
     ══════════════════════════════════════════════════════ --}}
<header class="md:hidden fixed top-0 left-0 right-0 z-50 adm-nav-bg backdrop-blur-xl border-b adm-border-b transition-colors duration-200"
        style="padding-top: env(safe-area-inset-top, 0)">
    <div class="flex items-center justify-between px-4 h-14 max-w-lg mx-auto">
        @php($adminLogoUrl = \App\Models\SiteSetting::brandLogoUrl($settings['brand_logo'] ?? null))
        @if($adminLogoUrl)
            <img src="{{ $adminLogoUrl }}" alt="{{ $settings['brand_name'] ?? 'Brand Logo' }}" class="h-8 w-auto object-contain max-w-[140px]">
        @else
            <h1 class="brand-font text-lg font-bold tracking-[0.2em] adm-text-primary">{{ $settings['brand_name'] ?? 'LUMIÈRE' }}</h1>
        @endif
        <div class="flex items-center gap-2">
            {{-- Theme Toggle --}}
            <button @click="toggleTheme()" class="w-9 h-9 rounded-full adm-icon-btn flex items-center justify-center transition-colors active:scale-95">
                <svg x-show="isDark" class="w-4 h-4 adm-text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                </svg>
                <svg x-show="!isDark" class="w-4 h-4 adm-text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
                </svg>
            </button>
            {{-- Logout --}}
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="w-9 h-9 rounded-full adm-icon-btn flex items-center justify-center hover:text-red-400 transition-colors active:scale-95">
                    <svg class="w-4 h-4 adm-text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</header>
