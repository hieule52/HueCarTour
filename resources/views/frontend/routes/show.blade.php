@php
    $locale = app()->getLocale();
    $phone  = \App\Models\Setting::get('phone', env('COMPANY_PHONE', '+84 364 483 597'));
    $zalo   = env('COMPANY_ZALO', '84364483597');
@endphp

<x-app-layout :meta="$meta">

<x-breadcrumb :items="$breadcrumbs" />

{{-- ── Route Hero ─────────────────────────────────────────────── --}}
<section class="py-14 border-b relative overflow-hidden" style="background:linear-gradient(135deg,#EAF4FF,#F8FAFC); border-color:#E5E7EB;">
    <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
        <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full opacity-20" style="background:#0B5ED7;"></div>
        <div class="absolute -bottom-16 -left-16 w-64 h-64 rounded-full opacity-10" style="background:#FDBA12;"></div>
    </div>

    <div class="section-container relative z-10">
        <div class="flex flex-col lg:flex-row items-start gap-12">

            {{-- Left: Route Info --}}
            <div class="flex-1">
                <span class="section-badge mb-3">🗺️ Tuyến xe phổ biến</span>

                <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold leading-tight mb-4"
                    style="color:#0F172A; font-family:'Fustat','Schibsted Grotesk',sans-serif;">
                    {{ $route->getTranslatedName() }}
                </h1>

                {{-- Meta row --}}
                <div class="flex flex-wrap gap-3 mb-6">
                    <span class="flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-sm font-semibold"
                          style="background:#fff; border:1px solid #E5E7EB; color:#64748B;">
                        📍 {{ $route->from_location }}
                        <svg class="w-4 h-4" fill="none" stroke="#0B5ED7" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        {{ $route->to_location }}
                    </span>
                    <span class="flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-sm font-semibold"
                          style="background:#fff; border:1px solid #E5E7EB; color:#64748B;">
                        📏 {{ $route->distance_km }} km
                    </span>
                    <span class="flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-sm font-semibold"
                          style="background:#fff; border:1px solid #E5E7EB; color:#64748B;">
                        ⏱️ {{ $route->duration_hours }}h
                    </span>
                </div>

                {{-- Description --}}
                <div class="prose prose-sm max-w-none mb-8" style="color:#374151; line-height:1.8;">
                    {!! nl2br(e($route->getTranslatedDescription())) !!}
                </div>

                {{-- Action buttons --}}
                <div class="flex flex-wrap gap-3">
                    <a href="tel:{{ str_replace(['+', ' '], '', $phone) }}"
                       class="btn-call !px-7 !py-4 !text-sm min-h-[52px] flex items-center gap-1.5">
                        <img class="w-5 h-5 object-contain flex-shrink-0" src="{{ asset('assets/icons/icon_call.png') }}" alt="Call">
                        <span>Gọi đặt xe ngay</span>
                    </a>
                    <a href="https://zalo.me/{{ str_replace(['+', ' '], '', $zalo) }}" target="_blank"
                       class="btn-zalo !px-7 !py-4 !text-sm min-h-[52px] flex items-center gap-1.5">
                        <img class="w-5 h-5 object-contain flex-shrink-0 rounded bg-white p-0.5 shadow-inner" src="{{ asset('assets/icons/iconzalo.png') }}" alt="Zalo">
                        <span>Zalo</span>
                    </a>
                    <button @click="$store.contactModal.open('Đặt xe {{ $route->name }}')"
                            class="btn-gold !px-7 !py-4 !text-sm min-h-[52px]">
                        📋 Báo giá
                    </button>
                </div>
            </div>

            {{-- Right: Price Card --}}
            <div class="lg:w-80 w-full" x-data="{ hovered: null }">
                <div class="card overflow-hidden sticky top-24">
                    <div class="p-5 border-b" style="background:linear-gradient(135deg,#0B5ED7,#1D6FEF); border-color:transparent;">
                        <h2 class="font-bold text-lg text-white">💰 Bảng Giá Tham Khảo</h2>
                        <p class="text-xs text-blue-100 mt-1">Giá trọn gói (cầu đường, nhiên liệu)</p>
                    </div>

                    <div class="p-4">
                        @if(!empty($route->vehicle_prices))
                        <div class="flex flex-col gap-3">
                            @foreach($route->vehicle_prices as $vp)
                            <div class="flex items-center justify-between p-3 rounded-xl transition cursor-pointer"
                                 :class="hovered === '{{ $vp['vehicle_type'] }}' ? 'bg-[#EAF4FF]' : 'bg-[#F8FAFC]'"
                                 @mouseenter="hovered = '{{ $vp['vehicle_type'] }}'"
                                 @mouseleave="hovered = null">
                                <div>
                                    <div class="text-sm font-bold" style="color:#0F172A;">{{ $vp['vehicle_type'] }}</div>
                                    <div class="text-[11px]" style="color:#94A3B8;">Đã bao gồm phí đường</div>
                                </div>
                                <div class="text-base font-black text-right" style="color:#0B5ED7;"
                                     x-data x-text="$store.currency.convert({{ $vp['price'] }})">
                                    {{ number_format($vp['price']) }} ₫
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <p class="text-xs mt-4 text-center font-medium" style="color:#94A3B8;">
                            * Giá tham khảo – Liên hệ để nhận giá chính xác
                        </p>
                        @else
                        <p class="text-sm text-center py-4" style="color:#94A3B8;">Liên hệ để nhận báo giá</p>
                        @endif

                        <a href="tel:{{ str_replace(['+', ' '], '', $phone) }}"
                           class="btn-call w-full text-center mt-4 !py-3.5 !text-sm flex items-center justify-center gap-2">
                            <img class="w-5 h-5 object-contain flex-shrink-0" src="{{ asset('assets/icons/icon_call.png') }}" alt="Call"> Gọi ngay: {{ $phone }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── Map Section ───────────────────────────────────────────── --}}
@if($route->map_embed_url)
<section class="border-b" style="border-color:#E5E7EB;">
    <div class="section-container py-12">
        <h2 class="text-xl font-extrabold mb-4" style="color:#0F172A;">📍 Bản Đồ Tuyến Đường</h2>
        <div class="rounded-2xl overflow-hidden border shadow-md" style="height:360px; border-color:#E5E7EB;">
            <iframe src="{{ $route->map_embed_url }}"
                    class="w-full h-full border-0"
                    allowfullscreen="" loading="lazy"
                    title="{{ $route->name }}"></iframe>
        </div>
    </div>
</section>
@endif

{{-- ── FAQ Section ───────────────────────────────────────────── --}}
@if(!empty($route->faqs))
<section class="py-16 border-b" style="background:#F8FAFC; border-color:#E5E7EB;"
         x-data="{ activeFaq: 0 }">
    <div class="section-container max-w-3xl">
        <h2 class="section-title text-2xl md:text-3xl mb-8">❓ Câu Hỏi Về Tuyến Này</h2>
        <div class="flex flex-col gap-3">
            @foreach($route->faqs as $i => $faq)
            <div class="faq-item" :class="activeFaq === {{ $i }} ? 'active' : ''">
                <button class="faq-btn"
                        @click="activeFaq = activeFaq === {{ $i }} ? null : {{ $i }}">
                    <span>{{ $faq['question'] }}</span>
                    <span x-text="activeFaq === {{ $i }} ? '−' : '+'"
                          class="text-xl font-bold flex-shrink-0 ml-3" style="color:#0B5ED7;"></span>
                </button>
                <div x-show="activeFaq === {{ $i }}" x-transition x-cloak class="faq-answer">
                    {{ $faq['answer'] }}
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── Other Routes ──────────────────────────────────────────── --}}
@if($otherRoutes->count() > 0)
<section class="py-16" style="background:#fff;">
    <div class="section-container">
        <h2 class="section-title text-2xl mb-8">🗺️ Tuyến Xe Khác</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($otherRoutes as $other)
            @php $otherMin = collect($other->vehicle_prices ?? [])->min('price') ?? 0; @endphp
            <a href="{{ route($locale === 'vi' ? 'routes.show' : "$locale.routes.show", $other->slug) }}"
               class="card p-5 group hover:border-[#0B5ED7]">
                <h3 class="font-extrabold text-sm group-hover:text-[#0B5ED7] transition mb-1" style="color:#0F172A;">
                    {{ $other->getTranslatedName() }}
                </h3>
                <div class="flex items-center gap-2 text-xs mb-3" style="color:#94A3B8;">
                    <span>📏 {{ $other->distance_km }} km</span>
                    <span>•</span>
                    <span>⏱️ {{ $other->duration_hours }}h</span>
                </div>
                <div class="text-sm font-black" style="color:#0B5ED7;"
                     x-data x-text="$store.currency.convert({{ $otherMin }})">
                    Từ {{ number_format($otherMin) }} ₫
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- CTA --}}
<x-contact-cta />

</x-app-layout>