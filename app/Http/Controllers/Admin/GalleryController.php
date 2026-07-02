<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View { $images = Gallery::orderBy('sort_order')->paginate(24); return view('admin.gallery.index', compact('images')); }
    public function create(): View { return view('admin.gallery.create'); }

    public function store(Request $request): RedirectResponse
    {
        $request->validate(['images' => 'required', 'images.*' => 'image|max:5120']);
        foreach ($request->file('images') as $idx => $image) {
            Gallery::create(['image_path' => $image->store('gallery', 'public'), 'title' => $request->title, 'category' => $request->category ?? 'general', 'sort_order' => $idx]);
        }
        return redirect()->route('admin.gallery.index')->with('success', 'Ảnh đã được thêm!');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        Storage::disk('public')->delete($gallery->image_path);
        $gallery->delete();
        return redirect()->route('admin.gallery.index')->with('success', 'Đã xóa ảnh!');
    }

    public function edit(Gallery $gallery): View { return view('admin.gallery.edit', compact('gallery')); }
    public function update(Request $request, Gallery $gallery): RedirectResponse { $gallery->update($request->only(['title', 'title_en', 'alt_text', 'category', 'sort_order', 'is_active'])); return redirect()->route('admin.gallery.index')->with('success', 'Đã cập nhật!'); }
}
