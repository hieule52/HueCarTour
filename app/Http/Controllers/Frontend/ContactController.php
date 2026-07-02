<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactFormRequest;
use App\Models\Faq;
use App\Services\ContactService;
use App\Services\SeoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function __construct(
        private readonly ContactService $contactService,
        private readonly SeoService $seoService,
    ) {}

    public function index(): View
    {
        $meta = $this->seoService->getMetaForPage('contact');
        $faqs = Faq::active()->where('category', 'contact')->limit(6)->get();

        return view('frontend.contact.index', compact('meta', 'faqs'));
    }

    public function store(ContactFormRequest $request): RedirectResponse
    {
        $this->contactService->store($request->validated(), $request);

        return redirect()
            ->route('contact.index')
            ->with('success', __('messages.contact_success'));
    }
}
