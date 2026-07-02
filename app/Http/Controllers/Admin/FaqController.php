<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(): View { $faqs = Faq::orderBy('sort_order')->paginate(20); return view('admin.faqs.index', compact('faqs')); }
    public function create(): View { return view('admin.faqs.create'); }
    public function store(Request $request): RedirectResponse { $request->validate(['question' => 'required', 'answer' => 'required']); Faq::create($request->all()); return redirect()->route('admin.faqs.index')->with('success', 'FAQ đã được thêm!'); }
    public function edit(Faq $faq): View { return view('admin.faqs.edit', compact('faq')); }
    public function update(Request $request, Faq $faq): RedirectResponse { $faq->update($request->all()); return redirect()->route('admin.faqs.index')->with('success', 'Đã cập nhật FAQ!'); }
    public function destroy(Faq $faq): RedirectResponse { $faq->delete(); return redirect()->route('admin.faqs.index')->with('success', 'Đã xóa FAQ!'); }
}
