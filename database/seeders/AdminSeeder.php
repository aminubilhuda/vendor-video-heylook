<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\Package;
use App\Models\Portfolio;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (SiteSetting::defaults() as $key => $value) {
            SiteSetting::set($key, $value);
        }

        User::updateOrCreate(
            ['email' => 'admin@lumiere.com'],
            [
                'name' => 'Admin Lumière',
                'password' => Hash::make('admin123'),
            ]
        );

        $packages = [
            [
                'name' => 'Cinematic Wedding',
                'description' => 'Dokumentasi sinematik untuk momen pernikahan.',
                'price' => 8500000,
                'features' => ['2 videografer', 'Highlight film', 'Full event documentation'],
                'is_popular' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Commercial Shoot',
                'description' => 'Produksi video promosi untuk brand dan bisnis.',
                'price' => 12500000,
                'features' => ['Creative direction', '1 hari produksi', 'Color grading'],
                'is_popular' => false,
                'is_active' => true,
                'sort_order' => 2,
            ],
        ];

        foreach ($packages as $package) {
            Package::updateOrCreate(
                ['name' => $package['name']],
                $package
            );
        }

        $statusMap = OrderStatus::pluck('id', 'name');
        $packageMap = Package::pluck('id', 'name');

        $orders = [
            [
                'order_id' => 'ORD-20260420-001',
                'client_name' => 'PT. Shankara Nusantara',
                'project_title' => 'Company Profile Video',
                'package_id' => $packageMap['Commercial Shoot'] ?? null,
                'current_status_id' => $statusMap['Color Grading'] ?? null,
                'duration_days' => 2,
                'total_price' => 14000000,
                'dp_amount' => 7000000,
                'payment_status' => 'dp_paid',
                'estimated_completion_date' => '2026-04-25',
                'notes' => 'Menunggu final grading sebelum review klien.',
            ],
            [
                'order_id' => 'ORD-20260415-001',
                'client_name' => 'Sarah & David',
                'project_title' => 'Wedding Cinematic',
                'package_id' => $packageMap['Cinematic Wedding'] ?? null,
                'current_status_id' => $statusMap['Final Rendering'] ?? null,
                'duration_days' => 1,
                'total_price' => 8500000,
                'dp_amount' => 8500000,
                'payment_status' => 'paid',
                'estimated_completion_date' => '2026-04-23',
                'notes' => 'Final export 4K sedang dirender.',
            ],
            [
                'order_id' => 'ORD-20260410-001',
                'client_name' => 'Kopi Kenangan',
                'project_title' => 'Product Commercial',
                'package_id' => $packageMap['Commercial Shoot'] ?? null,
                'current_status_id' => $statusMap['Delivered'] ?? null,
                'duration_days' => 1,
                'total_price' => 12500000,
                'dp_amount' => 12500000,
                'payment_status' => 'paid',
                'estimated_completion_date' => '2026-04-15',
                'notes' => 'Project selesai dan file final sudah diserahkan.',
            ],
        ];

        foreach ($orders as $order) {
            Order::updateOrCreate(
                ['order_id' => $order['order_id']],
                $order
            );
        }

        $portfolios = [
            [
                'title' => 'Eternity in Bali',
                'category' => 'Cinematic Wedding',
                'youtube_url' => 'https://www.youtube.com/watch?v=YOUR_VIDEO_ID',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=2070&auto=format&fit=crop',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Urban Motion',
                'category' => 'Commercial',
                'youtube_url' => 'https://www.youtube.com/watch?v=YOUR_VIDEO_ID',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?q=80&w=2034&auto=format&fit=crop',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Neon Lights',
                'category' => 'Music Video',
                'youtube_url' => 'https://www.youtube.com/watch?v=GQL4Bx6mjhA',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?q=80&w=2070&auto=format&fit=crop',
                'is_featured' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($portfolios as $portfolio) {
            Portfolio::updateOrCreate(
                ['title' => $portfolio['title']],
                $portfolio
            );
        }
    }
}
