<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TourController extends Controller
{
    public function index(): View { $tours = Tour::orderBy('sort_order')->paginate(15); return view('admin.tours.index', compact('tours')); }
    public function create(): View { return view('admin.tours.create'); }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->except(['cover_image', '_token']);
        $data['slug'] = Str::slug($request->name) . '-' . Str::random(5);
        if ($request->hasFile('cover_image')) $data['cover_image'] = $request->file('cover_image')->store('tours', 'public');
        Tour::create($data);
        return redirect()->route('admin.tours.index')->with('success', 'Tour đã được thêm!');
    }

    public function edit(Tour $tour): View { return view('admin.tours.edit', compact('tour')); }

    public function update(Request $request, Tour $tour): RedirectResponse
    {
        $data = $request->except(['cover_image', '_token', '_method']);
        if ($request->hasFile('cover_image')) {
            if ($tour->cover_image) Storage::disk('public')->delete($tour->cover_image);
            $data['cover_image'] = $request->file('cover_image')->store('tours', 'public');
        }
        $tour->update($data);
        return redirect()->route('admin.tours.index')->with('success', 'Tour đã được cập nhật!');
    }

    public function destroy(Tour $tour): RedirectResponse
    {
        if ($tour->cover_image) Storage::disk('public')->delete($tour->cover_image);
        $tour->delete();
        return redirect()->route('admin.tours.index')->with('success', 'Đã xóa tour!');
    }
}
