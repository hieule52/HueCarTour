<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SpaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SpaController extends Controller
{
    public function index(): View { $services = SpaService::orderBy('sort_order')->paginate(15); return view('admin.spa.index', compact('services')); }
    public function create(): View { return view('admin.spa.create'); }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->except(['cover_image', '_token']);
        $data['slug'] = Str::slug($request->name) . '-' . Str::random(4);
        if ($request->hasFile('cover_image')) $data['cover_image'] = $request->file('cover_image')->store('spa', 'public');
        SpaService::create($data);
        return redirect()->route('admin.spa.index')->with('success', 'Dịch vụ Spa đã được thêm!');
    }

    public function edit(SpaService $spa): View { return view('admin.spa.edit', compact('spa')); }

    public function update(Request $request, SpaService $spa): RedirectResponse
    {
        $data = $request->except(['cover_image', '_token', '_method']);
        if ($request->hasFile('cover_image')) {
            if ($spa->cover_image) Storage::disk('public')->delete($spa->cover_image);
            $data['cover_image'] = $request->file('cover_image')->store('spa', 'public');
        }
        $spa->update($data);
        return redirect()->route('admin.spa.index')->with('success', 'Đã cập nhật dịch vụ Spa!');
    }

    public function destroy(SpaService $spa): RedirectResponse
    {
        if ($spa->cover_image) Storage::disk('public')->delete($spa->cover_image);
        $spa->delete();
        return redirect()->route('admin.spa.index')->with('success', 'Đã xóa dịch vụ!');
    }
}
