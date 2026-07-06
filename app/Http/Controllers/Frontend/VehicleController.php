<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\VehicleCategory;
use App\Services\SeoService;
use App\Services\VehicleService;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function __construct(
        private readonly VehicleService $vehicleService,
        private readonly SeoService $seoService,
    ) {}

    public function index(): View
    {
        $meta = $this->seoService->getMetaForPage('vehicles');
        $categories = VehicleCategory::active()->with(['vehicles' => fn($q) => $q->active()->with('images')])->get();
        
        $vehicles = $this->vehicleService->getAllActive();
        
        // Ensure explicit order: 1. VinFast Limo Green, 2. VinFast VF5, 3. Ford Transit
        $priority = [
            'vinfast-limo-green-hue' => 1,
            'vinfast-vf5-hue' => 2,
            'ford-transit-hue' => 3
        ];
        $vehicles = $vehicles->sortBy(fn($v) => $priority[$v->slug] ?? 99);

        return view('frontend.vehicles.index', compact('meta', 'categories', 'vehicles'));
    }

    public function show(Vehicle $vehicle): View
    {
        abort_unless($vehicle->is_active, 404);

        $vehicle->load(['images', 'category']);
        $meta = $this->seoService->getMetaForPage("vehicle_{$vehicle->slug}", [
            'title' => $vehicle->getTranslatedName() . ' - HueCarTour',
            'description' => $vehicle->getTranslatedDescription(),
            'og_image' => $vehicle->getCoverImageUrl(),
        ]);

        $breadcrumbs = $this->seoService->getBreadcrumbSchema([
            ['name' => 'Trang chủ', 'url' => route('home')],
            ['name' => 'Xe', 'url' => route('vehicles.index')],
            ['name' => $vehicle->getTranslatedName(), 'url' => url()->current()],
        ]);

        $related = Vehicle::active()
            ->where('vehicle_category_id', $vehicle->vehicle_category_id)
            ->where('id', '!=', $vehicle->id)
            ->with('images')
            ->limit(3)
            ->get();

        return view('frontend.vehicles.show', compact('vehicle', 'meta', 'breadcrumbs', 'related'));
    }
}
