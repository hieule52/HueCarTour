<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoMeta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SeoController extends Controller
{
    private array $pages = [
        'home', 'vehicles', 'tours', 'spa', 'blog', 'gallery', 'contact',
        'route_hue-da-nang', 'route_hue-hoi-an', 'route_hue-ba-na-hills',
        'route_hue-quang-tri', 'route_hue-airport', 'route_danang-airport',
    ];

    private array $locales = ['vi', 'en', 'ko', 'ja', 'zh-cn', 'zh-tw'];

    public function index(): View
    {
        $seoMetas = SeoMeta::all()->keyBy(fn($m) => "{$m->page_key}_{$m->locale}");
        return view('admin.seo.index', compact('seoMetas'), ['pages' => $this->pages, 'locales' => $this->locales]);
    }

    public function update(Request $request): RedirectResponse
    {
        foreach ($request->except('_token') as $key => $value) {
            [$pageKey, $locale, $field] = explode('__', $key, 3);
            SeoMeta::updateOrCreate(
                ['page_key' => $pageKey, 'locale' => $locale],
                [$field => $value]
            );
        }
        return redirect()->route('admin.seo.index')->with('success', 'SEO metadata đã được lưu!');
    }
}
