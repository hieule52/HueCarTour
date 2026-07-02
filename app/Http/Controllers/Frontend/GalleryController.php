<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Services\SeoService;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function __construct(private readonly SeoService $seoService) {}

    public function index(): View
    {
        $meta = $this->seoService->getMetaForPage('gallery');
        $gallery = Gallery::active()->paginate(24);
        $categories = Gallery::active()->distinct()->pluck('category')->toArray();
        return view('frontend.gallery.index', compact('meta', 'gallery', 'categories'));
    }
}
