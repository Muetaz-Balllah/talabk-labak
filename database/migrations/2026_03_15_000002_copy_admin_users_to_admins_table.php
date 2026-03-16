<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * نسخ مسؤولي النظام الحاليين من users إلى admins حتى يستمر تسجيل الدخول من /admin/login.
 * يُنفّذ مرة واحدة بعد create_admins_table.
 */
return new class extends Migration
{
    public function up(): void
    {
        $admins = DB::table('users')
            ->whereIn('role', ['super_admin', 'admin'])
            ->get();

        foreach ($admins as $u) {
            $exists = DB::table('admins')->where('email', $u->email)->exists();
            if (! $exists) {
                DB::table('admins')->insert([
                    'name' => $u->name,
                    'email' => $u->email,
                    'password' => $u->password,
                    'role' => $u->role,
                    'is_active' => true,
                    'created_at' => $u->created_at,
                    'updated_at' => $u->updated_at,
                ]);
            }
        }
    }

    public function down(): void
    {
        // لا نمسح admins عند الـ rollback لتفادي فقدان بيانات
    }
};
