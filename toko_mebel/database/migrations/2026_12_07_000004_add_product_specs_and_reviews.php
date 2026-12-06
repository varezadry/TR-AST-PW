<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('dimensi')->nullable();
            $table->string('jenis_kayu', 100)->nullable()->index();
            $table->decimal('berat', 8, 2)->nullable();
            $table->json('galeri')->nullable();
        });

        Schema::create('product_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('ulasan');
            $table->timestamps();
            $table->unique(['product_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_reviews');
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['jenis_kayu']);
            $table->dropColumn(['dimensi', 'jenis_kayu', 'berat', 'galeri']);
        });
    }
};
