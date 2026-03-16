<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Hash;

/**
 * نموذج السائق: تسجيل دخول منفصل عن المستخدمين.
 * كلمة المرور تُخزّن مُهَشّرة.
 */
class Driver extends Model
{
    protected $fillable = [
        'name',
        'username',
        'password',
        'status',
        'is_available',
        'balance',
        'total_deliveries',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'balance' => 'decimal:2',
            'is_available' => 'boolean',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function setPasswordAttribute(string $value): void
    {
        $this->attributes['password'] = Hash::make($value);
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }
}
