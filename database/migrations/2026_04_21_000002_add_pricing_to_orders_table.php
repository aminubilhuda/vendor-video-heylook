<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('package_id')->nullable()->constrained('packages')->nullOnDelete()->after('order_id');
            $table->unsignedInteger('duration_days')->default(1)->after('status');
            $table->unsignedInteger('accommodation_cost')->default(0)->after('duration_days');
            $table->unsignedInteger('accommodation_days')->default(0)->after('accommodation_cost');
            $table->unsignedBigInteger('total_price')->default(0)->after('accommodation_days');
            $table->unsignedBigInteger('dp_amount')->default(0)->after('total_price');
            $table->enum('payment_status', ['unpaid', 'dp_paid', 'paid'])->default('unpaid')->after('dp_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['package_id']);
            $table->dropColumn([
                'package_id',
                'duration_days',
                'accommodation_cost',
                'accommodation_days',
                'total_price',
                'dp_amount',
                'payment_status',
            ]);
        });
    }
};
