<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VehicleCategory extends Model
{
    protected $fillable = [
        'name', 'name_en', 'name_ko', 'name_ja', 'name_zh_cn', 'name_zh_tw',
        'slug', 'icon', 'seat_count', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'seat_count' => 'integer',
        'sort_order' => 'integer',
    ];

    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class);
    }

    public function getTranslatedName(): string
    {
        $locale = app()->getLocale();
        $field = match($locale) {
            'en' => 'name_en',
            'ko' => 'name_ko',
            'ja' => 'name_ja',
            'zh-cn' => 'name_zh_cn',
            'zh-tw' => 'name_zh_tw',
            default => 'name',
        };
        return $this->{$field} ?? $this->name;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
