<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->string('question_en')->nullable();
            $table->string('question_ko')->nullable();
            $table->string('question_ja')->nullable();
            $table->string('question_zh_cn')->nullable();
            $table->string('question_zh_tw')->nullable();
            $table->text('answer');
            $table->text('answer_en')->nullable();
            $table->text('answer_ko')->nullable();
            $table->text('answer_ja')->nullable();
            $table->text('answer_zh_cn')->nullable();
            $table->text('answer_zh_tw')->nullable();
            $table->string('category')->default('general');
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faqs');
    }
};
