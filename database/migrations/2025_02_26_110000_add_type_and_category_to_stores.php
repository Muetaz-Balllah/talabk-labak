<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * إضافة نوع المتجر والفئة (مرجع zzz) لاستخدامها في العرض والفلترة.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->string('type')->default('store')->after('slug'); // store | restaurant
            $table->string('category')->nullable()->after('type');
        });
    }

    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->dropColumn(['type', 'category']);
        });
    }
};
