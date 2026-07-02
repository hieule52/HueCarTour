<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('name_en')->nullable();
            $table->string('name_ko')->nullable();
            $table->string('name_ja')->nullable();
            $table->string('name_zh_cn')->nullable();
            $table->string('name_zh_tw')->nullable();
            $table->string('slug')->unique();
            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->integer('seat_capacity');
            $table->integer('luggage_capacity')->nullable();
            $table->text('description')->nullable();
            $table->text('description_en')->nullable();
            $table->text('description_ko')->nullable();
            $table->text('description_ja')->nullable();
            $table->text('description_zh_cn')->nullable();
            $table->text('description_zh_tw')->nullable();
            $table->json('features')->nullable(); // JSON array of features
            $table->json('features_en')->nullable();
            $table->string('cover_image')->nullable();
            $table->decimal('price_from', 12, 0)->nullable(); // VND
            $table->decimal('price_to', 12, 0)->nullable();   // VND
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
