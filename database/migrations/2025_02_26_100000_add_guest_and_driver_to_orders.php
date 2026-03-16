<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * دعم طلبات الضيوف (بدون حساب) وتعيين السائق.
 * الأولوية: وضوح الحقول وسهولة الصيانة.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->change();
            $table->string('guest_name')->nullable()->after('user_id');
            $table->string('guest_phone', 20)->nullable()->after('guest_name');
            $table->text('guest_address')->nullable()->after('guest_phone');
            $table->text('guest_notes')->nullable()->after('guest_address');
            $table->string('order_code', 32)->nullable()->unique()->after('id');
            $table->unsignedBigInteger('driver_id')->nullable()->after('delivery_fee');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreign('driver_id')->references('id')->on('drivers')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['driver_id']);
            $table->dropColumn([
                'guest_name', 'guest_phone', 'guest_address', 'guest_notes',
                'order_code', 'driver_id',
            ]);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }
};
