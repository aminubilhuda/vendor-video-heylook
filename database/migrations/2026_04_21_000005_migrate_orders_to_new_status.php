<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add new columns
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('current_status_id')->nullable()->after('status')->constrained('order_statuses')->nullOnDelete();
            $table->date('estimated_completion_date')->nullable()->after('payment_status');
        });

        // 2. Migrate existing order statuses to new system
        // First, seed the default phases & statuses so we can map old → new
        $this->seedDefaults();
        $this->migrateExistingOrders();

        // 3. Drop old columns
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'status',
                'footage_received_date',
                'rough_cut_date',
                'color_grading_date',
                'client_review_date',
                'final_render_date',
                'delivered_date',
            ]);
        });
    }

    private function seedDefaults(): void
    {
        $phases = [
            [
                'name' => 'Pre-Production',
                'sort_order' => 1,
                'statuses' => [
                    ['name' => 'Briefing & Concept', 'sort_order' => 1],
                    ['name' => 'Scripting & Storyboarding', 'sort_order' => 2],
                    ['name' => 'Pre-Production Ready', 'sort_order' => 3],
                ],
            ],
            [
                'name' => 'Production',
                'sort_order' => 2,
                'statuses' => [
                    ['name' => 'On Location / Filming', 'sort_order' => 1],
                    ['name' => 'Footage Secured', 'sort_order' => 2],
                ],
            ],
            [
                'name' => 'Post-Production',
                'sort_order' => 3,
                'statuses' => [
                    ['name' => 'Offline Editing (Cut-to-Cut)', 'sort_order' => 1],
                    ['name' => 'Color Grading', 'sort_order' => 2],
                ],
            ],
            [
                'name' => 'Quality Control & Revision',
                'sort_order' => 4,
                'statuses' => [
                    ['name' => 'Client Review / Revision', 'sort_order' => 1],
                    ['name' => 'Final Rendering', 'sort_order' => 2],
                ],
            ],
            [
                'name' => 'Final Delivery',
                'sort_order' => 5,
                'statuses' => [
                    ['name' => 'Delivered', 'sort_order' => 1],
                ],
            ],
        ];

        foreach ($phases as $phaseData) {
            $statuses = $phaseData['statuses'];
            unset($phaseData['statuses']);

            $phaseData['created_at'] = now();
            $phaseData['updated_at'] = now();
            $phaseId = DB::table('order_phases')->insertGetId($phaseData);

            foreach ($statuses as $status) {
                $status['phase_id'] = $phaseId;
                $status['created_at'] = now();
                $status['updated_at'] = now();
                DB::table('order_statuses')->insert($status);
            }
        }
    }

    private function migrateExistingOrders(): void
    {
        // Map old status keys to new status names
        $mapping = [
            'footage_received' => 'Footage Secured',
            'rough_cut' => 'Offline Editing (Cut-to-Cut)',
            'color_grading' => 'Color Grading',
            'client_review' => 'Client Review / Revision',
            'final_render' => 'Final Rendering',
            'delivered' => 'Delivered',
        ];

        $orders = DB::table('orders')->whereNotNull('status')->get();

        foreach ($orders as $order) {
            $newStatusName = $mapping[$order->status] ?? 'Briefing & Concept';
            $newStatus = DB::table('order_statuses')->where('name', $newStatusName)->first();

            if ($newStatus) {
                DB::table('orders')
                    ->where('id', $order->id)
                    ->update(['current_status_id' => $newStatus->id]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->enum('status', [
                'footage_received', 'rough_cut', 'color_grading',
                'client_review', 'final_render', 'delivered'
            ])->default('footage_received')->after('project_title');
            $table->date('footage_received_date')->nullable();
            $table->date('rough_cut_date')->nullable();
            $table->date('color_grading_date')->nullable();
            $table->date('client_review_date')->nullable();
            $table->date('final_render_date')->nullable();
            $table->date('delivered_date')->nullable();

            $table->dropForeign(['current_status_id']);
            $table->dropColumn(['current_status_id', 'estimated_completion_date']);
        });

        Schema::dropIfExists('order_statuses');
        Schema::dropIfExists('order_phases');
    }
};
