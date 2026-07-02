<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('name_en')->nullable();
            $table->string('name_ko')->nullable();
            $table->string('name_ja')->nullable();
            $table->string('name_zh_cn')->nullable();
            $table->string('name_zh_tw')->nullable();
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('description_en')->nullable();
            $table->text('description_ko')->nullable();
            $table->text('description_ja')->nullable();
            $table->text('description_zh_cn')->nullable();
            $table->text('description_zh_tw')->nullable();
            $table->string('duration')->nullable(); // e.g. "1 ngày", "Full day"
            $table->string('cover_image')->nullable();
            $table->json('gallery')->nullable();
            $table->json('highlights')->nullable();
            $table->json('includes')->nullable();
            $table->decimal('price_from', 12, 0)->nullable();
            $table->string('departure_point')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tours');
    }
};
