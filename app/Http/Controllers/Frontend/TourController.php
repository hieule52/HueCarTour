<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use App\Models\Testimonial;
use App\Services\SeoService;
use Illuminate\View\View;

class TourController extends Controller
{
    public function __construct(private readonly SeoService $seoService) {}

    public function index(): View
    {
        $meta = $this->seoService->getMetaForPage('tours');
        $tours = Tour::active()->paginate(12);
        return view('frontend.tours.index', compact('meta', 'tours'));
    }

    public function show(Tour $tour): View
    {
        abort_unless($tour->is_active, 404);
        $meta = $this->seoService->getMetaForPage("tour_{$tour->slug}", [
            'title' => $tour->getTranslatedName() . ' - HueCarTour',
            'description' => $tour->getTranslatedDescription(),
        ]);
        $related = Tour::active()->where('id', '!=', $tour->id)->limit(3)->get();
        $testimonials = Testimonial::active()->where('service_type', 'tour')->limit(4)->get();
        return view('frontend.tours.show', compact('tour', 'meta', 'related', 'testimonials'));
    }
}
