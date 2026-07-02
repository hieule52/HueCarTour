<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('popular_routes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('name_en')->nullable();
            $table->string('name_ko')->nullable();
            $table->string('name_ja')->nullable();
            $table->string('name_zh_cn')->nullable();
            $table->string('name_zh_tw')->nullable();
            $table->string('slug')->unique();
            $table->string('from_location');
            $table->string('to_location');
            $table->string('distance_km')->nullable();
            $table->string('duration_hours')->nullable();
            $table->text('description')->nullable();
            $table->text('description_en')->nullable();
            $table->text('description_ko')->nullable();
            $table->text('description_ja')->nullable();
            $table->text('description_zh_cn')->nullable();
            $table->text('description_zh_tw')->nullable();
            $table->string('hero_image')->nullable();
            $table->json('vehicle_prices')->nullable(); // JSON: {"4-seat": 600000, "7-seat": 800000}
            $table->json('faqs')->nullable();
            $table->text('map_embed_url')->nullable();
            $table->json('schema_data')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('popular_routes');
    }
};
