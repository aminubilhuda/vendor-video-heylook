<?php

namespace App\Http\Controllers;

use App\Models\InstagramPost;
use App\Models\Order;
use App\Models\OrderPhase;
use App\Models\OrderStatus;
use App\Models\Package;
use App\Models\Portfolio;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // ─── Auth ────────────────────────────────────────────

    public function loginForm()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            if (! $request->user()?->isAdmin()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Akun ini tidak memiliki akses admin.',
                ])->onlyInput('email');
            }

            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    // ─── Dashboard ───────────────────────────────────────

    public function dashboard()
    {
        $totalOrders = Order::count();
        $deliveredOrders = Order::whereHas('currentStatus.phase', function($q) {
            $q->where('name', 'Final Delivery');
        })->count();
        $activeOrders = $totalOrders - $deliveredOrders;
        $totalPortfolios = Portfolio::count();
        $recentOrders = Order::with(['currentStatus.phase'])->latest()->take(5)->get();

        // All data for SPA tabs
        $orders = Order::with(['currentStatus.phase'])->latest()->get();
        $portfolios = Portfolio::orderBy('sort_order')->get();
        $packages = Package::orderBy('sort_order')->get();
        $orderPhases = OrderPhase::with('statuses')->orderBy('sort_order')->get();
        $instagramPosts = InstagramPost::orderBy('sort_order')->get();
        $settings = SiteSetting::allAsArray();
        $defaults = SiteSetting::defaults();
        foreach ($defaults as $key => $default) {
            if (!isset($settings[$key])) {
                $settings[$key] = $default;
            }
        }

        return view('admin.dashboard', compact(
            'totalOrders',
            'activeOrders',
            'totalPortfolios',
            'deliveredOrders',
            'recentOrders',
            'orders',
            'portfolios',
            'packages',
            'orderPhases',
            'instagramPosts',
            'settings'
        ));
    }

    // ─── Orders ──────────────────────────────────────────

    public function orders()
    {
        return redirect()->route('admin.dashboard');
    }

    public function storeOrder(Request $request)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'project_title' => 'nullable|string|max:255',
            'package_id' => 'nullable|exists:packages,id',
            'current_status_id' => 'nullable|exists:order_statuses,id',
            'duration_days' => 'nullable|integer|min:1',
            'accommodation_cost' => 'nullable|integer|min:0',
            'accommodation_days' => 'nullable|integer|min:0',
            'total_price' => 'nullable|integer|min:0',
            'dp_amount' => 'nullable|integer|min:0',
            'payment_status' => 'nullable|in:unpaid,dp_paid,paid',
            'estimated_completion_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $validated['order_id'] = Order::generateOrderId();
        $validated['duration_days'] = $validated['duration_days'] ?? 1;
        $validated['accommodation_cost'] = $validated['accommodation_cost'] ?? 0;
        $validated['accommodation_days'] = $validated['accommodation_days'] ?? 0;
        $validated['total_price'] = $validated['total_price'] ?? 0;
        $validated['dp_amount'] = $validated['dp_amount'] ?? 0;
        $validated['payment_status'] = $validated['payment_status'] ?? 'unpaid';

        Order::create($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Pesanan berhasil ditambahkan!');
    }

    public function updateOrder(Request $request, Order $order)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'project_title' => 'nullable|string|max:255',
            'package_id' => 'nullable|exists:packages,id',
            'current_status_id' => 'nullable|exists:order_statuses,id',
            'duration_days' => 'nullable|integer|min:1',
            'accommodation_cost' => 'nullable|integer|min:0',
            'accommodation_days' => 'nullable|integer|min:0',
            'total_price' => 'nullable|integer|min:0',
            'dp_amount' => 'nullable|integer|min:0',
            'payment_status' => 'nullable|in:unpaid,dp_paid,paid',
            'estimated_completion_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $order->update($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Pesanan berhasil diperbarui!');
    }

    public function deleteOrder(Order $order)
    {
        $order->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Pesanan berhasil dihapus!');
    }

    // ─── Phases ──────────────────────────────────────────

    public function storePhase(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $validated['sort_order'] = OrderPhase::max('sort_order') + 1;
        OrderPhase::create($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Fase order berhasil ditambahkan!');
    }

    public function updatePhase(Request $request, OrderPhase $phase)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sort_order' => 'required|integer',
        ]);

        $phase->update($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Fase order berhasil diperbarui!');
    }

    public function deletePhase(OrderPhase $phase)
    {
        $phase->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Fase order berhasil dihapus!');
    }

    // ─── Statuses ────────────────────────────────────────

    public function storeStatus(Request $request)
    {
        $validated = $request->validate([
            'phase_id' => 'required|exists:order_phases,id',
            'name' => 'required|string|max:255',
        ]);

        $validated['sort_order'] = OrderStatus::where('phase_id', $validated['phase_id'])->max('sort_order') + 1;
        OrderStatus::create($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Status berhasil ditambahkan!');
    }

    public function updateStatus(Request $request, OrderStatus $status)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sort_order' => 'required|integer',
        ]);

        $status->update($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Status berhasil diperbarui!');
    }

    public function deleteStatus(OrderStatus $status)
    {
        $status->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Status berhasil dihapus!');
    }

    // ─── Portfolios ──────────────────────────────────────

    public function portfolios()
    {
        return redirect()->route('admin.dashboard');
    }

    public function storePortfolio(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'youtube_url' => 'nullable|url|max:500',
            'thumbnail_url' => 'required|url|max:500',
            'is_featured' => 'boolean',
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['sort_order'] = Portfolio::max('sort_order') + 1;

        Portfolio::create($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Portfolio berhasil ditambahkan!');
    }

    public function updatePortfolio(Request $request, Portfolio $portfolio)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'youtube_url' => 'nullable|url|max:500',
            'thumbnail_url' => 'required|url|max:500',
            'is_featured' => 'boolean',
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');

        $portfolio->update($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Portfolio berhasil diperbarui!');
    }

    public function deletePortfolio(Portfolio $portfolio)
    {
        $portfolio->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Portfolio berhasil dihapus!');
    }

    // ─── Settings ────────────────────────────────────────

    public function settings()
    {
        return redirect()->route('admin.dashboard');
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'brand_logo_upload' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:5120',
            'hero_media_source' => 'nullable|in:image,video_url,video_upload',
            'hero_video_url' => 'nullable|string|max:1000',
            'hero_video_upload' => 'nullable|file|mimetypes:video/mp4,video/webm,video/quicktime,video/x-m4v|max:51200',
        ]);

        if ($request->hasFile('brand_logo_upload')) {
            $existingLogoPath = SiteSetting::get('brand_logo', '');

            if ($existingLogoPath !== '' && Storage::disk('public')->exists($existingLogoPath)) {
                Storage::disk('public')->delete($existingLogoPath);
            }

            $storedLogoPath = $request->file('brand_logo_upload')->store('brand-assets', 'public');
            SiteSetting::set('brand_logo', $storedLogoPath);
        }

        if ($request->hasFile('hero_video_upload')) {
            $existingPath = SiteSetting::get('hero_uploaded_video', '');

            if ($existingPath !== '' && Storage::disk('public')->exists($existingPath)) {
                Storage::disk('public')->delete($existingPath);
            }

            $storedPath = $request->file('hero_video_upload')->store('hero-videos', 'public');
            SiteSetting::set('hero_uploaded_video', $storedPath);
        }

        $keys = array_keys(SiteSetting::defaults());

        foreach ($keys as $key) {
            if (in_array($key, ['brand_logo', 'hero_uploaded_video'], true)) {
                continue;
            }

            if ($request->hasFile($key)) {
                continue;
            }

            if ($request->has($key)) {
                SiteSetting::set($key, $request->input($key));
            }
        }

        return redirect()->route('admin.dashboard')->with('success', 'Pengaturan berhasil disimpan!');
    }

    // ─── Packages ────────────────────────────────────────

    public function packages()
    {
        return redirect()->route('admin.dashboard');
    }

    public function storePackage(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|integer|min:0',
            'features_text' => 'nullable|string',
            'is_popular' => 'boolean',
            'is_active' => 'boolean',
        ]);

        // Parse features from newline-separated text
        $features = array_values(array_filter(
            array_map('trim', explode("\n", $request->input('features_text', ''))),
            fn($f) => $f !== ''
        ));

        $validated['features'] = $features;
        $validated['is_popular'] = $request->boolean('is_popular');
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['sort_order'] = Package::max('sort_order') + 1;
        unset($validated['features_text']);

        Package::create($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Paket berhasil ditambahkan!');
    }

    public function updatePackage(Request $request, Package $package)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|integer|min:0',
            'features_text' => 'nullable|string',
            'is_popular' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $features = array_values(array_filter(
            array_map('trim', explode("\n", $request->input('features_text', ''))),
            fn($f) => $f !== ''
        ));

        $validated['features'] = $features;
        $validated['is_popular'] = $request->boolean('is_popular');
        $validated['is_active'] = $request->boolean('is_active', true);
        unset($validated['features_text']);

        $package->update($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Paket berhasil diperbarui!');
    }

    public function deletePackage(Package $package)
    {
        $package->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Paket berhasil dihapus!');
    }

    // ─── Instagram Posts ─────────────────────────────────

    public function storeInstagramPost(Request $request)
    {
        $request->validate([
            'title'          => 'nullable|string|max:255',
            'instagram_url'  => 'required|url|max:500',
            'thumbnail_url'  => 'nullable|url|max:500',
            'thumbnail_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'is_active'      => 'boolean',
        ]);

        $thumbnailUrl = $this->resolveInstagramThumbnail($request);

        InstagramPost::create([
            'title'         => $request->input('title'),
            'instagram_url' => $request->input('instagram_url'),
            'thumbnail_url' => $thumbnailUrl,
            'is_active'     => $request->boolean('is_active', true),
            'sort_order'    => InstagramPost::max('sort_order') + 1,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Post Instagram berhasil ditambahkan!');
    }

    public function updateInstagramPost(Request $request, InstagramPost $instagramPost)
    {
        $request->validate([
            'title'          => 'nullable|string|max:255',
            'instagram_url'  => 'required|url|max:500',
            'thumbnail_url'  => 'nullable|url|max:500',
            'thumbnail_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'is_active'      => 'boolean',
        ]);

        $thumbnailUrl = $this->resolveInstagramThumbnail($request, $instagramPost->thumbnail_url);

        $instagramPost->update([
            'title'         => $request->input('title'),
            'instagram_url' => $request->input('instagram_url'),
            'thumbnail_url' => $thumbnailUrl,
            'is_active'     => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Post Instagram berhasil diperbarui!');
    }

    public function deleteInstagramPost(InstagramPost $instagramPost)
    {
        // Delete uploaded file if stored locally
        if ($instagramPost->thumbnail_url && str_starts_with($instagramPost->thumbnail_url, '/storage/')) {
            $path = str_replace('/storage/', '', $instagramPost->thumbnail_url);
            Storage::disk('public')->delete($path);
        }

        $instagramPost->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Post Instagram berhasil dihapus!');
    }

    private function resolveInstagramThumbnail(Request $request, string $existing = ''): string
    {
        // File upload takes priority
        if ($request->hasFile('thumbnail_file')) {
            // Delete old file if it was uploaded
            if ($existing && str_starts_with($existing, '/storage/')) {
                $oldPath = str_replace('/storage/', '', $existing);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('thumbnail_file')->store('instagram-thumbnails', 'public');
            return Storage::url($path);
        }

        // URL input
        if ($request->filled('thumbnail_url')) {
            return $request->input('thumbnail_url');
        }

        // Keep existing
        return $existing;
    }
}
