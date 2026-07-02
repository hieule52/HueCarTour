<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\PopularRoute;
use App\Models\Testimonial;
use App\Models\Vehicle;
use App\Models\Faq;
use App\Services\SeoService;
use Illuminate\View\View;

class RoutePageController extends Controller
{
    public function __construct(private readonly SeoService $seoService) {}

    public function show(PopularRoute $route): View
    {
        abort_unless($route->is_active, 404);

        $vehicles = Vehicle::active()->with(['images', 'category'])->get();
        $testimonials = Testimonial::active()->limit(6)->get();
        $faqs = Faq::active()->where('category', 'routes')->limit(6)->get();

        $meta = $this->seoService->getMetaForPage("route_{$route->slug}", [
            'title' => $route->getTranslatedName() . ' - HueCarTour',
            'description' => $route->getTranslatedDescription(),
        ]);

        $breadcrumbs = $this->seoService->getBreadcrumbSchema([
            ['name' => 'Trang chủ', 'url' => route('home')],
            ['name' => $route->getTranslatedName(), 'url' => url()->current()],
        ]);

        return view('frontend.routes.show', compact('route', 'vehicles', 'testimonials', 'faqs', 'meta', 'breadcrumbs'));
    }
}
