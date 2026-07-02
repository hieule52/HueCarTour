<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\SpaService;
use App\Models\Testimonial;
use App\Services\SeoService;
use Illuminate\View\View;

class SpaController extends Controller
{
    public function __construct(private readonly SeoService $seoService) {}

    public function index(): View
    {
        $meta = $this->seoService->getMetaForPage('spa');
        $services = SpaService::active()->get()->groupBy('category');
        $featured = SpaService::active()->where('is_featured', true)->limit(6)->get();
        $testimonials = Testimonial::active()->where('service_type', 'spa')->limit(6)->get();
        return view('frontend.spa.index', compact('meta', 'services', 'featured', 'testimonials'));
    }
}
