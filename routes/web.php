<?php

use App\Http\Controllers\AdminController;
use App\Models\InstagramPost;
use App\Models\Order;
use App\Models\Package;
use App\Models\Portfolio;
use App\Models\SiteSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $settings = SiteSetting::allAsArray();
    $defaults = SiteSetting::defaults();
    foreach ($defaults as $key => $default) {
        if (!isset($settings[$key])) {
            $settings[$key] = $default;
        }
    }

    $portfolios = Portfolio::featured();
    $packages = Package::active();
    $instagramPosts = InstagramPost::active();

    return view('welcome', compact('settings', 'portfolios', 'packages', 'instagramPosts'));
});

// Track order API (public)
Route::post('/track-order', function (\Illuminate\Http\Request $request) {
    $orderId = $request->input('order_id');
    $order = Order::with('currentStatus.phase')->where('order_id', $orderId)->first();

    if (!$order) {
        return response()->json(['found' => false]);
    }

    $allPhases = \App\Models\OrderPhase::with('statuses')->orderBy('sort_order')->get();

    $mappedPhases = $allPhases->map(function ($phase) {
        return [
            'id' => $phase->id,
            'name' => $phase->name,
            'sort_order' => $phase->sort_order,
            'statuses' => $phase->statuses->map(function ($status) {
                return [
                    'id' => $status->id,
                    'name' => $status->name,
                    'sort_order' => $status->sort_order,
                ];
            }),
        ];
    });

    return response()->json([
        'found' => true,
        'order' => [
            'order_id' => $order->order_id,
            'client_name' => $order->client_name,
            'project_title' => $order->project_title,
            'estimated_completion_date' => $order->estimated_completion_date?->format('d F Y'),
            'progress' => $order->progressPercent(),
            'current_status_id' => $order->current_status_id,
            'current_phase_id' => $order->currentStatus?->phase_id,
            'current_status_name' => $order->currentStatus?->name,
            'current_phase_name' => $order->currentStatus?->phase?->name,
            'current_phase_sort_order' => $order->currentStatus?->phase?->sort_order,
        ],
        'phases' => $mappedPhases,
    ]);
})->name('track.order');

// Download Invoice PDF (public)
Route::get('/order/{order_id}/invoice.pdf', function (string $order_id) {
    $order = Order::with('package')->where('order_id', $order_id)->firstOrFail();
    $brandName = SiteSetting::get('brand_name', 'LUMIÈRE');
    $settings = SiteSetting::allAsArray();

    $pdf = Pdf::loadView('pdf.invoice', compact('order', 'brandName', 'settings'));
    $pdf->setPaper('A4', 'portrait');

    return $pdf->download("Invoice-{$order->order_id}.pdf");
})->name('order.invoice');

// Download Receipt/Kwitansi PDF (public)
Route::get('/order/{order_id}/receipt.pdf', function (string $order_id) {
    $order = Order::with('package')->where('order_id', $order_id)->firstOrFail();
    $brandName = SiteSetting::get('brand_name', 'LUMIÈRE');
    $settings = SiteSetting::allAsArray();

    $pdf = Pdf::loadView('pdf.receipt', compact('order', 'brandName', 'settings'));
    $pdf->setPaper('A4', 'portrait');

    return $pdf->download("Kwitansi-{$order->order_id}.pdf");
})->name('order.receipt');

if (app()->environment('local')) {
    Route::get('/test-invoice/{order_id}', function ($order_id) {
        $order = Order::with('package')->where('order_id', $order_id)->firstOrFail();
        $brandName = SiteSetting::get('brand_name', 'LUMIÈRE');
        $settings = SiteSetting::allAsArray();

        return view('pdf.invoice', compact('order', 'brandName', 'settings'));
    });
}

// Admin auth routes
Route::get('/admin/login', [AdminController::class, 'loginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login']);
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// Admin protected routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // Orders
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::post('/orders', [AdminController::class, 'storeOrder'])->name('orders.store');
    Route::put('/orders/{order}', [AdminController::class, 'updateOrder'])->name('orders.update');
    Route::delete('/orders/{order}', [AdminController::class, 'deleteOrder'])->name('orders.delete');

    // Portfolios
    Route::get('/portfolios', [AdminController::class, 'portfolios'])->name('portfolios');
    Route::post('/portfolios', [AdminController::class, 'storePortfolio'])->name('portfolios.store');
    Route::put('/portfolios/{portfolio}', [AdminController::class, 'updatePortfolio'])->name('portfolios.update');
    Route::delete('/portfolios/{portfolio}', [AdminController::class, 'deletePortfolio'])->name('portfolios.delete');

    // Settings
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::put('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');

    // Packages
    Route::get('/packages', [AdminController::class, 'packages'])->name('packages');
    Route::post('/packages', [AdminController::class, 'storePackage'])->name('packages.store');
    Route::put('/packages/{package}', [AdminController::class, 'updatePackage'])->name('packages.update');
    Route::delete('/packages/{package}', [AdminController::class, 'deletePackage'])->name('packages.delete');

    // Phases
    Route::post('/phases', [AdminController::class, 'storePhase'])->name('phases.store');
    Route::put('/phases/{phase}', [AdminController::class, 'updatePhase'])->name('phases.update');
    Route::delete('/phases/{phase}', [AdminController::class, 'deletePhase'])->name('phases.delete');

    // Statuses
    Route::post('/statuses', [AdminController::class, 'storeStatus'])->name('statuses.store');
    Route::put('/statuses/{status}', [AdminController::class, 'updateStatus'])->name('statuses.update');
    Route::delete('/statuses/{status}', [AdminController::class, 'deleteStatus'])->name('statuses.delete');

    // Instagram Posts
    Route::post('/instagram-posts', [AdminController::class, 'storeInstagramPost'])->name('instagram.store');
    Route::put('/instagram-posts/{instagramPost}', [AdminController::class, 'updateInstagramPost'])->name('instagram.update');
    Route::delete('/instagram-posts/{instagramPost}', [AdminController::class, 'deleteInstagramPost'])->name('instagram.delete');
});
