<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tours', function (Blueprint $table) {
            $table->decimal('price_4_seats', 12, 0)->nullable()->after('price_from');
            $table->decimal('price_7_seats', 12, 0)->nullable()->after('price_4_seats');
            $table->decimal('price_16_seats', 12, 0)->nullable()->after('price_7_seats');
        });
    }

    public function down(): void
    {
        Schema::table('tours', function (Blueprint $table) {
            $table->dropColumn(['price_4_seats', 'price_7_seats', 'price_16_seats']);
        });
    }
};
