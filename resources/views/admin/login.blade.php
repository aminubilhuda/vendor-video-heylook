<!DOCTYPE html>
<html lang="id" id="login-html">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Login — {{ \App\Models\SiteSetting::get('brand_name', 'LUMIÈRE') }} Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cinzel:wght@400;700&display=swap"
        rel="stylesheet">
    <script>
        (function() {
            var t = localStorage.getItem('admin_theme');
            if (t === 'light') document.getElementById('login-html').classList.add('admin-light');
            else document.getElementById('login-html').classList.add('admin-dark');
        })();
    </script>
    <style>
        * { font-family: 'Inter', sans-serif; -webkit-tap-highlight-color: transparent; }
        .brand-font { font-family: 'Cinzel', serif; }
        html.admin-dark  body { background-color: #0a0a0a; }
        html.admin-light body { background-color: #f3f4f6; }
        html.admin-dark  .login-card { background-color: #111; border-color: rgba(55,65,81,0.5); }
        html.admin-light .login-card { background-color: #ffffff; border-color: #e5e7eb; }
        html.admin-dark  .login-label { color: #9ca3af; }
        html.admin-light .login-label { color: #6b7280; }
        html.admin-dark  .login-input { background-color: #0a0a0a; border-color: #374151; color: #ffffff; }
        html.admin-light .login-input { background-color: #f9fafb; border-color: #d1d5db; color: #111827; }
        html.admin-dark  .login-input::placeholder { color: #4b5563; }
        html.admin-light .login-input::placeholder { color: #9ca3af; }
        html.admin-dark  .login-title { color: #ffffff; }
        html.admin-light .login-title { color: #111827; }
        html.admin-dark  .login-sub { color: #6b7280; }
        html.admin-light .login-sub { color: #9ca3af; }
        html.admin-dark  .login-footer { color: #374151; }
        html.admin-light .login-footer { color: #9ca3af; }
        html.admin-dark  .login-remember { color: #9ca3af; }
        html.admin-light .login-remember { color: #6b7280; }
        html.admin-dark  .login-toggle { background-color: rgba(31,41,55,0.8); color: #9ca3af; }
        html.admin-light .login-toggle { background-color: #e5e7eb; color: #6b7280; }
        html.admin-dark  .login-toggle:hover { background-color: #374151; }
        html.admin-light .login-toggle:hover { background-color: #d1d5db; }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-4 transition-colors duration-200">
    <!-- Ambient glow -->
    <div class="fixed top-0 left-1/2 -translate-x-1/2 w-96 h-96 bg-amber-500/5 rounded-full blur-[120px] pointer-events-none"></div>

    <!-- Theme toggle -->
    <button onclick="(function(){var h=document.getElementById('login-html');var d=h.classList.contains('admin-dark');if(d){h.classList.remove('admin-dark');h.classList.add('admin-light');localStorage.setItem('admin_theme','light');}else{h.classList.remove('admin-light');h.classList.add('admin-dark');localStorage.setItem('admin_theme','dark');}})()"
        class="fixed top-4 right-4 w-9 h-9 rounded-full login-toggle flex items-center justify-center transition-colors z-10">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"/>
        </svg>
    </button>

    <div class="w-full max-w-sm relative z-10">
        <!-- Logo -->
        <div class="text-center mb-10">
            @php($loginLogoUrl = \App\Models\SiteSetting::brandLogoUrl(\App\Models\SiteSetting::get('brand_logo', '')))
            @if($loginLogoUrl)
                <img src="{{ $loginLogoUrl }}" alt="{{ \App\Models\SiteSetting::get('brand_name', 'LUMIÈRE') }}" class="h-16 w-auto object-contain mx-auto">
            @else
                <h1 class="brand-font text-3xl font-bold tracking-[0.3em] login-title">
                    {{ \App\Models\SiteSetting::get('brand_name', 'LUMIÈRE') }}
                </h1>
            @endif
            <p class="login-sub text-sm mt-2 tracking-wider">ADMIN PANEL</p>
        </div>

        <!-- Login Card -->
        <div class="login-card border rounded-2xl p-8 shadow-2xl backdrop-blur-xl">
            @if ($errors->any())
                <div class="mb-6 bg-red-500/10 border border-red-500/20 rounded-xl p-4">
                    <p class="text-red-400 text-sm text-center">{{ $errors->first() }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-xs login-label uppercase tracking-wider mb-2 font-medium">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="login-input w-full border rounded-xl px-4 py-3.5 text-sm focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all"
                        placeholder="admin@lumiere.com">
                </div>

                <div>
                    <label class="block text-xs login-label uppercase tracking-wider mb-2 font-medium">Password</label>
                    <input type="password" name="password" required
                        class="login-input w-full border rounded-xl px-4 py-3.5 text-sm focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all"
                        placeholder="••••••••">
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember"
                            class="w-4 h-4 rounded border-gray-700 bg-transparent text-amber-500 focus:ring-amber-500/20">
                        <span class="login-remember text-xs">Ingat saya</span>
                    </label>
                </div>

                <button type="submit"
                    class="w-full bg-amber-500 hover:bg-amber-400 text-black font-semibold py-3.5 rounded-xl text-sm uppercase tracking-wider transition-all duration-200 active:scale-[0.98] shadow-lg shadow-amber-500/20">
                    Masuk
                </button>
            </form>
        </div>

        <p class="text-center login-footer text-xs mt-8">© 2026 HeyLook Videography</p>
    </div>
</body>

</html>
