<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'customer_name', 'customer_avatar', 'customer_location', 'customer_nationality',
        'content', 'content_en', 'rating', 'service_type',
        'is_featured', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function getTranslatedContent(): string
    {
        $locale = app()->getLocale();
        return ($locale === 'en' && $this->content_en) ? $this->content_en : $this->content;
    }

    public function getAvatarUrl(): string
    {
        return $this->customer_avatar
            ? asset('storage/' . $this->customer_avatar)
            : asset('images/avatar-default.jpg');
    }

    public function scopeActive($query) { return $query->where('is_active', true)->orderBy('sort_order'); }
    public function scopeFeatured($query) { return $query->where('is_featured', true)->where('is_active', true); }
}
