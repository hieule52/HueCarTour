<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spa_services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('name_en')->nullable();
            $table->string('name_ko')->nullable();
            $table->string('name_ja')->nullable();
            $table->string('name_zh_cn')->nullable();
            $table->string('name_zh_tw')->nullable();
            $table->string('slug')->unique();
            $table->string('category')->default('exterior'); // exterior, interior, detail, ceramic
            $table->text('description')->nullable();
            $table->text('description_en')->nullable();
            $table->string('icon')->nullable();
            $table->string('cover_image')->nullable();
            $table->json('gallery')->nullable();
            $table->json('before_after')->nullable(); // [{"before": "img.jpg", "after": "img.jpg"}]
            $table->decimal('price_from', 12, 0)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spa_services');
    }
};
