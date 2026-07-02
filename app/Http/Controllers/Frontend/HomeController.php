<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\PopularRoute;
use App\Models\Testimonial;
use App\Models\Tour;
use App\Services\SeoService;
use App\Services\VehicleService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly VehicleService $vehicleService,
        private readonly SeoService $seoService,
    ) {}

    public function index(): View
    {
        $meta = $this->seoService->getMetaForPage('home');
        $schemaOrg = $this->seoService->getLocalBusinessSchema();

        $featuredVehicles = $this->vehicleService->getFeaturedVehicles(4);
        $vehicleCategories = $this->vehicleService->getAllCategories();
        $popularRoutes = PopularRoute::active()->limit(6)->get();
        $featuredTours = Tour::featured()->limit(6)->get();
        $testimonials = Testimonial::featured()->limit(9)->get();
        $gallery = Gallery::active()->limit(12)->get();

        $faqs = Faq::active()->where('category', 'general')->limit(8)->get();
        $faqSchema = $this->seoService->getFaqSchema(
            $faqs->map(fn($f) => [
                'question' => $f->getTranslatedQuestion(),
                'answer' => $f->getTranslatedAnswer(),
            ])->toArray()
        );

        return view('frontend.home.index', compact(
            'meta', 'schemaOrg', 'faqSchema',
            'featuredVehicles', 'vehicleCategories',
            'popularRoutes', 'featuredTours',
            'testimonials', 'gallery', 'faqs'
        ));
    }
}
