<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\VehicleCategory;
use App\Models\VehicleImage;
use App\Services\VehicleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function __construct(private readonly VehicleService $vehicleService) {}

    public function index(): View
    {
        $vehicles = Vehicle::with('category')->orderBy('sort_order')->paginate(15);
        return view('admin.vehicles.index', compact('vehicles'));
    }

    public function create(): View
    {
        $categories = VehicleCategory::active()->get();
        return view('admin.vehicles.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:200',
            'vehicle_category_id' => 'required|exists:vehicle_categories,id',
            'seat_capacity' => 'required|integer|min:1',
            'cover_image' => 'nullable|image|max:5120',
            'images.*' => 'nullable|image|max:5120',
        ]);

        $data = $request->except(['cover_image', 'images', '_token']);
        $data['slug'] = Str::slug($request->name . '-' . Str::random(5));
        $data['features'] = $request->features ? explode("\n", trim($request->features)) : [];

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('vehicles', 'public');
        }

        $vehicle = Vehicle::create($data);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $idx => $image) {
                $path = $image->store('vehicles/gallery', 'public');
                VehicleImage::create([
                    'vehicle_id' => $vehicle->id,
                    'image_path' => $path,
                    'image_type' => $request->input("image_types.{$idx}", 'gallery'),
                    'sort_order' => $idx,
                ]);
            }
        }

        $this->vehicleService->clearCache();
        return redirect()->route('admin.vehicles.index')->with('success', 'Xe đã được thêm thành công!');
    }

    public function edit(Vehicle $vehicle): View
    {
        $categories = VehicleCategory::active()->get();
        $vehicle->load('images');
        return view('admin.vehicles.edit', compact('vehicle', 'categories'));
    }

    public function update(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:200',
            'vehicle_category_id' => 'required|exists:vehicle_categories,id',
            'seat_capacity' => 'required|integer|min:1',
            'cover_image' => 'nullable|image|max:5120',
        ]);

        $data = $request->except(['cover_image', 'images', '_token', '_method']);
        $data['features'] = $request->features ? explode("\n", trim($request->features)) : [];

        if ($request->hasFile('cover_image')) {
            if ($vehicle->cover_image) Storage::disk('public')->delete($vehicle->cover_image);
            $data['cover_image'] = $request->file('cover_image')->store('vehicles', 'public');
        }

        $vehicle->update($data);
        $this->vehicleService->clearCache();
        return redirect()->route('admin.vehicles.index')->with('success', 'Xe đã được cập nhật!');
    }

    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        if ($vehicle->cover_image) Storage::disk('public')->delete($vehicle->cover_image);
        $vehicle->images->each(fn($img) => Storage::disk('public')->delete($img->image_path));
        $vehicle->delete();
        $this->vehicleService->clearCache();
        return redirect()->route('admin.vehicles.index')->with('success', 'Đã xóa xe thành công!');
    }
}
