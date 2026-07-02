<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(): View
    {
        $testimonials = Testimonial::orderBy('sort_order')->paginate(20);
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create(): View
    {
        return view('admin.testimonials.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'customer_name' => 'required|string|max:200',
            'content' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'customer_avatar' => 'nullable|image|max:2048',
        ]);

        $data = $request->except(['customer_avatar', '_token']);
        
        if ($request->hasFile('customer_avatar')) {
            $data['customer_avatar'] = $request->file('customer_avatar')->store('testimonials', 'public');
        }

        Testimonial::create($data);

        return redirect()->route('admin.testimonials.index')->with('success', 'Đánh giá đã được thêm thành công!');
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $request->validate([
            'customer_name' => 'required|string|max:200',
            'content' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'customer_avatar' => 'nullable|image|max:2048',
        ]);

        $data = $request->except(['customer_avatar', '_token', '_method']);

        if ($request->hasFile('customer_avatar')) {
            if ($testimonial->customer_avatar) {
                Storage::disk('public')->delete($testimonial->customer_avatar);
            }
            $data['customer_avatar'] = $request->file('customer_avatar')->store('testimonials', 'public');
        }

        $testimonial->update($data);

        return redirect()->route('admin.testimonials.index')->with('success', 'Đã cập nhật đánh giá thành công!');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        if ($testimonial->customer_avatar) {
            Storage::disk('public')->delete($testimonial->customer_avatar);
        }
        $testimonial->delete();
        return redirect()->route('admin.testimonials.index')->with('success', 'Đã xóa đánh giá!');
    }
}
