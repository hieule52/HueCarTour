@php
    $locale    = app()->getLocale();
    $phone     = \App\Models\Setting::get('phone', env('COMPANY_PHONE', '+84 364 483 597'));
    $phoneRaw  = str_replace(['+', ' '], '', $phone);
    $zalo      = env('COMPANY_ZALO', '84364483597');
    $messenger = env('COMPANY_MESSENGER', 'https://m.me/HueCarTour');
    $mapsUrl   = env('COMPANY_MAPS_URL', 'https://www.google.com/maps/search/?api=1&query=147+Ph%C3%B9ng+Qu%C3%A1n+Thanh+Th%E1%BB%A7y+Hu%E1%BA%BF');
@endphp

<x-app-layout :meta="$meta">

    {{-- ══ Hero Section - Fullscreen Liquid Glass ══ --}}
    <section class="hero-fullscreen relative min-h-screen w-full overflow-hidden flex flex-col">

        {{-- Background Image --}}
        <img src="{{ asset('assets/images/background_autospa.png') }}"
             alt="Tiến Quốc Auto Spa background"
             class="hero-bg-cover"
             fetchpriority="high"
             loading="eager">

        {{-- Overlay --}}
        <div class="hero-overlay-spa"></div>

        {{-- Hero Content — top-aligned --}}
        <div class="relative z-10 flex-1 flex flex-col justify-start">
            <div class="section-container w-full pt-24 sm:pt-28 md:pt-32 pb-16 sm:pb-20 md:pb-24">
                <div class="max-w-3xl mx-auto text-center">

                    {{-- Badge --}}
                    <div class="hero-animate-1 inline-block mb-5">
                        <span class="hero-badge-glass">
                            <span class="w-1.5 h-1.5 rounded-full bg-white/80 animate-pulse"></span>
                            TIẾN QUỐC AUTO SPA
                        </span>
                    </div>

                    {{-- H1 --}}
                    <h1 class="hero-animate-2 font-extrabold text-white leading-[1.05] tracking-[-0.04em] mb-5"
                        style="font-size: clamp(32px, 7vw, 64px); text-shadow: 0 2px 24px rgba(0,0,0,0.32);">
                        Chăm Sóc Xe Hơi<br>
                        <span style="color: #FDBA12;">Uy Tín Tại Huế</span>
                    </h1>

                    {{-- Subtitle --}}
                    <p class="hero-animate-3 text-sm sm:text-base leading-relaxed max-w-2xl mx-auto mb-8"
                       style="color: rgba(255,255,255,0.88); text-shadow: 0 1px 8px rgba(0,0,0,0.28);">
                        Rửa xe chi tiết, vệ sinh nội thất, khoang máy, phủ gầm, dán phim cách nhiệt, bọc da ghế, camera 360 và cứu hộ lốp - ắc quy 24/24.
                    </p>

                    {{-- CTA Buttons --}}
                    <div class="hero-animate-4 flex flex-wrap justify-center items-center gap-3 mb-6">

                        {{-- Gọi tư vấn --}}
                        <a href="tel:{{ str_replace(['+', ' '], '', $phone) }}"
                           class="btn-call !px-6 !py-3.5 !rounded-2xl !text-sm hover:scale-105 active:scale-95 transition-transform"
                           style="min-height:52px;">
                            <img class="w-5 h-5 object-contain flex-shrink-0" src="{{ asset('assets/icons/icon_call.png') }}" alt="Call">
                            <span>Gọi tư vấn</span>
                        </a>

                        {{-- Nhắn Zalo --}}
                        <a href="https://zalo.me/{{ $zalo }}" target="_blank" rel="noopener"
                           class="btn-zalo !px-6 !py-3.5 !rounded-2xl !text-sm hover:scale-105 active:scale-95 transition-transform"
                           style="min-height:52px;">
                            <img class="w-5 h-5 object-contain flex-shrink-0 rounded bg-white p-0.5" src="{{ asset('assets/icons/iconzalo.png') }}" alt="Zalo">
                            <span>Nhắn Zalo</span>
                        </a>

                        {{-- Xem dịch vụ --}}
                        <a href="#spa-services"
                           class="btn-hero-glass !px-6 !py-3.5 !rounded-2xl !text-sm hover:scale-105 active:scale-95 transition-transform"
                           style="min-height:52px;">
                            <span>📋</span>
                            <span>Xem dịch vụ</span>
                        </a>
                    </div>

                    {{-- Address --}}
                    <div class="hero-animate-5">
                        <a href="{{ $mapsUrl }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl text-xs sm:text-sm font-semibold transition hover:scale-105 active:scale-95"
                           style="color:#FDBA12; background: rgba(255, 255, 255, 0.10); border: 1px solid rgba(255, 255, 255, 0.18); backdrop-filter: blur(6px);">
                            <img class="w-4 h-4 object-contain flex-shrink-0" src="{{ asset('assets/icons/icon_map.png') }}" alt="Map">
                            147 Phùng Quán, phường Thanh Thủy, TP Huế
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Messenger & CTA row at bottom of hero --}}
        <div class="relative z-20 px-4 pb-6 sm:pb-8 text-center">
            <a href="{{ $messenger }}" target="_blank" rel="noopener"
               class="btn-messenger !px-6 !py-3 !rounded-2xl !text-sm inline-flex hover:scale-105 active:scale-95 transition-transform">
                <img class="w-5 h-5 object-contain flex-shrink-0 rounded bg-white p-0.5" src="{{ asset('assets/icons/icon_messenger.png') }}" alt="Messenger">
                <span>Chat Messenger</span>
            </a>
        </div>

    </section>



    {{-- ══ Services Section ══ --}}
    <section id="spa-services" class="py-10 sm:py-14 md:py-16 bg-white">
        <div class="section-container">

            @foreach($services as $category => $catServices)
                <div class="mb-12 last:mb-0">

                    {{-- Category title --}}
                    <div class="flex items-center gap-3 mb-6">
                        <h2 class="text-lg sm:text-xl md:text-2xl font-extrabold flex items-center gap-2" style="color:#0F172A;">
                            <span>✨</span>
                            <span class="capitalize">{{ $category }}</span>
                        </h2>
                        <div class="flex-1 h-px bg-gray-200"></div>
                    </div>

                    {{-- Services Grid - 1 col mobile, 2 tablet, 3 desktop --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5 lg:gap-6">
                        @foreach($catServices as $svc)
                            <div class="flex flex-col bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm hover:border-[#0B5ED7] hover:shadow-md transition-all duration-300">

                                {{-- Card Header --}}
                                <div class="p-4 sm:p-5 flex-1">
                                    {{-- Icon and Name --}}
                                    <div class="flex items-start gap-3 mb-3">
                                        <div class="w-11 h-11 rounded-xl bg-blue-50 border flex-shrink-0 flex items-center justify-center text-xl"
                                             style="border-color:#BFDBFE; min-width:2.75rem;">
                                            {{ $svc->icon ?? '🚗' }}
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h3 class="text-sm sm:text-base font-bold leading-tight" style="color:#0F172A;">
                                                {{ $svc->getTranslatedName() }}
                                            </h3>
                                            @if($svc->price_from > 0)
                                            <div class="text-xs font-extrabold mt-1" style="color:#0B5ED7;">
                                                {{ number_format($svc->price_from) }} ₫
                                            </div>
                                            @endif
                                        </div>
                                    </div>

                                    {{-- Description --}}
                                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                                        {{ $svc->getTranslatedDescription() }}
                                    </p>
                                </div>

                                {{-- Contact Buttons - always at bottom --}}
                                <div class="px-4 pb-4 sm:px-5 sm:pb-5 pt-3 border-t border-gray-100 grid grid-cols-3 gap-2">
                                    {{-- Zalo --}}
                                    <a href="https://zalo.me/{{ $zalo }}"
                                       target="_blank" rel="noopener"
                                       class="flex flex-col items-center justify-center gap-1 py-2.5 rounded-xl font-bold text-white text-[11px] sm:text-xs transition active:scale-95 shadow-sm"
                                       style="background:#0068FF; min-height:52px;"
                                       title="Chat Zalo">
                                        <img class="w-5 h-5 object-contain flex-shrink-0 rounded bg-white p-0.5" src="{{ asset('assets/icons/iconzalo.png') }}" alt="Zalo">
                                        <span>Zalo</span>
                                    </a>

                                    {{-- Messenger --}}
                                    <a href="{{ $messenger }}"
                                       target="_blank" rel="noopener"
                                       class="flex flex-col items-center justify-center gap-1 py-2.5 rounded-xl font-bold text-white text-[11px] sm:text-xs transition active:scale-95 shadow-sm"
                                       style="background:linear-gradient(135deg,#0084FF,#A44CC4); min-height:52px;"
                                       title="Facebook Messenger">
                                        <img class="w-5 h-5 object-contain flex-shrink-0 rounded bg-white p-0.5" src="{{ asset('assets/icons/icon_messenger.png') }}" alt="Messenger">
                                        <span>Messenger</span>
                                    </a>

                                    {{-- Phone --}}
                                    <a href="tel:+{{ $phoneRaw }}"
                                       class="flex flex-col items-center justify-center gap-1 py-2.5 rounded-xl font-bold text-white text-[11px] sm:text-xs transition active:scale-95 shadow-sm"
                                       style="background:#22C55E; min-height:52px;"
                                       title="Gọi điện">
                                        <img class="w-5 h-5 object-contain flex-shrink-0" src="{{ asset('assets/icons/icon_call.png') }}" alt="Call">
                                        <span>Gọi</span>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>
            @endforeach
        </div>
    </section>

    {{-- ══ Before / After Showcase ══ --}}
    <section class="py-12 sm:py-16 md:py-20 border-y" style="background:#F8FAFC; border-color:#E5E7EB;">
        <div class="section-container">
            <div class="text-center flex flex-col items-center mb-10 sm:mb-14">
                <span class="section-badge">Showcase Thực Tế</span>
                <h2 class="section-title mt-3 text-2xl sm:text-3xl" style="color:#0F172A;">
                    {{ __('messages.spa.before_after') }}
                </h2>
                <p class="section-subtitle text-sm sm:text-base">
                    Minh chứng cho chất lượng dịch vụ vượt trội thông qua hình ảnh so sánh thực tế.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">
                {{-- Example 1: Ceramic Coating --}}
                <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-md">
                    <div class="grid grid-cols-2 gap-px bg-gray-200">
                        <div class="relative">
                            <span class="absolute bottom-2 left-2 px-2 py-0.5 rounded bg-black/75 text-[10px] font-bold text-red-400 z-10">BEFORE</span>
                            <img src="https://images.unsplash.com/photo-1563720223185-11003d516935?q=80&w=600&auto=format&fit=crop"
                                 class="w-full object-cover"
                                 style="aspect-ratio:4/3;"
                                 alt="Car before ceramic coating" loading="lazy">
                        </div>
                        <div class="relative">
                            <span class="absolute bottom-2 right-2 px-2 py-0.5 rounded bg-black/75 text-[10px] font-bold text-green-400 z-10">AFTER</span>
                            <img src="https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?q=80&w=600&auto=format&fit=crop"
                                 class="w-full object-cover"
                                 style="aspect-ratio:4/3;"
                                 alt="Car after ceramic coating" loading="lazy">
                        </div>
                    </div>
                    <div class="p-4 sm:p-6">
                        <h4 class="text-sm sm:text-base font-bold mb-1.5" style="color:#0F172A;">Đánh bóng & Phủ Ceramic cao cấp</h4>
                        <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">Khôi phục độ bóng gốc của sơn xe, loại bỏ vết xước và phủ lớp bảo vệ ceramic siêu bóng kháng nước.</p>
                    </div>
                </div>

                {{-- Example 2: Interior --}}
                <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-md">
                    <div class="grid grid-cols-2 gap-px bg-gray-200">
                        <div class="relative">
                            <span class="absolute bottom-2 left-2 px-2 py-0.5 rounded bg-black/75 text-[10px] font-bold text-red-400 z-10">BEFORE</span>
                            <img src="https://images.unsplash.com/photo-1507136566006-cfc505b114fc?q=80&w=600&auto=format&fit=crop"
                                 class="w-full object-cover"
                                 style="aspect-ratio:4/3;"
                                 alt="Dirty car interior" loading="lazy">
                        </div>
                        <div class="relative">
                            <span class="absolute bottom-2 right-2 px-2 py-0.5 rounded bg-black/75 text-[10px] font-bold text-green-400 z-10">AFTER</span>
                            <img src="https://images.unsplash.com/photo-1549399542-7e3f8b79c341?q=80&w=600&auto=format&fit=crop"
                                 class="w-full object-cover"
                                 style="aspect-ratio:4/3;"
                                 alt="Clean car interior" loading="lazy">
                        </div>
                    </div>
                    <div class="p-4 sm:p-6">
                        <h4 class="text-sm sm:text-base font-bold mb-1.5" style="color:#0F172A;">Dọn nội thất chuyên sâu</h4>
                        <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">Làm sạch sâu mọi ngóc ngách, loại bỏ nấm mốc và dưỡng mới các chi tiết nhựa, gỗ, ghế da.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ══ Testimonials ══ --}}
    @if($testimonials->count() > 0)
        <section class="py-12 sm:py-16 md:py-20 bg-white">
            <div class="section-container">
                <div class="text-center flex flex-col items-center mb-10 sm:mb-12">
                    <span class="section-badge">Reviews</span>
                    <h2 class="section-title mt-3 text-2xl sm:text-3xl" style="color:#0F172A;">Khách Hàng Spa Nói Gì?</h2>
                    <p class="section-subtitle text-sm sm:text-base">Đánh giá thực tế từ các chủ xe tại Huế sau khi trải nghiệm dịch vụ.</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6">
                    @foreach($testimonials as $review)
                        <x-testimonial-card :testimonial="$review" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ══ Global CTA ══ --}}
    <x-contact-cta />

</x-app-layout>

