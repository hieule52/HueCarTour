<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    protected $fillable = [
        'title', 'title_en', 'title_ko', 'title_ja', 'title_zh_cn', 'title_zh_tw',
        'slug', 'slug_en', 'excerpt', 'excerpt_en', 'content', 'content_en',
        'cover_image', 'author', 'category', 'tags', 'meta_title', 'meta_description',
        'is_published', 'published_at', 'view_count',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'view_count' => 'integer',
    ];

    private function getTranslatedField(string $base): string
    {
        $locale = app()->getLocale();
        $field = $locale === 'en' ? "{$base}_en" : $base;
        return $this->{$field} ?? $this->{$base} ?? '';
    }

    public function getTranslatedTitle(): string { return $this->getTranslatedField('title'); }
    public function getTranslatedExcerpt(): string { return $this->getTranslatedField('excerpt'); }
    public function getTranslatedContent(): string { return $this->getTranslatedField('content'); }

    public function getCoverImageUrl(): string
    {
        if (filter_var($this->cover_image, FILTER_VALIDATE_URL)) {
            return $this->cover_image;
        }
        return $this->cover_image ? asset('storage/' . $this->cover_image) : asset('assets/images/blog-placeholder.jpg');
    }

    public function incrementViews(): void
    {
        $this->increment('view_count');
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)->whereNotNull('published_at')->orderByDesc('published_at');
    }

    public function getRouteKeyName(): string { return 'slug'; }
}
