<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'default_address',
        'role',
        'store_id',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function store(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function cartItems(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function orders(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    /** مسؤول موظف — صلاحيات محدودة (موافقات، أسْناد سائقين، عرض متاجر وطلبات) */
    public function isStaffAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** مسؤول كامل أو موظف — له وصول لوحة الإدارة */
    public function isAdminOrSuper(): bool
    {
        return in_array($this->role, ['super_admin', 'admin'], true);
    }

    public function isStoreOwner(): bool
    {
        return $this->role === 'store_owner';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }
}
