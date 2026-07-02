<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seo_metas', function (Blueprint $table) {
            $table->id();
            $table->string('page_key')->index(); // home, vehicles, tours, contact, etc.
            $table->string('locale', 10)->default('vi');
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->string('og_title')->nullable();
            $table->text('og_description')->nullable();
            $table->string('og_image')->nullable();
            $table->text('schema_json')->nullable();
            $table->string('canonical_url')->nullable();
            $table->timestamps();

            $table->unique(['page_key', 'locale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_metas');
    }
};
