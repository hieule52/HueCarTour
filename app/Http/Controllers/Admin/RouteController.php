<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PopularRoute;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RouteController extends Controller
{
    public function index(): View { $routes = PopularRoute::orderBy('sort_order')->paginate(15); return view('admin.routes.index', compact('routes')); }
    public function create(): View { return view('admin.routes.create'); }

    public function store(Request $request): RedirectResponse
    {
        $request->validate(['name' => 'required', 'from_location' => 'required', 'to_location' => 'required']);
        $data = $request->except(['hero_image', '_token']);
        $data['slug'] = Str::slug($request->name) . '-' . Str::random(4);
        if ($request->hasFile('hero_image')) $data['hero_image'] = $request->file('hero_image')->store('routes', 'public');
        PopularRoute::create($data);
        return redirect()->route('admin.routes.index')->with('success', 'Tuyến xe đã được thêm!');
    }

    public function edit(PopularRoute $route): View { return view('admin.routes.edit', compact('route')); }

    public function update(Request $request, PopularRoute $route): RedirectResponse
    {
        $data = $request->except(['hero_image', '_token', '_method']);
        if ($request->hasFile('hero_image')) {
            if ($route->hero_image) Storage::disk('public')->delete($route->hero_image);
            $data['hero_image'] = $request->file('hero_image')->store('routes', 'public');
        }
        $route->update($data);
        return redirect()->route('admin.routes.index')->with('success', 'Đã cập nhật tuyến xe!');
    }

    public function destroy(PopularRoute $route): RedirectResponse
    {
        if ($route->hero_image) Storage::disk('public')->delete($route->hero_image);
        $route->delete();
        return redirect()->route('admin.routes.index')->with('success', 'Đã xóa tuyến xe!');
    }
}
