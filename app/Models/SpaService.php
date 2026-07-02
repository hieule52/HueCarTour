<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpaService extends Model
{
    protected $fillable = [
        'name', 'name_en', 'name_ko', 'name_ja', 'name_zh_cn', 'name_zh_tw',
        'slug', 'category', 'description', 'description_en', 'icon',
        'cover_image', 'gallery', 'before_after', 'price_from',
        'is_featured', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'gallery' => 'array',
        'before_after' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'price_from' => 'decimal:0',
        'sort_order' => 'integer',
    ];

    private function getTranslatedField(string $base): string
    {
        $locale = app()->getLocale();
        $field = match($locale) {
            'en' => "{$base}_en",
            default => $base,
        };
        return $this->{$field} ?? $this->{$base} ?? '';
    }

    public function getTranslatedName(): string { return $this->getTranslatedField('name'); }
    public function getTranslatedDescription(): string { return $this->getTranslatedField('description'); }

    public function getCoverImageUrl(): string
    {
        return $this->cover_image ? asset('storage/' . $this->cover_image) : asset('assets/images/spa-placeholder.jpg');
    }

    public function scopeActive($query) { return $query->where('is_active', true)->orderBy('sort_order'); }
    public function getRouteKeyName(): string { return 'slug'; }
}
