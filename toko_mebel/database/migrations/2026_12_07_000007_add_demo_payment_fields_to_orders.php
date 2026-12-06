<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_channel')->nullable();
            $table->string('payment_reference')->nullable()->index();
            $table->timestamp('payment_expires_at')->nullable()->index();
            $table->timestamp('cancelled_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['payment_reference']);
            $table->dropIndex(['payment_expires_at']);
            $table->dropColumn(['payment_channel', 'payment_reference', 'payment_expires_at', 'cancelled_at']);
        });
    }
};
