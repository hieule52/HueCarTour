<?php

namespace App\Services;

use App\Models\SeoMeta;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SeoService
{
    public function getMetaForPage(string $pageKey, array $overrides = []): array
    {
        $locale = app()->getLocale();
        $cacheKey = "seo_{$pageKey}_{$locale}";

        $meta = Cache::remember($cacheKey, 3600, fn() => SeoMeta::forPage($pageKey, $locale));

        $siteName = Setting::get('site_name', 'HueCarTour');
        $defaultDescription = Setting::get('site_description', 'Dịch vụ thuê xe và tour du lịch Huế chuyên nghiệp');
        $defaultOgImage = Setting::get('og_image', asset('images/og-default.jpg'));

        return array_merge([
            'title' => $meta?->meta_title ?? ($overrides['title'] ?? $siteName),
            'description' => $meta?->meta_description ?? ($overrides['description'] ?? $defaultDescription),
            'keywords' => $meta?->meta_keywords ?? ($overrides['keywords'] ?? 'thuê xe Huế, tour Huế, xe du lịch Huế'),
            'og_title' => $meta?->og_title ?? $meta?->meta_title ?? $siteName,
            'og_description' => $meta?->og_description ?? $meta?->meta_description ?? $defaultDescription,
            'og_image' => $meta?->og_image ? asset('storage/' . $meta->og_image) : $defaultOgImage,
            'canonical' => $meta?->canonical_url ?? url()->current(),
            'schema' => $meta?->schema_json,
            'locale' => $locale,
            'site_name' => $siteName,
        ], $overrides);
    }

    public function getLocalBusinessSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => 'HueCarTour',
            'description' => 'Dịch vụ thuê xe tư nhân và tour du lịch tại Huế, Việt Nam',
            'url' => config('app.url'),
            'telephone' => Setting::get('phone', '+84 905 123 456'),
            'email' => Setting::get('email', 'contact@huecartour.vn'),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => Setting::get('address', '12 Lê Lợi'),
                'addressLocality' => 'Huế',
                'addressRegion' => 'Thừa Thiên Huế',
                'addressCountry' => 'VN',
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => '16.4637',
                'longitude' => '107.5909',
            ],
            'openingHours' => 'Mo-Su 00:00-24:00',
            'priceRange' => '₫₫',
            'image' => asset('images/og-default.jpg'),
            'sameAs' => [
                Setting::get('facebook_url', 'https://facebook.com/huecartour'),
                Setting::get('zalo_url', 'https://zalo.me/huecartour'),
            ],
        ];
    }

    public function getFaqSchema(array $faqs): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn($faq) => [
                '@type' => 'Question',
                'name' => $faq['question'] ?? '',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['answer'] ?? '',
                ],
            ], $faqs),
        ];
    }

    public function getBreadcrumbSchema(array $items): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => array_map(fn($item, $idx) => [
                '@type' => 'ListItem',
                'position' => $idx + 1,
                'name' => $item['name'],
                'item' => $item['url'],
            ], $items, array_keys($items)),
        ];
    }
}
