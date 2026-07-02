<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PopularRoute extends Model
{
    protected $fillable = [
        'name', 'name_en', 'name_ko', 'name_ja', 'name_zh_cn', 'name_zh_tw',
        'slug', 'from_location', 'to_location', 'distance_km', 'duration_hours',
        'description', 'description_en', 'description_ko', 'description_ja', 'description_zh_cn', 'description_zh_tw',
        'hero_image', 'vehicle_prices', 'faqs', 'map_embed_url', 'schema_data',
        'is_active', 'sort_order',
    ];

    protected $casts = [
        'vehicle_prices' => 'array',
        'faqs' => 'array',
        'schema_data' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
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

    public function getHeroImageUrl(): string
    {
        return $this->hero_image ? asset('storage/' . $this->hero_image) : asset('assets/images/route-placeholder.jpg');
    }

    public function scopeActive($query) { return $query->where('is_active', true)->orderBy('sort_order'); }

    public function getRouteKeyName(): string { return 'slug'; }
}
