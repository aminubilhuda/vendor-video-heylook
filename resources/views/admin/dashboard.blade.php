@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    {{-- ═══════════════════════════════════════════════════
         TAB: DASHBOARD
         ═══════════════════════════════════════════════════ --}}
    <div x-show="tab === 'dashboard'" x-transition:enter="page-enter" class="py-2">

        {{-- Greeting --}}
        <div class="mb-8">
            <p class="text-gray-400 text-sm">Selamat datang kembali,</p>
            <h2 class="text-3xl font-bold mt-1">{{ Auth::user()->name }} <span class="text-2xl">👋</span></h2>
        </div>

        {{-- Stats Grid --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-10">
            <div class="bg-[#111] border border-gray-800/50 rounded-2xl p-5 hover:border-amber-500/30 transition-colors">
                <div class="w-10 h-10 rounded-xl bg-amber-500/10 flex items-center justify-center mb-4">
                    <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                </div>
                <p class="text-3xl font-bold">{{ $totalOrders }}</p>
                <p class="text-sm text-gray-400 mt-1">Total Pesanan</p>
            </div>

            <div class="bg-[#111] border border-gray-800/50 rounded-2xl p-5 hover:border-blue-500/30 transition-colors">
                <div class="w-10 h-10 rounded-xl bg-blue-500/10 flex items-center justify-center mb-4">
                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <p class="text-3xl font-bold">{{ $activeOrders }}</p>
                <p class="text-sm text-gray-400 mt-1">Sedang Proses</p>
            </div>

            <div class="bg-[#111] border border-gray-800/50 rounded-2xl p-5 hover:border-purple-500/30 transition-colors">
                <div class="w-10 h-10 rounded-xl bg-purple-500/10 flex items-center justify-center mb-4">
                    <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                </div>
                <p class="text-3xl font-bold">{{ $totalPortfolios }}</p>
                <p class="text-sm text-gray-400 mt-1">Video Portfolio</p>
            </div>

            <div class="bg-[#111] border border-gray-800/50 rounded-2xl p-5 hover:border-emerald-500/30 transition-colors">
                <div class="w-10 h-10 rounded-xl bg-emerald-500/10 flex items-center justify-center mb-4">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <p class="text-3xl font-bold">{{ $deliveredOrders }}</p>
                <p class="text-sm text-gray-400 mt-1">Selesai</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            {{-- Quick Actions --}}
            <div>
                <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-4">Aksi Cepat</h3>
                <div class="flex flex-col sm:flex-row gap-3">
                    <button @click="tab = 'orders'; $nextTick(() => { openCreateOrder = true })"
                        class="flex-1 flex items-center justify-center gap-2 bg-amber-500 text-black px-4 py-3 rounded-xl text-sm font-semibold active:scale-95 transition-transform hover:bg-amber-400 shadow-lg shadow-amber-500/10">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Pesanan Baru
                    </button>
                    <button @click="tab = 'portfolios'; $nextTick(() => { openCreatePortfolio = true })"
                        class="flex-1 flex items-center justify-center gap-2 bg-[#111] text-white px-4 py-3 rounded-xl text-sm font-medium active:scale-95 transition-transform border border-gray-800 hover:border-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah Video
                    </button>
                </div>
            </div>

            {{-- Recent Orders --}}
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider">Pesanan Terbaru</h3>
                    <button @click="tab = 'orders'" class="text-amber-500 text-xs font-medium hover:text-amber-400">Lihat Semua →</button>
                </div>
                <div class="space-y-3">
                    @forelse($recentOrders as $order)
                    <div class="bg-[#111] border border-gray-800/50 rounded-xl p-4 hover:border-gray-700 transition-colors cursor-pointer"
                         @click="tab = 'orders'">
                        <div class="flex items-start justify-between mb-2">
                            <div>
                                <p class="text-white font-semibold text-sm">{{ $order->order_id }}</p>
                                <p class="text-gray-400 text-xs mt-0.5">{{ $order->client_name }}</p>
                            </div>
                            <span class="text-[10px] text-end font-medium px-2 py-1 rounded-full border bg-blue-500/10 text-blue-400 border-blue-500/20">
                                {{ $order->currentStatus?->phase?->name ?? 'Unknown Phase' }}<br>
                                <span class="text-white">{{ $order->currentStatus?->name ?? 'Unknown Status' }}</span>
                            </span>
                        </div>
                        {{-- Mini progress bar --}}
                        <div class="w-full h-1 bg-gray-800 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-amber-500 to-amber-400 rounded-full transition-all" style="width: {{ $order->progressPercent() }}%"></div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-8 bg-[#111] border border-gray-800/50 rounded-xl">
                        <p class="text-gray-500 text-sm">Belum ada pesanan</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════
         TAB: ORDERS
         ═══════════════════════════════════════════════════ --}}
    <div x-show="tab === 'orders'" x-transition:enter="page-enter" class="py-2">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-bold">Daftar Pesanan</h2>
            <button @click="openCreateOrder = true; editingOrder = null; orderForm = {client_name:'',project_title:'',package_id:'',current_status_id:'',duration_days:1,accommodation_cost:0,accommodation_days:0,total_price:0,dp_amount:0,payment_status:'unpaid',estimated_completion_date:'',notes:''}"
                class="flex items-center gap-2 bg-amber-500 text-black px-5 py-2.5 rounded-xl font-semibold active:scale-95 transition-transform shadow-lg shadow-amber-500/20 hover:bg-amber-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span class="hidden sm:block text-sm">Tambah Pesanan</span>
            </button>
        </div>

        {{-- Orders Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($orders ?? [] as $order)
            <div class="bg-[#111] border border-gray-800/50 rounded-xl p-5 relative overflow-hidden hover:border-gray-700 transition-colors">
                {{-- Status indicator line --}}
                <div class="absolute left-0 top-0 bottom-0 w-1 {{ $order->currentStatus?->phase?->name === 'Final Delivery' ? 'bg-emerald-500' : ($order->currentStatus?->phase?->name === 'Post-Production' || $order->currentStatus?->phase?->name === 'Quality Control & Revision' ? 'bg-amber-500' : 'bg-blue-500') }}"></div>

                <div class="pl-2">
                    <div class="flex items-start justify-between mb-3">
                        <div>
                            <p class="text-white font-semibold flex items-center gap-2">
                                {{ $order->order_id }}
                            </p>
                            <p class="text-gray-400 text-sm mt-1">{{ $order->client_name }}</p>
                            @if($order->project_title)
                            <p class="text-gray-500 text-xs mt-0.5">{{ $order->project_title }}</p>
                            @endif
                        </div>
                        <span class="text-[10px] text-end font-medium px-2.5 py-1 rounded-full border flex-shrink-0 bg-blue-500/10 text-blue-400 border-blue-500/20">
                            {{ $order->currentStatus?->phase?->name ?? 'Unknown Phase' }}<br>
                            <span class="text-white">{{ $order->currentStatus?->name ?? 'Unknown Status' }}</span>
                        </span>
                    </div>

                    {{-- Progress bar --}}
                    <div class="w-full h-1.5 bg-gray-800 rounded-full overflow-hidden mb-4">
                        <div class="h-full bg-gradient-to-r from-amber-500 to-amber-400 rounded-full transition-all" style="width: {{ $order->progressPercent() }}%"></div>
                    </div>
                    
                    @if($order->notes)
                    <div class="mb-4 bg-[#0a0a0a] p-3 rounded-lg border border-gray-800">
                        <p class="text-xs text-gray-500 break-words">{{ $order->notes }}</p>
                    </div>
                    @endif

                    {{-- Price & Payment Info --}}
                    @if($order->total_price > 0)
                    <div class="mb-4 flex items-center justify-between text-xs">
                        <span class="text-white font-semibold">{{ $order->formattedTotalPrice() }}</span>
                        @php
                            $payColors = [
                                'unpaid' => 'text-red-400 bg-red-500/10 border-red-500/20',
                                'dp_paid' => 'text-amber-400 bg-amber-500/10 border-amber-500/20',
                                'paid' => 'text-emerald-400 bg-emerald-500/10 border-emerald-500/20',
                            ];
                        @endphp
                        <span class="text-[10px] font-medium px-2 py-0.5 rounded-full border {{ $payColors[$order->payment_status] ?? $payColors['unpaid'] }}">
                            {{ \App\Models\Order::paymentStatuses()[$order->payment_status] ?? 'Belum Bayar' }}
                        </span>
                    </div>
                    @endif

                    {{-- Action buttons --}}
                    <div class="flex items-center gap-2 border-t border-gray-800/50 pt-4 mt-auto">
                        <button @click="editingOrder = {{ $order->id }}; orderForm = {{ Illuminate\Support\Js::from(['client_name' => $order->client_name, 'project_title' => $order->project_title, 'package_id' => $order->package_id ?? '', 'current_status_id' => $order->current_status_id, 'duration_days' => $order->duration_days, 'accommodation_cost' => $order->accommodation_cost, 'accommodation_days' => $order->accommodation_days, 'total_price' => $order->total_price, 'dp_amount' => $order->dp_amount, 'payment_status' => $order->payment_status, 'estimated_completion_date' => $order->estimated_completion_date ? $order->estimated_completion_date->format('Y-m-d') : '', 'notes' => $order->notes]) }}; openCreateOrder = true"
                            class="flex-1 flex justify-center items-center gap-1.5 text-xs text-gray-300 hover:text-amber-500 hover:bg-amber-500/10 bg-gray-800/50 px-3 py-2 rounded-lg transition-colors active:scale-95">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            Edit
                        </button>
                        <form method="POST" action="{{ route('admin.orders.delete', $order) }}" onsubmit="return confirm('Hapus pesanan ini?')" class="flex-1">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-full flex justify-center items-center gap-1.5 text-xs text-gray-300 hover:text-red-400 hover:bg-red-500/10 bg-gray-800/50 px-3 py-2 rounded-lg transition-colors active:scale-95">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-16 bg-[#111] border border-gray-800/50 rounded-2xl">
                <div class="w-16 h-16 rounded-full bg-gray-800/80 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                </div>
                <p class="text-gray-400 font-medium">Belum ada pesanan</p>
                <p class="text-gray-500 text-sm mt-1">Pesanan yang Anda buat akan muncul di sini.</p>
                <button @click="openCreateOrder = true" class="text-amber-500 text-sm mt-4 font-semibold hover:text-amber-400">+ Tambah Pesanan Baru</button>
            </div>
            @endforelse
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════
         TAB: PORTFOLIOS
         ═══════════════════════════════════════════════════ --}}
    <div x-show="tab === 'portfolios'" x-transition:enter="page-enter" class="py-2">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-bold">Daftar Video</h2>
            <button @click="openCreatePortfolio = true; editingPortfolio = null; portfolioForm = {title:'',category:'',youtube_url:'',thumbnail_url:'',is_featured:true}"
                class="flex items-center gap-2 bg-amber-500 text-black px-5 py-2.5 rounded-xl font-semibold active:scale-95 transition-transform shadow-lg shadow-amber-500/20 hover:bg-amber-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span class="hidden sm:block text-sm">Tambah Video</span>
            </button>
        </div>

        {{-- Portfolio Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($portfolios ?? [] as $portfolio)
            <div class="bg-[#111] border border-gray-800/50 rounded-2xl overflow-hidden hover:border-gray-700 transition-colors group flex flex-col">
                {{-- Thumbnail --}}
                <div class="aspect-video relative bg-gray-900 border-b border-gray-800">
                    <img src="{{ $portfolio->thumbnail_url }}" alt="{{ $portfolio->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#111] via-transparent to-transparent"></div>
                    
                    @if($portfolio->youtube_url)
                    <a href="{{ $portfolio->youtube_url }}" target="_blank" class="absolute top-3 right-3 w-8 h-8 bg-black/60 backdrop-blur-md rounded-full flex items-center justify-center text-white hover:text-amber-500 hover:bg-black/80 transition-all z-10">
                        <svg class="w-4 h-4 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    </a>
                    @endif

                    @if(!$portfolio->is_featured)
                    <div class="absolute top-3 left-3 bg-gray-900/80 backdrop-blur-md text-gray-400 text-[10px] uppercase font-bold tracking-wider px-2.5 py-1 rounded-full border border-gray-700 z-10">
                        Hidden
                    </div>
                    @endif
                </div>

                {{-- Data --}}
                <div class="p-4 flex-1 flex flex-col">
                    <span class="text-amber-500 text-[10px] font-semibold uppercase tracking-widest mb-1 block">{{ $portfolio->category }}</span>
                    <h3 class="text-white font-bold text-lg brand-font leading-tight mb-4">{{ $portfolio->title }}</h3>
                    
                    {{-- Actions --}}
                    <div class="flex items-center gap-2 mt-auto pt-4 border-t border-gray-800/50">
                        <button @click="editingPortfolio = {{ $portfolio->id }}; portfolioForm = {{ Illuminate\Support\Js::from(['title' => $portfolio->title, 'category' => $portfolio->category, 'youtube_url' => $portfolio->youtube_url, 'thumbnail_url' => $portfolio->thumbnail_url, 'is_featured' => $portfolio->is_featured]) }}; openCreatePortfolio = true"
                            class="flex-1 flex items-center justify-center gap-1.5 text-xs text-gray-300 hover:text-amber-500 bg-gray-800/40 hover:bg-amber-500/10 px-3 py-2.5 rounded-lg transition-colors active:scale-95 font-medium">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            Edit
                        </button>
                        <form method="POST" action="{{ route('admin.portfolios.delete', $portfolio) }}" onsubmit="return confirm('Hapus portfolio ini?')" class="flex-1">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-full flex items-center justify-center gap-1.5 text-xs text-gray-300 hover:text-red-400 bg-gray-800/40 hover:bg-red-500/10 px-3 py-2.5 rounded-lg transition-colors active:scale-95 font-medium">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-16 bg-[#111] border border-gray-800/50 rounded-2xl">
                <div class="w-16 h-16 rounded-full bg-gray-800/80 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                </div>
                <p class="text-gray-400 font-medium">Belum ada portfolio video</p>
                <p class="text-gray-500 text-sm mt-1">Karya yang Anda tambahkan akan muncul di website.</p>
                <button @click="openCreatePortfolio = true" class="text-amber-500 text-sm mt-4 font-semibold hover:text-amber-400">+ Tambah Video Pertama</button>
            </div>
            @endforelse
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════
         TAB: PACKAGES
         ═══════════════════════════════════════════════════ --}}
    <div x-show="tab === 'packages'" x-transition:enter="page-enter" class="py-2">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-bold">Daftar Paket</h2>
            <button @click="openCreatePackage = true; editingPackage = null; packageForm = {name:'',description:'',price:'',features_text:'',is_popular:false,is_active:true}"
                class="flex items-center gap-2 bg-amber-500 text-black px-5 py-2.5 rounded-xl font-semibold active:scale-95 transition-transform shadow-lg shadow-amber-500/20 hover:bg-amber-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span class="hidden sm:block text-sm">Tambah Paket</span>
            </button>
        </div>

        {{-- Packages Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($packages ?? [] as $package)
            <div class="bg-[#111] border border-gray-800/50 rounded-2xl overflow-hidden hover:border-gray-700 transition-colors flex flex-col relative">
                {{-- Popular indicator --}}
                @if($package->is_popular)
                <div class="absolute top-4 right-4 z-10">
                    <span class="bg-amber-500 text-black text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full">★ Populer</span>
                </div>
                @endif

                {{-- Inactive indicator --}}
                @if(!$package->is_active)
                <div class="absolute top-4 {{ $package->is_popular ? 'right-24' : 'right-4' }} z-10">
                    <span class="bg-gray-900/80 backdrop-blur-md text-gray-400 text-[10px] uppercase font-bold tracking-wider px-2.5 py-1 rounded-full border border-gray-700">Nonaktif</span>
                </div>
                @endif

                <div class="p-6 flex-1 flex flex-col">
                    {{-- Header --}}
                    <div class="mb-4">
                        <h3 class="text-white font-bold text-lg mb-1">{{ $package->name }}</h3>
                        @if($package->description)
                        <p class="text-gray-500 text-sm">{{ $package->description }}</p>
                        @endif
                    </div>

                    {{-- Price --}}
                    <div class="mb-5 pb-5 border-b border-gray-800/50">
                        <p class="text-2xl font-bold text-white">{{ $package->formattedPrice() }}</p>
                    </div>

                    {{-- Features preview --}}
                    @if($package->features && count($package->features) > 0)
                    <div class="mb-4 flex-1">
                        <p class="text-xs text-gray-500 uppercase tracking-wider mb-3">{{ count($package->features) }} Fitur</p>
                        <ul class="space-y-2">
                            @foreach(array_slice($package->features, 0, 4) as $feature)
                            <li class="flex items-start gap-2 text-sm text-gray-400">
                                <svg class="w-4 h-4 text-amber-500/70 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                {{ $feature }}
                            </li>
                            @endforeach
                            @if(count($package->features) > 4)
                            <li class="text-xs text-gray-600 pl-6">+ {{ count($package->features) - 4 }} fitur lainnya</li>
                            @endif
                        </ul>
                    </div>
                    @endif

                    {{-- Actions --}}
                    <div class="flex items-center gap-2 pt-4 border-t border-gray-800/50 mt-auto">
                        <button @click="editingPackage = {{ $package->id }}; packageForm = {{ Illuminate\Support\Js::from(['name' => $package->name, 'description' => $package->description, 'price' => $package->price, 'features_text' => is_array($package->features) ? implode("\n", $package->features) : '', 'is_popular' => $package->is_popular, 'is_active' => $package->is_active]) }}; openCreatePackage = true"
                            class="flex-1 flex items-center justify-center gap-1.5 text-xs text-gray-300 hover:text-amber-500 bg-gray-800/40 hover:bg-amber-500/10 px-3 py-2.5 rounded-lg transition-colors active:scale-95 font-medium">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            Edit
                        </button>
                        <form method="POST" action="{{ route('admin.packages.delete', $package) }}" onsubmit="return confirm('Hapus paket ini?')" class="flex-1">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-full flex items-center justify-center gap-1.5 text-xs text-gray-300 hover:text-red-400 bg-gray-800/40 hover:bg-red-500/10 px-3 py-2.5 rounded-lg transition-colors active:scale-95 font-medium">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-16 bg-[#111] border border-gray-800/50 rounded-2xl">
                <div class="w-16 h-16 rounded-full bg-gray-800/80 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
                <p class="text-gray-400 font-medium">Belum ada paket layanan</p>
                <p class="text-gray-500 text-sm mt-1">Paket yang Anda tambahkan akan muncul di website.</p>
                <button @click="openCreatePackage = true" class="text-amber-500 text-sm mt-4 font-semibold hover:text-amber-400">+ Tambah Paket Pertama</button>
            </div>
            @endforelse
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════
         TAB: WORKFLOWS
         ═══════════════════════════════════════════════════ --}}
    <div x-show="tab === 'workflows'" x-transition:enter="page-enter" class="py-2">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-bold">Pengaturan Workflow & Status</h2>
            <button @click="openCreatePhase = true; editingPhase = null; phaseForm = {name:'', sort_order:''}"
                class="flex items-center gap-2 bg-amber-500 text-black px-5 py-2.5 rounded-xl font-semibold active:scale-95 transition-transform shadow-lg shadow-amber-500/20 hover:bg-amber-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span class="hidden sm:block text-sm">Tambah Fase Utama</span>
            </button>
        </div>

        <div class="space-y-6">
            @forelse($orderPhases ?? [] as $phase)
            <div class="bg-[#111] border border-gray-800/50 rounded-2xl p-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-gray-800/50 pb-4 mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-amber-500/10 text-amber-500 flex items-center justify-center font-bold">
                            {{ $phase->sort_order }}
                        </div>
                        <h3 class="text-lg font-bold text-white">{{ $phase->name }}</h3>
                    </div>
                    <div class="flex items-center gap-2">
                        <button @click="openCreateStatus = true; editingStatus = null; statusForm = {phase_id:'{{ $phase->id }}', name:'', sort_order:''}"
                            class="text-xs bg-gray-800 hover:bg-gray-700 text-white px-3 py-1.5 rounded-lg transition-colors">
                            + Tambah Sub-Status
                        </button>
                        <button @click="openCreatePhase = true; editingPhase = {{ $phase->id }}; phaseForm = {name:'{{ $phase->name }}', sort_order:'{{ $phase->sort_order }}'}"
                            class="text-xs text-amber-500 hover:text-amber-400 px-3 py-1.5 transition-colors">
                            Edit
                        </button>
                        <form method="POST" action="{{ route('admin.phases.delete', $phase) }}" onsubmit="return confirm('Hapus fase ini beserta semua sub-statusnya?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-500 hover:text-red-400 px-3 py-1.5 transition-colors">Hapus</button>
                        </form>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    @forelse($phase->statuses as $status)
                    <div class="bg-[#0a0a0a] border border-gray-800/50 rounded-xl p-3 flex justify-between items-center group">
                        <div class="flex items-center gap-2">
                            <span class="text-gray-500 text-xs">{{ $status->sort_order }}.</span>
                            <span class="text-sm text-gray-300">{{ $status->name }}</span>
                        </div>
                        <div class="opacity-0 group-hover:opacity-100 transition-opacity flex items-center gap-1">
                            <button @click="openCreateStatus = true; editingStatus = {{ $status->id }}; statusForm = {phase_id:'{{ $phase->id }}', name:'{{ $status->name }}', sort_order:'{{ $status->sort_order }}'}"
                                class="text-amber-500 hover:text-amber-400 p-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            </button>
                            <form method="POST" action="{{ route('admin.statuses.delete', $status) }}" onsubmit="return confirm('Hapus sub-status ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-400 p-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <p class="text-xs text-gray-500 italic p-2">Belum ada sub-status di fase ini.</p>
                    @endforelse
                </div>
            </div>
            @empty
            <div class="text-center py-16 bg-[#111] border border-gray-800/50 rounded-2xl">
                <p class="text-gray-400 font-medium">Belum ada fase yang dikonfigurasi</p>
                <button @click="openCreatePhase = true" class="text-amber-500 text-sm mt-4 font-semibold hover:text-amber-400">+ Tambah Fase</button>
            </div>
            @endforelse
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════
         TAB: INSTAGRAM POSTS
         ═══════════════════════════════════════════════════ --}}
    <div x-show="tab === 'instagram'" x-transition:enter="page-enter" class="py-2">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-2xl font-bold">Post Instagram</h2>
                <p class="text-sm adm-text-secondary mt-1">Kelola konten yang tampil di section "Sedang Tren" di website.</p>
            </div>
            <button @click="openCreateInstagram = true; editingInstagram = null; instagramForm = {title:'',instagram_url:'',thumbnail_url:'',is_active:true,uploadPreview:null,uploadFile:null}"
                class="flex items-center gap-2 bg-amber-500 text-black px-5 py-2.5 rounded-xl font-semibold active:scale-95 transition-transform shadow-lg shadow-amber-500/20 hover:bg-amber-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span class="hidden sm:block text-sm">Tambah Post</span>
            </button>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @forelse($instagramPosts ?? [] as $i => $post)
            <div class="relative group">
                <!-- Card portrait -->
                <div class="relative overflow-hidden rounded-xl bg-gray-900 border border-gray-800/50 hover:border-amber-500/30 transition-colors" style="aspect-ratio: 9/16;">
                    <img src="{{ $post->thumbnail_url }}" alt="{{ $post->title ?? 'Post ' . ($i+1) }}"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>

                    <!-- Number -->
                    <div class="absolute bottom-2 left-3">
                        <span class="text-white font-black" style="font-size: 2.5rem; opacity: 0.9; text-shadow: 0 2px 6px rgba(0,0,0,0.8); font-family: 'Cinzel', serif;">{{ $i + 1 }}</span>
                    </div>

                    <!-- Inactive badge -->
                    @if(!$post->is_active)
                    <div class="absolute top-2 left-2">
                        <span class="bg-gray-900/80 text-gray-400 text-[9px] uppercase font-bold px-2 py-0.5 rounded-full border border-gray-700">Hidden</span>
                    </div>
                    @endif

                    <!-- Hover actions -->
                    <div class="absolute inset-0 flex flex-col items-center justify-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200 bg-black/40">
                        <button @click="editingInstagram = {{ $post->id }}; instagramForm = {{ Illuminate\Support\Js::from(['title' => $post->title, 'instagram_url' => $post->instagram_url, 'thumbnail_url' => $post->thumbnail_url, 'is_active' => $post->is_active, 'uploadPreview' => null, 'uploadFile' => null]) }}; openCreateInstagram = true"
                            class="w-9 h-9 rounded-full bg-amber-500 flex items-center justify-center text-black hover:bg-amber-400 transition-colors active:scale-95">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        </button>
                        <form method="POST" action="{{ route('admin.instagram.delete', $post) }}" onsubmit="return confirm('Hapus post ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-9 h-9 rounded-full bg-red-500/80 flex items-center justify-center text-white hover:bg-red-500 transition-colors active:scale-95">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                    </div>
                </div>

                @if($post->title)
                <p class="text-xs adm-text-secondary mt-2 truncate">{{ $post->title }}</p>
                @endif
            </div>
            @empty
            <div class="col-span-full text-center py-16 bg-[#111] border border-gray-800/50 rounded-2xl">
                <div class="w-16 h-16 rounded-full bg-gray-800/80 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073z"/></svg>
                </div>
                <p class="text-gray-400 font-medium">Belum ada post Instagram</p>
                <p class="text-gray-500 text-sm mt-1">Tambahkan post untuk ditampilkan di section trending website.</p>
                <button @click="openCreateInstagram = true" class="text-amber-500 text-sm mt-4 font-semibold hover:text-amber-400">+ Tambah Post Pertama</button>
            </div>
            @endforelse
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════
         TAB: SETTINGS
         ═══════════════════════════════════════════════════ --}}
    <div x-show="tab === 'settings'" x-transition:enter="page-enter" class="py-2 max-w-4xl">
        <h2 class="text-2xl font-bold mb-8">Pengaturan Situs</h2>

        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-8">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-8">
                    {{-- Brand Section --}}
                    <div class="bg-[#111] border border-gray-800/50 rounded-2xl p-6">
                        <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-5 flex items-center gap-2">
                            <div class="w-6 h-6 rounded bg-amber-500/20 flex items-center justify-center">
                                <svg class="w-3.5 h-3.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path></svg>
                            </div>
                            Branding
                        </h3>
                        <div class="space-y-5">
                            <div>
                                <label class="block text-xs font-medium text-gray-400 mb-2">Nama Brand</label>
                                <input type="text" name="brand_name" value="{{ $settings['brand_name'] ?? '' }}"
                                    class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 focus:bg-[#111] transition-colors">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-400 mb-2">Upload Logo Brand</label>
                                <input type="file" name="brand_logo_upload" accept="image/png,image/jpeg,image/webp,image/svg+xml"
                                    class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm file:mr-4 file:border-0 file:bg-amber-500 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-black hover:file:bg-amber-400">
                                <p class="text-xs text-gray-500 mt-2">Logo ini dipakai di navbar/header dan di invoice/kwitansi. Maksimal 5MB.</p>
                                @if(!empty($settings['brand_logo']))
                                    <div class="mt-3 inline-flex items-center justify-center rounded-2xl border border-gray-800 bg-[#0a0a0a] p-4">
                                        <img src="{{ \App\Models\SiteSetting::brandLogoUrl($settings['brand_logo']) }}" alt="Brand Logo Preview" class="max-h-16 w-auto">
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Footer --}}
                    <div class="bg-[#111] border border-gray-800/50 rounded-2xl p-6">
                        <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-5 flex items-center gap-2">
                            <div class="w-6 h-6 rounded bg-emerald-500/20 flex items-center justify-center">
                                <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2"></path></svg>
                            </div>
                            Footer
                        </h3>
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-2">Teks Footer</label>
                            <input type="text" name="footer_text" value="{{ $settings['footer_text'] ?? '' }}"
                                class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 focus:bg-[#111] transition-colors">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-2 flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                Google Maps Embed URL
                            </label>
                            <input type="url" name="maps_embed_url" value="{{ $settings['maps_embed_url'] ?? '' }}"
                                class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 focus:bg-[#111] transition-colors"
                                placeholder="https://www.google.com/maps/embed?pb=...">
                            <p class="text-xs text-gray-600 mt-1.5">Buka Google Maps → Share → Embed a map → salin URL dari atribut <code class="text-amber-500/80">src</code> pada iframe.</p>
                            @if(!empty($settings['maps_embed_url']))
                            <div class="mt-3 rounded-xl overflow-hidden border border-gray-800" style="height: 160px;">
                                <iframe src="{{ $settings['maps_embed_url'] }}" width="100%" height="100%" style="border:0;" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                            @endif
                        </div>
                    </div>

                    {{-- Social Media --}}
                    <div class="bg-[#111] border border-gray-800/50 rounded-2xl p-6">
                        <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-5 flex items-center gap-2">
                            <div class="w-6 h-6 rounded bg-violet-500/20 flex items-center justify-center">
                                <svg class="w-3.5 h-3.5 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h6m-6 4h10M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            Media Sosial
                        </h3>
                        <div class="space-y-5">
                            @foreach(\App\Models\SiteSetting::socialPlatforms() as $socialKey => $socialLabel)
                                <div>
                                    <label class="block text-xs font-medium text-gray-400 mb-2">{{ $socialLabel }}</label>
                                    <input type="url" name="{{ $socialKey }}" value="{{ $settings[$socialKey] ?? '' }}"
                                        class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 focus:bg-[#111] transition-colors"
                                        placeholder="https://{{ strtolower(str_replace(' ', '', $socialLabel)) }}.com/...">
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Business Info --}}
                    <div class="bg-[#111] border border-gray-800/50 rounded-2xl p-6">
                        <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-5 flex items-center gap-2">
                            <div class="w-6 h-6 rounded bg-cyan-500/20 flex items-center justify-center">
                                <svg class="w-3.5 h-3.5 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            Info Bisnis / Invoice
                        </h3>
                        <div class="space-y-5">
                            <div>
                                <label class="block text-xs font-medium text-gray-400 mb-2">Email Bisnis</label>
                                <input type="email" name="business_email" value="{{ $settings['business_email'] ?? '' }}"
                                    class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 focus:bg-[#111] transition-colors"
                                    placeholder="heylookc@gmail.com">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-400 mb-2">Telepon</label>
                                <input type="text" name="business_phone" value="{{ $settings['business_phone'] ?? '' }}"
                                    class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 focus:bg-[#111] transition-colors"
                                    placeholder="+62-812-5914-7822">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-400 mb-2">Alamat</label>
                                <textarea name="business_address" rows="2"
                                    class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 focus:bg-[#111] transition-colors resize-none"
                                    placeholder="Perum Gedongombo Blok I-12, Kec. Semanding...">{{ $settings['business_address'] ?? '' }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Bank Account --}}
                    <div class="bg-[#111] border border-gray-800/50 rounded-2xl p-6">
                        <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-5 flex items-center gap-2">
                            <div class="w-6 h-6 rounded bg-pink-500/20 flex items-center justify-center">
                                <svg class="w-3.5 h-3.5 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                            </div>
                            Rekening Bank (Invoice)
                        </h3>
                        <div class="space-y-5">
                            <div>
                                <label class="block text-xs font-medium text-gray-400 mb-2">Nama Bank</label>
                                <input type="text" name="bank_name" value="{{ $settings['bank_name'] ?? '' }}"
                                    class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 focus:bg-[#111] transition-colors"
                                    placeholder="Bank BRI">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-400 mb-2">Nomor Rekening</label>
                                <input type="text" name="bank_account_number" value="{{ $settings['bank_account_number'] ?? '' }}"
                                    class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 focus:bg-[#111] transition-colors"
                                    placeholder="6570 0102 2835 537">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-400 mb-2">Atas Nama</label>
                                <input type="text" name="bank_account_holder" value="{{ $settings['bank_account_holder'] ?? '' }}"
                                    class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 focus:bg-[#111] transition-colors"
                                    placeholder="Wira Yudha">
                            </div>
                        </div>
                    </div>

                    {{-- Portfolio Section --}}
                    <div class="bg-[#111] border border-gray-800/50 rounded-2xl p-6">
                        <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-5 flex items-center gap-2">
                            <div class="w-6 h-6 rounded bg-blue-500/20 flex items-center justify-center">
                                <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            </div>
                            Bagian Portfolio
                        </h3>
                        <div class="space-y-5">
                            <div>
                                <label class="block text-xs font-medium text-gray-400 mb-2">Judul Portfolio</label>
                                <input type="text" name="portfolio_title" value="{{ $settings['portfolio_title'] ?? '' }}"
                                    class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 focus:bg-[#111] transition-colors">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-400 mb-2">Subtitle Portfolio</label>
                                <input type="text" name="portfolio_subtitle" value="{{ $settings['portfolio_subtitle'] ?? '' }}"
                                    class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 focus:bg-[#111] transition-colors">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Hero Section --}}
                <div class="bg-[#111] border border-gray-800/50 rounded-2xl p-6 h-fit">
                    <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-5 flex items-center gap-2">
                        <div class="w-6 h-6 rounded bg-purple-500/20 flex items-center justify-center">
                            <svg class="w-3.5 h-3.5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        Hero / Beranda
                    </h3>
                    <div class="space-y-5">
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-2">Judul Utama</label>
                            <input type="text" name="hero_title" value="{{ $settings['hero_title'] ?? '' }}"
                                class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 focus:bg-[#111] transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-2">Judul Aksen (Emas & Italic)</label>
                            <input type="text" name="hero_title_accent" value="{{ $settings['hero_title_accent'] ?? '' }}"
                                class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 focus:bg-[#111] transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-2">Deskripsi Subtitle</label>
                            <textarea name="hero_subtitle" rows="3"
                                class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 focus:bg-[#111] transition-colors resize-none">{{ $settings['hero_subtitle'] ?? '' }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-2">Teks Tombol CTA</label>
                            <input type="text" name="hero_cta_text" value="{{ $settings['hero_cta_text'] ?? '' }}"
                                class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 focus:bg-[#111] transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-2">Sumber Hero Background</label>
                            <div class="grid grid-cols-1 gap-3">
                                <label class="flex items-center gap-3 rounded-xl border border-gray-800 bg-[#0a0a0a] px-4 py-3 cursor-pointer">
                                    <input type="radio" name="hero_media_source" value="image" {{ ($settings['hero_media_source'] ?? 'video_url') === 'image' ? 'checked' : '' }}>
                                    <div>
                                        <p class="text-sm text-white font-medium">Background Gambar</p>
                                        <p class="text-xs text-gray-500">Gunakan image hero seperti sebelumnya.</p>
                                    </div>
                                </label>
                                <label class="flex items-center gap-3 rounded-xl border border-gray-800 bg-[#0a0a0a] px-4 py-3 cursor-pointer">
                                    <input type="radio" name="hero_media_source" value="video_url" {{ ($settings['hero_media_source'] ?? 'video_url') === 'video_url' ? 'checked' : '' }}>
                                    <div>
                                        <p class="text-sm text-white font-medium">Link Video</p>
                                        <p class="text-xs text-gray-500">Pakai link YouTube atau URL video langsung.</p>
                                    </div>
                                </label>
                                <label class="flex items-center gap-3 rounded-xl border border-gray-800 bg-[#0a0a0a] px-4 py-3 cursor-pointer">
                                    <input type="radio" name="hero_media_source" value="video_upload" {{ ($settings['hero_media_source'] ?? 'video_url') === 'video_upload' ? 'checked' : '' }}>
                                    <div>
                                        <p class="text-sm text-white font-medium">Upload Video</p>
                                        <p class="text-xs text-gray-500">Upload file `.mp4`, `.webm`, atau `.mov` ke server.</p>
                                    </div>
                                </label>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-2">URL Background Image</label>
                            <input type="text" name="hero_image" value="{{ $settings['hero_image'] ?? '' }}"
                                class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 focus:bg-[#111] transition-colors">
                            <div class="mt-3 aspect-[21/9] rounded-lg overflow-hidden bg-gray-900 border border-gray-800 relative">
                                <img src="{{ $settings['hero_image'] ?? '' }}" class="w-full h-full object-cover opacity-60" @@error="$el.style.display='none'">
                                <div class="absolute inset-0 flex items-center justify-center p-4 text-center pointer-events-none">
                                    <div>
                                        <p class="brand-font text-lg font-bold text-white">{{ $settings['hero_title'] ?? '' }}</p>
                                        <p class="brand-font text-base italic text-amber-500">{{ $settings['hero_title_accent'] ?? '' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-2">URL Hero Video</label>
                            <input type="text" name="hero_video_url" value="{{ $settings['hero_video_url'] ?? '' }}"
                                class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 focus:bg-[#111] transition-colors"
                                placeholder="https://www.youtube.com/watch?v=GQL4Bx6mjhA atau https://domain.com/video.mp4">
                            <p class="text-xs text-gray-500 mt-2">Isi dengan link YouTube atau URL file video langsung. Jika field ini diisi, hero akan memutar video; jika kosong, hero tetap memakai background image.</p>
                            @php
                                $heroPreviewVideo = \App\Models\SiteSetting::heroVideoData($settings['hero_video_url'] ?? null);
                            @endphp
                            @if($heroPreviewVideo)
                                <div class="mt-3 aspect-video rounded-lg overflow-hidden bg-gray-900 border border-gray-800 relative">
                                    @if($heroPreviewVideo['type'] === 'youtube')
                                        <iframe
                                            src="{{ $heroPreviewVideo['url'] }}"
                                            title="Hero Video Preview"
                                            class="w-full h-full"
                                            allow="autoplay; encrypted-media; picture-in-picture"
                                            referrerpolicy="strict-origin-when-cross-origin"></iframe>
                                    @else
                                        <video class="w-full h-full object-cover" controls muted playsinline>
                                            <source src="{{ $heroPreviewVideo['url'] }}">
                                        </video>
                                    @endif
                                </div>
                            @endif
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-2">Upload Hero Video</label>
                            <input type="file" name="hero_video_upload" accept="video/mp4,video/webm,video/quicktime,video/x-m4v"
                                class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm file:mr-4 file:border-0 file:bg-amber-500 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-black hover:file:bg-amber-400">
                            <p class="text-xs text-gray-500 mt-2">Upload file maksimal 50MB. File baru akan menggantikan video upload sebelumnya.</p>
                            @if(!empty($settings['hero_uploaded_video']))
                                <p class="text-xs text-amber-500 mt-2">File aktif saat ini: {{ $settings['hero_uploaded_video'] }}</p>
                                <div class="mt-3 aspect-video rounded-lg overflow-hidden bg-gray-900 border border-gray-800 relative">
                                    <video class="w-full h-full object-cover" controls muted playsinline>
                                        <source src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($settings['hero_uploaded_video']) }}">
                                    </video>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Save Button --}}
            <div class="pt-4 border-t border-gray-800/50">
                <button type="submit"
                    class="w-full md:w-auto md:min-w-[240px] md:float-right bg-amber-500 hover:bg-amber-400 text-black font-semibold py-3.5 px-8 rounded-xl text-sm uppercase tracking-wider transition-all active:scale-[0.98] shadow-lg shadow-amber-500/20">
                    Simpan Perubahan
                </button>
                <div class="clear-both"></div>
            </div>
        </form>
    </div>
@endsection

@section('modals')
    {{-- ══════════════════════════════════════════════════════
         MODAL: CREATE/EDIT INSTAGRAM POST
         ══════════════════════════════════════════════════════ --}}
    <div x-show="openCreateInstagram" x-cloak
        class="fixed inset-0 z-[100] flex items-end md:items-center justify-center modal-backdrop">
        <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" @click="openCreateInstagram = false"></div>
        <div class="relative w-full md:max-w-lg modal-sheet adm-bg-surface adm-border border rounded-t-3xl md:rounded-2xl p-6 md:p-8 max-h-[90vh] overflow-y-auto hide-scroll">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold adm-text-primary" x-text="editingInstagram ? 'Edit Post Instagram' : 'Tambah Post Instagram'"></h3>
                <button @click="openCreateInstagram = false" class="w-8 h-8 rounded-full adm-btn-secondary flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <form :action="editingInstagram ? '/admin/instagram-posts/' + editingInstagram : '/admin/instagram-posts'"
                  method="POST" class="space-y-4" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_method" :value="editingInstagram ? 'PUT' : 'POST'">

                <div>
                    <label class="block text-xs adm-text-secondary uppercase tracking-wider mb-2 font-medium">Judul (opsional)</label>
                    <input type="text" name="title" x-model="instagramForm.title"
                        class="adm-input-bg w-full border rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-amber-500/50 transition-all"
                        placeholder="Contoh: Behind the scenes wedding...">
                </div>

                <div>
                    <label class="block text-xs adm-text-secondary uppercase tracking-wider mb-2 font-medium">Link Instagram <span class="text-red-400">*</span></label>
                    <input type="url" name="instagram_url" x-model="instagramForm.instagram_url" required
                        class="adm-input-bg w-full border rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-amber-500/50 transition-all"
                        placeholder="https://www.instagram.com/p/...">
                    <p class="text-xs adm-text-muted mt-1">Paste link post atau reel Instagram</p>
                </div>

                {{-- Thumbnail: tab toggle URL / Upload --}}
                <div x-data="{ thumbMode: 'url' }">
                    <label class="block text-xs adm-text-secondary uppercase tracking-wider mb-2 font-medium">Thumbnail <span class="text-red-400">*</span></label>

                    {{-- Toggle tabs --}}
                    <div class="flex rounded-xl overflow-hidden border adm-border mb-3">
                        <button type="button" @click="thumbMode = 'url'"
                            class="flex-1 py-2 text-xs font-semibold uppercase tracking-wider transition-colors"
                            :class="thumbMode === 'url' ? 'bg-amber-500 text-black' : 'adm-btn-secondary'">
                            🔗 Dari URL
                        </button>
                        <button type="button" @click="thumbMode = 'file'"
                            class="flex-1 py-2 text-xs font-semibold uppercase tracking-wider transition-colors"
                            :class="thumbMode === 'file' ? 'bg-amber-500 text-black' : 'adm-btn-secondary'">
                            📁 Upload File
                        </button>
                    </div>

                    {{-- URL input --}}
                    <div x-show="thumbMode === 'url'">
                        <input type="url" name="thumbnail_url" x-model="instagramForm.thumbnail_url"
                            :required="thumbMode === 'url'"
                            class="adm-input-bg w-full border rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-amber-500/50 transition-all"
                            placeholder="https://...">
                        <p class="text-xs adm-text-muted mt-1">Paste URL gambar (portrait 9:16 lebih bagus)</p>
                    </div>

                    {{-- File upload --}}
                    <div x-show="thumbMode === 'file'" x-cloak>
                        <label class="flex flex-col items-center justify-center w-full border-2 border-dashed adm-border rounded-xl cursor-pointer hover:border-amber-500/50 transition-colors"
                               style="min-height: 100px;"
                               @dragover.prevent @drop.prevent="
                                   const file = $event.dataTransfer.files[0];
                                   if (file) {
                                       instagramForm.uploadFile = file;
                                       instagramForm.uploadPreview = URL.createObjectURL(file);
                                   }
                               ">
                            <input type="file" name="thumbnail_file" accept="image/*" class="hidden"
                                @change="
                                    const file = $event.target.files[0];
                                    if (file) {
                                        instagramForm.uploadFile = file;
                                        instagramForm.uploadPreview = URL.createObjectURL(file);
                                    }
                                ">
                            <template x-if="!instagramForm.uploadPreview">
                                <div class="flex flex-col items-center py-6 gap-2">
                                    <svg class="w-8 h-8 adm-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <p class="text-sm adm-text-secondary font-medium">Klik atau drag & drop gambar</p>
                                    <p class="text-xs adm-text-muted">JPG, PNG, WEBP — maks 5MB</p>
                                </div>
                            </template>
                            <template x-if="instagramForm.uploadPreview">
                                <div class="relative w-full">
                                    <img :src="instagramForm.uploadPreview" class="w-full rounded-xl object-cover" style="max-height: 200px;">
                                    <div class="absolute inset-0 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity bg-black/40 rounded-xl">
                                        <p class="text-white text-xs font-semibold">Klik untuk ganti</p>
                                    </div>
                                </div>
                            </template>
                        </label>
                        <p class="text-xs adm-text-muted mt-1">Ambil screenshot dari reels/post Instagram lalu upload di sini</p>
                    </div>

                    {{-- Preview (URL mode) --}}
                    <div x-show="thumbMode === 'url' && instagramForm.thumbnail_url" class="mt-3 rounded-xl overflow-hidden border adm-border">
                        <img :src="instagramForm.thumbnail_url" class="w-full object-cover" style="max-height: 180px;"
                             onerror="this.parentElement.style.display='none'" @load="$el.parentElement.style.display=''">
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" x-model="instagramForm.is_active" class="sr-only peer">
                        <div class="w-10 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-amber-500"></div>
                    </label>
                    <span class="text-sm adm-text-secondary">Tampilkan di website</span>
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="w-full bg-amber-500 hover:bg-amber-400 text-black font-semibold py-3.5 rounded-xl text-sm uppercase tracking-wider transition-all active:scale-[0.98]">
                        <span x-text="editingInstagram ? 'Simpan Perubahan' : 'Tambah Post'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    {{-- ══════════════════════════════════════════════════════
         MODAL: CREATE/EDIT ORDER (Centered Dialog on Desktop)
         ══════════════════════════════════════════════════════ --}}
    <div x-show="openCreateOrder" x-transition class="fixed inset-0 z-[100] flex items-end md:items-center justify-center p-0 md:p-6" @keydown.escape.window="openCreateOrder = false">
        <div class="absolute inset-0 bg-black/80 backdrop-blur-sm modal-backdrop" @click="openCreateOrder = false"></div>
        
        <div class="relative w-full md:max-w-xl bg-[#111] border-t md:border border-gray-800 rounded-t-3xl md:rounded-3xl max-h-[90vh] md:max-h-[85vh] overflow-hidden modal-sheet flex flex-col shadow-2xl">
            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-5 border-b border-gray-800/50 bg-[#111] shrink-0 sticky top-0 z-10">
                <h3 class="text-lg font-bold" x-text="editingOrder ? 'Edit Pesanan' : 'Pesanan Baru'"></h3>
                <button @click="openCreateOrder = false" class="w-8 h-8 rounded-full bg-gray-800/80 hover:bg-gray-700 flex items-center justify-center transition-colors">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            {{-- Body --}}
            <div class="px-6 py-6 overflow-y-auto hide-scroll flex-1">
                <form :action="editingOrder ? '{{ url('admin/orders') }}/' + editingOrder : '{{ route('admin.orders.store') }}'"
                      method="POST" class="space-y-5">
                    @csrf
                    <template x-if="editingOrder">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Nama Klien <span class="text-amber-500">*</span></label>
                        <input type="text" name="client_name" x-model="orderForm.client_name" required
                            class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 transition-colors">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Judul Proyek</label>
                        <input type="text" name="project_title" x-model="orderForm.project_title"
                            class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 transition-colors"
                            placeholder="e.g. Cinema Yearbook">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-1.5">Pilih Paket</label>
                            <div class="relative">
                                <select name="package_id" x-model="orderForm.package_id"
                                    class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl pl-4 pr-10 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 transition-colors appearance-none">
                                    <option value="">— Tanpa Paket —</option>
                                    @foreach($packages ?? [] as $pkg)
                                    <option value="{{ $pkg->id }}">{{ $pkg->name }} ({{ $pkg->formattedPrice() }})</option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-gray-500">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-1.5">Status <span class="text-amber-500">*</span></label>
                            <div class="relative">
                                <select name="current_status_id" x-model="orderForm.current_status_id" required
                                    class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl pl-4 pr-10 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 transition-colors appearance-none">
                                    <option value="">— Pilih Status —</option>
                                    @foreach($orderPhases ?? [] as $phase)
                                        <optgroup label="{{ $phase->name }}">
                                            @foreach($phase->statuses as $status)
                                                <option value="{{ $status->id }}">{{ $status->name }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-gray-500">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Estimasi Selesai (Opsional)</label>
                        <input type="date" name="estimated_completion_date" x-model="orderForm.estimated_completion_date"
                            class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 transition-colors">
                    </div>

                    {{-- Pricing Section --}}
                    <div class="pt-4 border-t border-gray-800/50">
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-4">💰 Harga & Pembayaran</p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-400 mb-1.5">Durasi (Hari)</label>
                                <input type="number" name="duration_days" x-model="orderForm.duration_days" min="1"
                                    class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 transition-colors"
                                    placeholder="1">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-400 mb-1.5">Total Harga (Rp)</label>
                                <input type="number" name="total_price" x-model="orderForm.total_price" min="0"
                                    class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 transition-colors"
                                    placeholder="8500000">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-400 mb-1.5">Biaya Akomodasi /hari (Rp)</label>
                                <input type="number" name="accommodation_cost" x-model="orderForm.accommodation_cost" min="0"
                                    class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 transition-colors"
                                    placeholder="750000">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-400 mb-1.5">Hari Akomodasi</label>
                                <input type="number" name="accommodation_days" x-model="orderForm.accommodation_days" min="0"
                                    class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 transition-colors"
                                    placeholder="0">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-400 mb-1.5">DP / Uang Muka (Rp)</label>
                                <input type="number" name="dp_amount" x-model="orderForm.dp_amount" min="0"
                                    class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 transition-colors"
                                    placeholder="0">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-400 mb-1.5">Status Pembayaran</label>
                                <div class="relative">
                                    <select name="payment_status" x-model="orderForm.payment_status"
                                        class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl pl-4 pr-10 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 transition-colors appearance-none">
                                        @foreach(\App\Models\Order::paymentStatuses() as $key => $label)
                                        <option value="{{ $key }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-gray-500">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Catatan</label>
                        <textarea name="notes" x-model="orderForm.notes" rows="3"
                            class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 transition-colors resize-none"></textarea>
                    </div>

                    <div class="flex gap-3 pt-4 border-t border-gray-800/50 mt-6">
                        <button type="button" @click="openCreateOrder = false"
                            class="flex-1 bg-[#0a0a0a] border border-gray-800 hover:bg-gray-800 text-gray-300 py-3.5 rounded-xl text-sm font-medium active:scale-[0.98] transition-all">
                            Batal
                        </button>
                        <button type="submit"
                            class="flex-1 bg-amber-500 hover:bg-amber-400 text-black py-3.5 rounded-xl text-sm font-semibold active:scale-[0.98] transition-all shadow-lg shadow-amber-500/20">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════
         MODAL: CREATE/EDIT PORTFOLIO (Centered Dialog on Desktop)
         ══════════════════════════════════════════════════════ --}}
    <div x-show="openCreatePortfolio" x-transition class="fixed inset-0 z-[100] flex items-end md:items-center justify-center p-0 md:p-6" @keydown.escape.window="openCreatePortfolio = false">
        <div class="absolute inset-0 bg-black/80 backdrop-blur-sm modal-backdrop" @click="openCreatePortfolio = false"></div>

        <div class="relative w-full md:max-w-xl bg-[#111] border-t md:border border-gray-800 rounded-t-3xl md:rounded-3xl max-h-[90vh] md:max-h-[85vh] overflow-hidden modal-sheet flex flex-col shadow-2xl">
            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-5 border-b border-gray-800/50 bg-[#111] shrink-0 sticky top-0 z-10">
                <h3 class="text-lg font-bold" x-text="editingPortfolio ? 'Edit Video' : 'Video Baru'"></h3>
                <button @click="openCreatePortfolio = false" class="w-8 h-8 rounded-full bg-gray-800/80 hover:bg-gray-700 flex items-center justify-center transition-colors">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            {{-- Body --}}
            <div class="px-6 py-6 overflow-y-auto hide-scroll flex-1">
                <form :action="editingPortfolio ? '{{ url('admin/portfolios') }}/' + editingPortfolio : '{{ route('admin.portfolios.store') }}'"
                      method="POST" class="space-y-5">
                    @csrf
                    <template x-if="editingPortfolio">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Judul Video <span class="text-amber-500">*</span></label>
                        <input type="text" name="title" x-model="portfolioForm.title" required
                            class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 transition-colors"
                            placeholder="e.g. Eternity in Bali">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Kategori <span class="text-amber-500">*</span></label>
                        <input type="text" name="category" x-model="portfolioForm.category" required
                            class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 transition-colors"
                            placeholder="e.g. Cinematic Wedding">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">YouTube URL</label>
                        <input type="url" name="youtube_url" x-model="portfolioForm.youtube_url"
                            class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 transition-colors"
                            placeholder="https://youtube.com/watch?v=...">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Thumbnail URL <span class="text-amber-500">*</span></label>
                        <input type="url" name="thumbnail_url" x-model="portfolioForm.thumbnail_url" required
                            class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 transition-colors"
                            placeholder="https://images.unsplash.com/... (Harus diisi HTTP/HTTPS)">
                    </div>

                    {{-- Thumbnail Preview --}}
                    <div x-show="portfolioForm.thumbnail_url" class="rounded-xl overflow-hidden aspect-video bg-[#0a0a0a] border border-gray-800">
                        <img :src="portfolioForm.thumbnail_url" class="w-full h-full object-cover" @@error="$el.style.display='none'">
                    </div>

                    <div class="flex items-center gap-3 pt-1">
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <div class="relative">
                                <input type="checkbox" name="is_featured" value="1" :checked="portfolioForm.is_featured"
                                    class="sr-only peer">
                                <div class="w-10 h-5 bg-gray-800 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-amber-500"></div>
                            </div>
                            <span class="text-sm font-medium text-gray-300 group-hover:text-white transition-colors">Tampilkan di halaman depan</span>
                        </label>
                    </div>

                    <div class="flex gap-3 pt-4 border-t border-gray-800/50 mt-6">
                        <button type="button" @click="openCreatePortfolio = false"
                            class="flex-1 bg-[#0a0a0a] border border-gray-800 hover:bg-gray-800 text-gray-300 py-3.5 rounded-xl text-sm font-medium active:scale-[0.98] transition-all">
                            Batal
                        </button>
                        <button type="submit"
                            class="flex-1 bg-amber-500 hover:bg-amber-400 text-black py-3.5 rounded-xl text-sm font-semibold active:scale-[0.98] transition-all shadow-lg shadow-amber-500/20">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════
         MODAL: CREATE/EDIT PACKAGE (Centered Dialog on Desktop)
         ══════════════════════════════════════════════════════ --}}
    <div x-show="openCreatePackage" x-transition class="fixed inset-0 z-[100] flex items-end md:items-center justify-center p-0 md:p-6" @keydown.escape.window="openCreatePackage = false">
        <div class="absolute inset-0 bg-black/80 backdrop-blur-sm modal-backdrop" @click="openCreatePackage = false"></div>

        <div class="relative w-full md:max-w-xl bg-[#111] border-t md:border border-gray-800 rounded-t-3xl md:rounded-3xl max-h-[90vh] md:max-h-[85vh] overflow-hidden modal-sheet flex flex-col shadow-2xl">
            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-5 border-b border-gray-800/50 bg-[#111] shrink-0 sticky top-0 z-10">
                <h3 class="text-lg font-bold" x-text="editingPackage ? 'Edit Paket' : 'Paket Baru'"></h3>
                <button @click="openCreatePackage = false" class="w-8 h-8 rounded-full bg-gray-800/80 hover:bg-gray-700 flex items-center justify-center transition-colors">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            {{-- Body --}}
            <div class="px-6 py-6 overflow-y-auto hide-scroll flex-1">
                <form :action="editingPackage ? '{{ url('admin/packages') }}/' + editingPackage : '{{ route('admin.packages.store') }}'"
                      method="POST" class="space-y-5">
                    @csrf
                    <template x-if="editingPackage">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Nama Paket <span class="text-amber-500">*</span></label>
                        <input type="text" name="name" x-model="packageForm.name" required
                            class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 transition-colors"
                            placeholder="e.g. Paket Silver">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Deskripsi Singkat</label>
                        <input type="text" name="description" x-model="packageForm.description"
                            class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 transition-colors"
                            placeholder="Cocok untuk dokumentasi sederhana">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Harga (Rp) <span class="text-amber-500">*</span></label>
                        <input type="number" name="price" x-model="packageForm.price" required min="0"
                            class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 transition-colors"
                            placeholder="2500000">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Fitur <span class="text-gray-600">(satu fitur per baris)</span></label>
                        <textarea name="features_text" x-model="packageForm.features_text" rows="5"
                            class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 transition-colors resize-none"
                            placeholder="Durasi 3-5 menit&#10;1 Kameraman&#10;Basic Editing&#10;1x Revisi"></textarea>
                    </div>

                    <div class="flex flex-col gap-4 pt-1">
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <div class="relative">
                                <input type="checkbox" name="is_popular" value="1" :checked="packageForm.is_popular"
                                    class="sr-only peer">
                                <div class="w-10 h-5 bg-gray-800 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-amber-500"></div>
                            </div>
                            <span class="text-sm font-medium text-gray-300 group-hover:text-white transition-colors">Tandai sebagai Populer</span>
                        </label>

                        <label class="flex items-center gap-3 cursor-pointer group">
                            <div class="relative">
                                <input type="checkbox" name="is_active" value="1" :checked="packageForm.is_active"
                                    class="sr-only peer">
                                <div class="w-10 h-5 bg-gray-800 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-emerald-500"></div>
                            </div>
                            <span class="text-sm font-medium text-gray-300 group-hover:text-white transition-colors">Aktif (tampil di website)</span>
                        </label>
                    </div>

                    <div class="flex gap-3 pt-4 border-t border-gray-800/50 mt-6">
                        <button type="button" @click="openCreatePackage = false"
                            class="flex-1 bg-[#0a0a0a] border border-gray-800 hover:bg-gray-800 text-gray-300 py-3.5 rounded-xl text-sm font-medium active:scale-[0.98] transition-all">
                            Batal
                        </button>
                        <button type="submit"
                            class="flex-1 bg-amber-500 hover:bg-amber-400 text-black py-3.5 rounded-xl text-sm font-semibold active:scale-[0.98] transition-all shadow-lg shadow-amber-500/20">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════
         MODAL: CREATE/EDIT PHASE
         ══════════════════════════════════════════════════════ --}}
    <div x-show="openCreatePhase" x-transition class="fixed inset-0 z-[100] flex items-end md:items-center justify-center p-0 md:p-6" @keydown.escape.window="openCreatePhase = false">
        <div class="absolute inset-0 bg-black/80 backdrop-blur-sm modal-backdrop" @click="openCreatePhase = false"></div>

        <div class="relative w-full md:max-w-xl bg-[#111] border-t md:border border-gray-800 rounded-t-3xl md:rounded-3xl max-h-[90vh] md:max-h-[85vh] overflow-hidden modal-sheet flex flex-col shadow-2xl">
            <div class="flex items-center justify-between px-6 py-5 border-b border-gray-800/50 bg-[#111] shrink-0 sticky top-0 z-10">
                <h3 class="text-lg font-bold" x-text="editingPhase ? 'Edit Fase Utama' : 'Fase Utama Baru'"></h3>
                <button @click="openCreatePhase = false" class="w-8 h-8 rounded-full bg-gray-800/80 hover:bg-gray-700 flex items-center justify-center transition-colors">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="px-6 py-6 overflow-y-auto hide-scroll flex-1">
                <form :action="editingPhase ? '{{ url('admin/phases') }}/' + editingPhase : '{{ route('admin.phases.store') }}'" method="POST" class="space-y-5">
                    @csrf
                    <template x-if="editingPhase">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Nama Fase <span class="text-amber-500">*</span></label>
                        <input type="text" name="name" x-model="phaseForm.name" required placeholder="e.g. Pre-Production"
                            class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 transition-colors">
                    </div>
                    
                    <template x-if="editingPhase">
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-1.5">Urutan (Sort Order) <span class="text-amber-500">*</span></label>
                            <input type="number" name="sort_order" x-model="phaseForm.sort_order" required min="1"
                                class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 transition-colors">
                        </div>
                    </template>

                    <div class="flex gap-3 pt-4 border-t border-gray-800/50 mt-6">
                        <button type="button" @click="openCreatePhase = false"
                            class="flex-1 bg-[#0a0a0a] border border-gray-800 hover:bg-gray-800 text-gray-300 py-3.5 rounded-xl text-sm font-medium active:scale-[0.98] transition-all">
                            Batal
                        </button>
                        <button type="submit"
                            class="flex-1 bg-amber-500 hover:bg-amber-400 text-black py-3.5 rounded-xl text-sm font-semibold active:scale-[0.98] transition-all shadow-lg shadow-amber-500/20">
                            Simpan Fase
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════
         MODAL: CREATE/EDIT STATUS
         ══════════════════════════════════════════════════════ --}}
    <div x-show="openCreateStatus" x-transition class="fixed inset-0 z-[100] flex items-end md:items-center justify-center p-0 md:p-6" @keydown.escape.window="openCreateStatus = false">
        <div class="absolute inset-0 bg-black/80 backdrop-blur-sm modal-backdrop" @click="openCreateStatus = false"></div>

        <div class="relative w-full md:max-w-xl bg-[#111] border-t md:border border-gray-800 rounded-t-3xl md:rounded-3xl max-h-[90vh] md:max-h-[85vh] overflow-hidden modal-sheet flex flex-col shadow-2xl">
            <div class="flex items-center justify-between px-6 py-5 border-b border-gray-800/50 bg-[#111] shrink-0 sticky top-0 z-10">
                <h3 class="text-lg font-bold" x-text="editingStatus ? 'Edit Sub-Status' : 'Sub-Status Baru'"></h3>
                <button @click="openCreateStatus = false" class="w-8 h-8 rounded-full bg-gray-800/80 hover:bg-gray-700 flex items-center justify-center transition-colors">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="px-6 py-6 overflow-y-auto hide-scroll flex-1">
                <form :action="editingStatus ? '{{ url('admin/statuses') }}/' + editingStatus : '{{ route('admin.statuses.store') }}'" method="POST" class="space-y-5">
                    @csrf
                    <template x-if="editingStatus">
                        <input type="hidden" name="_method" value="PUT">
                    </template>
                    <input type="hidden" name="phase_id" x-model="statusForm.phase_id">

                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Nama Sub-Status <span class="text-amber-500">*</span></label>
                        <input type="text" name="name" x-model="statusForm.name" required placeholder="e.g. Offline Editing"
                            class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 transition-colors">
                    </div>

                    <template x-if="editingStatus">
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-1.5">Urutan (Sort Order) <span class="text-amber-500">*</span></label>
                            <input type="number" name="sort_order" x-model="statusForm.sort_order" required min="1"
                                class="w-full bg-[#0a0a0a] border border-gray-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500/50 transition-colors">
                        </div>
                    </template>

                    <div class="flex gap-3 pt-4 border-t border-gray-800/50 mt-6">
                        <button type="button" @click="openCreateStatus = false"
                            class="flex-1 bg-[#0a0a0a] border border-gray-800 hover:bg-gray-800 text-gray-300 py-3.5 rounded-xl text-sm font-medium active:scale-[0.98] transition-all">
                            Batal
                        </button>
                        <button type="submit"
                            class="flex-1 bg-amber-500 hover:bg-amber-400 text-black py-3.5 rounded-xl text-sm font-semibold active:scale-[0.98] transition-all shadow-lg shadow-amber-500/20">
                            Simpan Status
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
