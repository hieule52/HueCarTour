<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoMeta extends Model
{
    protected $fillable = [
        'page_key', 'locale', 'meta_title', 'meta_description', 'meta_keywords',
        'og_title', 'og_description', 'og_image', 'schema_json', 'canonical_url',
    ];

    public static function forPage(string $pageKey, string $locale = null): ?static
    {
        $locale = $locale ?? app()->getLocale();
        return static::where('page_key', $pageKey)->where('locale', $locale)->first();
    }
}
