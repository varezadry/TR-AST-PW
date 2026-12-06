<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('ongkir', 12, 2)->default(0);
            $table->string('payment_status')->default('unpaid')->index();
            $table->string('midtrans_order_id')->nullable()->unique();
            $table->string('snap_token')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['midtrans_order_id']);
            $table->dropIndex(['payment_status']);
            $table->dropColumn(['ongkir', 'payment_status', 'midtrans_order_id', 'snap_token']);
        });
    }
};
