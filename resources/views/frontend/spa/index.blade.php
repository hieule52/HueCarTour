@php
    $locale    = app()->getLocale();
    $phone     = \App\Models\Setting::get('phone', env('COMPANY_PHONE', '+84 364 483 597'));
    $phoneRaw  = str_replace(['+', ' '], '', $phone);
    $zalo      = env('COMPANY_ZALO', '84364483597');
    $messenger = env('COMPANY_MESSENGER', 'https://m.me/HueCarTour');
    $mapsUrl   = env('COMPANY_MAPS_URL', 'https://www.google.com/maps/search/?api=1&query=147+Ph%C3%B9ng+Qu%C3%A1n+Thanh+Th%E1%BB%A7y+Hu%E1%BA%BF');
@endphp

<x-app-layout :meta="$meta">

    {{-- ══ Hero Section - Mobile First ══ --}}
    <section class="relative overflow-hidden" style="background:linear-gradient(160deg,#EAF4FF 0%,#F8FAFC 50%,#EFF6FF 100%); min-height:50vh;">

        {{-- Decorative blobs --}}
        <div class="absolute top-0 right-0 w-64 h-64 rounded-full opacity-20 pointer-events-none"
             style="background:radial-gradient(circle,#60A5FA,transparent); transform:translate(30%,-30%);"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 rounded-full opacity-15 pointer-events-none"
             style="background:radial-gradient(circle,#FDBA12,transparent); transform:translate(-30%,30%);"></div>

        <div class="section-container relative z-10 py-12 sm:py-16 md:py-20">
            <div class="max-w-2xl mx-auto text-center">

                {{-- Brand badge --}}
                <span class="section-badge mb-4">
                    ✨ Tiến Quốc Auto Spa
                </span>

                {{-- Title --}}
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-black tracking-tight mb-4 mt-3" style="color:#0F172A; line-height:1.2;">
                    {{ __('messages.spa.title') }}
                </h1>

                {{-- Subtitle --}}
                <p class="text-sm sm:text-base leading-relaxed mb-3" style="color:#64748B; max-width:28rem; margin-left:auto; margin-right:auto;">
                    {{ __('messages.spa.subtitle') }}
                </p>

                {{-- Address --}}
                <a href="{{ $mapsUrl }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold mb-8 hover:underline"
                   style="color:#0B5ED7;">
                    📍 147 Phùng Quán, phường Thanh Thủy, TP Huế
                </a>

                {{-- Hero CTA Buttons --}}
                <div class="flex flex-wrap justify-center gap-3 mt-2">
                    <a href="tel:+{{ $phoneRaw }}"
                       class="flex items-center gap-2 px-5 py-3 rounded-2xl font-bold text-white shadow-lg transition hover:scale-105 active:scale-95"
                       style="background:linear-gradient(135deg,#22C55E,#34D978); min-height:48px;">
                        <img class="w-5 h-5 object-contain flex-shrink-0" src="{{ asset('assets/icons/icon_call.png') }}" alt="Call"> <span>Gọi ngay</span>
                    </a>
                    <a href="https://zalo.me/{{ $zalo }}" target="_blank" rel="noopener"
                       class="flex items-center gap-2 px-5 py-3 rounded-2xl font-bold text-white shadow-lg transition hover:scale-105 active:scale-95"
                       style="background:linear-gradient(135deg,#0068FF,#1A7FFF); min-height:48px;">
                        <img class="w-5 h-5 object-contain flex-shrink-0 rounded bg-white p-0.5" src="{{ asset('assets/icons/iconzalo.png') }}" alt="Zalo"> <span>Nhắn Zalo</span>
                    </a>
                    <a href="{{ $messenger }}" target="_blank" rel="noopener"
                       class="flex items-center gap-2 px-5 py-3 rounded-2xl font-bold text-white shadow-lg transition hover:scale-105 active:scale-95"
                       style="background:linear-gradient(135deg,#0084FF,#A44CC4); min-height:48px;">
                        <img class="w-5 h-5 object-contain flex-shrink-0 rounded bg-white p-0.5" src="{{ asset('assets/icons/icon_messenger.png') }}" alt="Messenger"> <span>Messenger</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ══ Services Section - Mobile First ══ --}}
    <section class="py-10 sm:py-14 md:py-16 bg-white">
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

