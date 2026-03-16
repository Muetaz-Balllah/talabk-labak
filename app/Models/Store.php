<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Store extends Model
{
    protected $fillable = ['name', 'slug', 'type', 'category', 'description', 'logo', 'status'];

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'store_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'store_id');
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRestaurant(): bool
    {
        return $this->type === 'restaurant';
    }

    public function isCafe(): bool
    {
        return $this->type === 'cafe';
    }

    /** مطعم أو كافيه — الطلب بكمية مفتوحة (لا حد مخزون) */
    public function isFoodService(): bool
    {
        return in_array($this->type, ['restaurant', 'cafe'], true);
    }
}
