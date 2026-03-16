<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * توحيد قسم الفئات: مطاعم وكافيهات يصبحان قسم واحد (food).
     */
    public function up(): void
    {
        DB::table('categories')
            ->whereIn('section', ['restaurant', 'cafe'])
            ->update(['section' => 'food']);
    }

    public function down(): void
    {
        // لا نرجع القيم القديمة لأننا لا نعرف أي سجل كان restaurant وأيها cafe
    }
};
