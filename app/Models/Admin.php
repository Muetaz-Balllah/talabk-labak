<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * مسؤول النظام — لتسجيل الدخول إلى لوحة الإدارة فقط.
 * مفصول عن جدول users (زبائن، سائقين، متاجر).
 */
class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    /** مسؤول موظف — صلاحيات محدودة */
    public function isStaffAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isAdminOrSuper(): bool
    {
        return in_array($this->role, ['super_admin', 'admin'], true);
    }
}
