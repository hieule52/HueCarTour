<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = Setting::all()->keyBy('key');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'site_name' => 'required|string|max:200',
            'phone' => 'required|string|max:30',
            'email' => 'required|email|max:255',
        ]);

        foreach ($request->except(['_token', '_method', 'og_image']) as $key => $value) {
            Setting::set($key, $value);
        }

        if ($request->hasFile('og_image')) {
            $path = $request->file('og_image')->store('seo', 'public');
            Setting::set('og_image', $path);
        }

        // Clear all settings cache
        Cache::flush();

        return redirect()->route('admin.settings.index')->with('success', 'Cài đặt đã được lưu!');
    }
}
