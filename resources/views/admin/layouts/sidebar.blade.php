{{-- ══════════════════════════════════════════════════════
     DESKTOP SIDEBAR
     ══════════════════════════════════════════════════════ --}}
<aside class="hidden md:flex flex-col w-64 fixed inset-y-0 left-0 adm-sidebar-bg backdrop-blur-xl border-r adm-border-r z-40 transition-colors duration-200">
    <div class="h-20 flex items-center px-6 border-b adm-border-b">
        @php($adminSidebarLogoUrl = \App\Models\SiteSetting::brandLogoUrl($settings['brand_logo'] ?? null))
        @if($adminSidebarLogoUrl)
            <img src="{{ $adminSidebarLogoUrl }}" alt="{{ $settings['brand_name'] ?? 'Brand Logo' }}" class="h-10 w-auto object-contain max-w-[180px]">
        @else
            <h1 class="brand-font text-xl font-bold tracking-[0.2em] adm-text-primary">{{ $settings['brand_name'] ?? 'LUMIÈRE' }}</h1>
        @endif
    </div>
    <div class="flex-1 px-4 py-6 space-y-2 overflow-y-auto hide-scroll">
        <button @click="tab = 'dashboard'" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
            :class="tab === 'dashboard' ? 'bg-amber-500/10 text-amber-500' : 'adm-nav-item-inactive'">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            <span class="font-medium text-sm">Dashboard</span>
        </button>
        <button @click="tab = 'orders'" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
            :class="tab === 'orders' ? 'bg-amber-500/10 text-amber-500' : 'adm-nav-item-inactive'">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
            <span class="font-medium text-sm">Pesanan</span>
        </button>
        <button @click="tab = 'portfolios'" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
            :class="tab === 'portfolios' ? 'bg-amber-500/10 text-amber-500' : 'adm-nav-item-inactive'">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
            <span class="font-medium text-sm">Video</span>
        </button>
        <button @click="tab = 'packages'" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
            :class="tab === 'packages' ? 'bg-amber-500/10 text-amber-500' : 'adm-nav-item-inactive'">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            <span class="font-medium text-sm">Paket</span>
        </button>
        <button @click="tab = 'workflows'" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
            :class="tab === 'workflows' ? 'bg-amber-500/10 text-amber-500' : 'adm-nav-item-inactive'">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
            <span class="font-medium text-sm">Workflow</span>
        </button>
        <button @click="tab = 'settings'" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
            :class="tab === 'settings' ? 'bg-amber-500/10 text-amber-500' : 'adm-nav-item-inactive'">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            <span class="font-medium text-sm">Pengaturan</span>
        </button>
        <button @click="tab = 'instagram'" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
            :class="tab === 'instagram' ? 'bg-amber-500/10 text-amber-500' : 'adm-nav-item-inactive'">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
            <span class="font-medium text-sm">Instagram</span>
        </button>
    </div>
    <div class="h-20 px-6 border-t adm-border-top flex items-center justify-between">
        <div class="flex flex-col">
            <span class="text-xs adm-text-muted uppercase tracking-wide">Admin</span>
            <span class="text-sm font-medium adm-text-secondary">{{ Auth::user()->name }}</span>
        </div>
        <div class="flex items-center gap-2">
            {{-- Theme Toggle --}}
            <button @click="toggleTheme()" class="w-9 h-9 rounded-full adm-icon-btn flex items-center justify-center transition-colors active:scale-95" :title="isDark ? 'Switch to Light Mode' : 'Switch to Dark Mode'">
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
                <button type="submit" class="w-9 h-9 rounded-full adm-icon-btn flex items-center justify-center transition-colors active:scale-95 group">
                    <svg class="w-4 h-4 adm-text-secondary group-hover:text-red-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</aside>
