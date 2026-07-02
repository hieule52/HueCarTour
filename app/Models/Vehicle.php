<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    protected $fillable = [
        'vehicle_category_id', 'name', 'name_en', 'name_ko', 'name_ja', 'name_zh_cn', 'name_zh_tw',
        'slug', 'brand', 'model', 'seat_capacity', 'luggage_capacity',
        'description', 'description_en', 'description_ko', 'description_ja', 'description_zh_cn', 'description_zh_tw',
        'features', 'features_en', 'cover_image', 'price_from', 'price_to',
        'is_featured', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'features' => 'array',
        'features_en' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'price_from' => 'decimal:0',
        'price_to' => 'decimal:0',
        'seat_capacity' => 'integer',
        'luggage_capacity' => 'integer',
        'sort_order' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(VehicleCategory::class, 'vehicle_category_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(VehicleImage::class)->orderBy('sort_order');
    }

    public function galleryImages(): HasMany
    {
        return $this->hasMany(VehicleImage::class)->where('image_type', 'gallery')->orderBy('sort_order');
    }

    public function getTranslatedName(): string
    {
        return $this->getTranslatedField('name');
    }

    public function getTranslatedDescription(): string
    {
        return $this->getTranslatedField('description');
    }

    public function getTranslatedFeatures(): array
    {
        $locale = app()->getLocale();
        return ($locale === 'en' && $this->features_en) ? $this->features_en : ($this->features ?? []);
    }

    private function getTranslatedField(string $base): string
    {
        $locale = app()->getLocale();
        $field = match($locale) {
            'en' => "{$base}_en",
            'ko' => "{$base}_ko",
            'ja' => "{$base}_ja",
            'zh-cn' => "{$base}_zh_cn",
            'zh-tw' => "{$base}_zh_tw",
            default => $base,
        };
        return $this->{$field} ?? $this->{$base} ?? '';
    }

    public function getCoverImageUrl(): string
    {
        if (filter_var($this->cover_image, FILTER_VALIDATE_URL)) {
            return $this->cover_image;
        }
        if ($this->cover_image && str_starts_with($this->cover_image, 'assets/')) {
            return asset($this->cover_image);
        }
        return $this->cover_image
            ? asset('storage/' . $this->cover_image)
            : asset('assets/images/vehicle-placeholder.jpg');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)->where('is_active', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
