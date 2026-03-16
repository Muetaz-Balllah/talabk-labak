<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Advertisement extends Model
{
    protected $fillable = ['title', 'image', 'description', 'store_name', 'link', 'order'];

    protected $casts = [
        'order' => 'integer',
    ];

    /**
     * عنوان الصورة كـ URL للعرض في الصفحة الرئيسية.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }
        return asset('storage/' . $this->image);
    }

    /**
     * للتوافق مع القالب الحالي (advertiser_name).
     */
    public function getAdvertiserNameAttribute(): ?string
    {
        return $this->store_name;
    }
}
