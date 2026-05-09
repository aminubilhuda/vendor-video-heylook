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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->unique(); // e.g. ORD-2026-0420
            $table->string('client_name');
            $table->string('project_title')->nullable();
            $table->enum('status', [
                'footage_received',
                'rough_cut',
                'color_grading',
                'client_review',
                'final_render',
                'delivered'
            ])->default('footage_received');
            $table->date('footage_received_date')->nullable();
            $table->date('rough_cut_date')->nullable();
            $table->date('color_grading_date')->nullable();
            $table->date('client_review_date')->nullable();
            $table->date('final_render_date')->nullable();
            $table->date('delivered_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
