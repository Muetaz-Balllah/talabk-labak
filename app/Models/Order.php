<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'guest_name',
        'guest_phone',
        'guest_address',
        'guest_notes',
        'order_code',
        'status',
        'delivery_address',
        'delivery_phone',
        'delivery_city',
        'location_map_url',
        'delivery_fee',
        'driver_id',
        'total',
    ];

    protected $casts = [
        'delivery_fee' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (empty($order->order_code)) {
                $order->order_code = strtoupper(Str::random(8));
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /** هل الطلب من ضيف (بدون حساب) */
    public function isGuest(): bool
    {
        return $this->user_id === null;
    }

    /** اسم العميل للعرض (ضيف أو مستخدم) */
    public function customerName(): string
    {
        if ($this->isGuest()) {
            return $this->guest_name ?? '—';
        }
        return $this->user?->name ?? '—';
    }

    /** هاتف المستلم للعرض */
    public function deliveryPhone(): string
    {
        return $this->delivery_phone ?? $this->guest_phone ?? '—';
    }

    /** عنوان التوصيل للعرض */
    public function deliveryAddress(): string
    {
        return $this->delivery_address ?? $this->guest_address ?? '—';
    }
}
