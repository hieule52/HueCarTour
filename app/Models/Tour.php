<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tour extends Model
{
    protected $fillable = [
        'name', 'name_en', 'name_ko', 'name_ja', 'name_zh_cn', 'name_zh_tw',
        'slug', 'description', 'description_en', 'description_ko', 'description_ja', 'description_zh_cn', 'description_zh_tw',
        'duration', 'cover_image', 'gallery', 'highlights', 'includes',
        'price_from', 'price_4_seats', 'price_7_seats', 'price_16_seats',
        'departure_point', 'is_featured', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'gallery'       => 'array',
        'highlights'    => 'array',
        'includes'      => 'array',
        'is_featured'   => 'boolean',
        'is_active'     => 'boolean',
        'price_from'    => 'decimal:0',
        'price_4_seats' => 'decimal:0',
        'price_7_seats' => 'decimal:0',
        'price_16_seats'=> 'decimal:0',
        'sort_order'    => 'integer',
    ];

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

    public function getTranslatedName(): string { return $this->getTranslatedField('name'); }
    public function getTranslatedDescription(): string { return $this->getTranslatedField('description'); }

    public function getCoverImageUrl(): string
    {
        if (filter_var($this->cover_image, FILTER_VALIDATE_URL)) {
            return $this->cover_image;
        }
        if ($this->cover_image && str_starts_with($this->cover_image, 'assets/')) {
            return asset($this->cover_image);
        }
        return $this->cover_image ? asset('storage/' . $this->cover_image) : asset('assets/images/tour-placeholder.jpg');
    }

    public function scopeActive($query) { return $query->where('is_active', true)->orderBy('sort_order'); }
    public function scopeFeatured($query) { return $query->where('is_featured', true)->where('is_active', true); }

    public function getRouteKeyName(): string { return 'slug'; }
}
