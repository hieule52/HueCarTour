<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');
            $table->string('customer_avatar')->nullable();
            $table->string('customer_location')->nullable();
            $table->string('customer_nationality')->nullable(); // VN, EN, KR, JP, CN
            $table->text('content');
            $table->text('content_en')->nullable();
            $table->unsignedTinyInteger('rating')->default(5);
            $table->string('service_type')->nullable(); // vehicle, tour, spa
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
