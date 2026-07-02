@php
    $phone  = \App\Models\Setting::get('phone',  env('COMPANY_PHONE', '+84 364 483 597'));
    $phone2 = \App\Models\Setting::get('phone2', env('COMPANY_PHONE2', '+84 566 075 075'));
    $zalo   = env('COMPANY_ZALO', '84364483597');
    $locale = app()->getLocale();
    $mapsEmbed = \App\Models\Setting::get('maps_embed', env('COMPANY_MAPS_EMBED', ''));
@endphp

<x-app-layout :meta="$meta">

{{-- ════════════════════════════════════════════════════════
     1. HERO SECTION — Full-screen Video Background
════════════════════════════════════════════════════════ --}}
<section class="relative min-h-[calc(100vh-72px)] sm:min-h-[100svh] flex items-center justify-center overflow-hidden"
         style="background: linear-gradient(rgba(15, 23, 42, 0.55), rgba(15, 23, 42, 0.65)), url('{{ asset('assets/images/background.png') }}') no-repeat center center / cover;">

    {{-- Hero Content --}}
    <div class="section-container relative z-10 text-center flex flex-col items-center px-4 pt-12 pb-36 md:pt-16 md:pb-24">

        {{-- Badge --}}
        <div class="hero-badge mb-5 opacity-0 inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider"
             style="background: rgba(255, 255, 255, 0.15); color: #FFFFFF; border: 1px solid rgba(255, 255, 255, 0.25); backdrop-filter: blur(8px);">
            <span>•</span>
            <span>Thuê xe riêng có lái tại Huế</span>
        </div>

        {{-- H1 --}}
        <h1 class="hero-title opacity-0 text-[clamp(32px,9vw,44px)] md:text-6xl lg:text-7xl font-extrabold leading-[1.08] md:leading-tight max-w-4xl"
            style="color:#FFFFFF; text-shadow:0 2px 20px rgba(0,0,0,0.4); font-family:'Be Vietnam Pro','Inter','Noto Sans',sans-serif;">
            {!! nl2br(e(__('messages.home.hero_title'))) !!}
        </h1>

        {{-- Subtitle --}}
        <p class="hero-subtitle opacity-0 mt-5 text-sm md:text-base lg:text-lg max-w-2xl w-full leading-[1.6]"
           style="color:rgba(255,255,255,0.85); text-shadow:0 1px 8px rgba(0,0,0,0.35);">
            {{ __('messages.home.hero_subtitle') }}
        </p>

        {{-- CTA Buttons --}}
        <div class="hero-cta opacity-0 flex flex-wrap justify-center items-center gap-4 mt-8">
            {{-- Xem Tour --}}
            <a href="{{ route($locale === 'vi' ? 'tours.index' : "$locale.tours.index") }}"
               class="btn-gold !px-8 !py-4 rounded-2xl font-bold transition-all hover:scale-105 active:scale-95 min-h-[52px]">
                🧭 {{ __('messages.buttons.view_all') }}
            </a>

            {{-- Hotline Call --}}
            <a href="tel:+84364483597"
               class="btn-outline !border-white/40 hover:!border-white !px-8 !py-4 rounded-2xl font-bold text-white transition-all hover:scale-105 active:scale-95 min-h-[52px] flex items-center gap-2">
                <img class="w-6 h-6 object-contain flex-shrink-0" src="{{ asset('assets/icons/icon_call.png') }}" alt="Call"> 0364 483 597
            </a>
        </div>

        {{-- Social Proof / Trust Line --}}
        <p class="hero-trust opacity-0 text-white/70 text-xs sm:text-sm font-semibold tracking-wide mt-5">
            Được 2.000+ khách du lịch tin tưởng
        </p>
    </div>

    {{-- Quick Quote Bar — overlapping bottom of hero --}}
    <div class="absolute bottom-0 left-0 right-0 z-20 px-4 pb-4 md:pb-6">
        <div class="max-w-5xl mx-auto">
            <x-quick-quote />
        </div>
    </div>

    {{-- Scroll indicator --}}
    <div class="hero-scroll scroll-indicator opacity-0 hidden sm:flex" aria-hidden="true">
        <span class="font-semibold uppercase tracking-wider" style="font-size:10px;">Khám Phá</span>
        <div class="scroll-mouse"><div class="scroll-dot"></div></div>
    </div>
</section>


{{-- ════════════════════════════════════════════════════════
     2. STATS BAR
════════════════════════════════════════════════════════ --}}
<section class="py-12 border-y" style="background:#fff; border-color:#E5E7EB;">
    <div class="section-container">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="stat-card" data-aos="fade-up">
                <span class="text-4xl sm:text-5xl font-extrabold" style="color:#0B5ED7;">
                    <span data-counter="10">0</span>+
                </span>
                <span class="text-xs font-bold uppercase tracking-wider mt-2" style="color:#64748B;">{{ __('messages.home.experience_years') }}</span>
            </div>
            <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
                <span class="text-4xl sm:text-5xl font-extrabold" style="color:#22C55E;">
                    <span data-counter="15000">0</span>+
                </span>
                <span class="text-xs font-bold uppercase tracking-wider mt-2" style="color:#64748B;">{{ __('messages.home.trips_completed') }}</span>
            </div>
            <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
                <span class="text-4xl sm:text-5xl font-extrabold" style="color:#FDBA12;">
                    <span data-counter="99">0</span>%
                </span>
                <span class="text-xs font-bold uppercase tracking-wider mt-2" style="color:#64748B;">{{ __('messages.home.happy_customers') }}</span>
            </div>
        </div>
    </div>
</section>


{{-- ════════════════════════════════════════════════════════
     3. VEHICLE FLEET
════════════════════════════════════════════════════════ --}}
<section class="py-20" style="background:#F8FAFC;">
    <div class="section-container">
        <div class="flex flex-col md:flex-row items-start md:items-end justify-between mb-12 gap-4">
            <div>
                <span class="section-badge">{{ __('messages.nav.vehicles') }}</span>
                <h2 class="section-title mt-3">{{ __('messages.vehicle.title') }}</h2>
                <p class="section-subtitle">{{ __('messages.vehicle.subtitle') }}</p>
            </div>
            <a href="{{ route($locale === 'vi' ? 'vehicles.index' : "$locale.vehicles.index") }}"
               class="btn-outline !px-5 !py-2.5 !text-sm !rounded-xl flex-shrink-0">
                {{ __('messages.buttons.view_all') }} →
            </a>
        </div>

        {{-- Fleet Grid (3 real vehicles) --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
            @foreach($featuredVehicles as $vehicle)
            <div data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <x-vehicle-card :vehicle="$vehicle" />
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ════════════════════════════════════════════════════════
     4. POPULAR ROUTES
════════════════════════════════════════════════════════ --}}
<section class="py-20" style="background:#EAF4FF;">
    <div class="section-container">
        <div class="text-center flex flex-col items-center mb-12">
            <span class="section-badge">{{ __('messages.route.title') }}</span>
            <h2 class="section-title mt-3">{{ __('messages.route.title') }}</h2>
            <p class="section-subtitle">{{ __('messages.route.subtitle') }}</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($popularRoutes as $route)
            @php
                $routeUrl = route($locale === 'vi' ? 'routes.show' : "$locale.routes.show", $route->slug);
                $minPrice = collect($route->vehicle_prices ?? [])->min('price') ?? 0;
            @endphp
            <a href="{{ $routeUrl }}"
               class="card p-6 flex flex-col group hover:border-[#0B5ED7]"
               data-aos="fade-up"
               data-aos-delay="{{ $loop->index * 50 }}">

                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2">
                        <span class="w-8 h-8 rounded-xl flex items-center justify-center text-sm"
                              style="background:#EAF4FF;">🗺️</span>
                        <div class="flex items-center gap-1 text-xs font-bold" style="color:#64748B;">
                            <span>{{ $route->distance_km }} km</span>
                            <span style="color:#E5E7EB;">•</span>
                            <span>{{ $route->duration_hours }}h</span>
                        </div>
                    </div>
                    <span class="text-[#0B5ED7] text-sm group-hover:translate-x-1 transition-transform">→</span>
                </div>

                <h3 class="font-extrabold text-base group-hover:text-[#0B5ED7] transition-colors mb-2" style="color:#0F172A;">
                    {{ $route->getTranslatedName() }}
                </h3>
                <p class="text-xs leading-relaxed line-clamp-2 flex-1" style="color:#64748B;">
                    {{ Str::limit(strip_tags($route->getTranslatedDescription()), 90) }}
                </p>

                <div class="flex items-center justify-between pt-4 mt-4 border-t" style="border-color:#E5E7EB;">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider" style="color:#94A3B8;">Từ</span>
                        <div class="text-sm font-black" style="color:#0B5ED7;"
                             x-data x-text="$store.currency.convert({{ $minPrice }})">
                            {{ number_format($minPrice) }} ₫
                        </div>
                    </div>
                    <span class="text-xs font-bold px-3 py-1.5 rounded-xl" style="background:#EAF4FF; color:#0B5ED7;">
                        Xem tuyến
                    </span>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>


{{-- ════════════════════════════════════════════════════════
     5. WHY CHOOSE HUECARTOUR
════════════════════════════════════════════════════════ --}}
<section class="py-20" style="background:#fff;">
    <div class="section-container">
        <div class="text-center flex flex-col items-center mb-16">
            <span class="section-badge">{{ __('messages.home.why_title') }}</span>
            <h2 class="section-title mt-3">{{ __('messages.home.why_title') }}</h2>
            <p class="section-subtitle">{{ __('messages.home.why_subtitle') }}</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach([
                ['👨‍✈️', '#EAF4FF', '#0B5ED7', __('messages.home.why_features.drivers'),     'Đội ngũ lái xe thân thiện, giàu kinh nghiệm, tác phong chuyên nghiệp, am hiểu mọi cung đường và luôn đúng giờ.'],
                ['⚡',   '#FFF7ED', '#F97316', 'Xe điện sạch - Không ô nhiễm',                 'VinFast VF5 và Limo Green 100% điện – không tiếng ồn, không khí thải, mang lại trải nghiệm di chuyển xanh và yên bình.'],
                ['💰',   '#F0FDF4', '#22C55E', __('messages.home.why_features.prices'),       'Giá trọn gói đã bao gồm phí cầu đường, nhiên liệu. Báo giá minh bạch, không phụ phí ẩn, cam kết trước khi lên xe.'],
                ['💬',   '#EDE9FE', '#7C3AED', __('messages.home.why_features.support'),     'Tổng đài 24/7 qua Zalo và điện thoại. Phản hồi trong 5 phút, hỗ trợ đổi lộ trình và xử lý sự cố tức thì.'],
                ['🛡️',  '#FFF1F2', '#E11D48', __('messages.home.why_features.safety'),      'GPS định vị theo thời gian thực, xe đời mới đầy đủ thiết bị an toàn và bảo hiểm hành khách toàn diện.'],
                ['🔄',   '#F0F9FF', '#0369A1', __('messages.home.why_features.flexibility'), 'Tự do quyết định giờ xuất phát, điểm dừng chân, lộ trình. Không giới hạn điểm đến trong cự ly thỏa thuận.'],
            ] as [$icon, $bg, $color, $title, $desc])
            <div class="card p-6 flex gap-4" data-aos="fade-up">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-2xl flex-shrink-0"
                     style="background:{{ $bg }};">
                    {{ $icon }}
                </div>
                <div>
                    <h3 class="font-bold text-base mb-2" style="color:#0F172A;">{{ $title }}</h3>
                    <p class="text-xs leading-relaxed" style="color:#64748B;">{{ $desc }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ════════════════════════════════════════════════════════
     5.5 QUY TRÌNH 4 BƯỚC
════════════════════════════════════════════════════════ --}}
<section class="py-20" style="background:#F8FAFC;">
    <div class="section-container">
        <div class="text-center flex flex-col items-center mb-14">
            <span class="section-badge">Quy trình</span>
            <h2 class="section-title mt-3">4 Bước Đơn Giản</h2>
            <p class="section-subtitle">Đặt xe nhanh chóng, không rườm rà, không phụ phí ẩn.</p>
        </div>

        {{-- Steps Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 relative">

            {{-- Connecting line — desktop only --}}
            <div class="hidden lg:block absolute top-10 left-[12.5%] right-[12.5%] h-0.5 z-0"
                 style="background: linear-gradient(90deg, #FDBA12, #FDD84A, #FDBA12); opacity:0.4;"></div>

            @foreach([
                ['step' => '1', 'icon' => '🚗', 'title' => 'Chọn Loại Xe',      'desc' => 'Chọn xe 4, 7 hoặc 16 chỗ phù hợp với nhóm của bạn.'],
                ['step' => '2', 'icon' => '💬', 'title' => 'Nhận Báo Giá',      'desc' => 'Tài xế liên hệ qua Zalo/WhatsApp trong 5–10 phút.'],
                ['step' => '3', 'icon' => '✅', 'title' => 'Xác Nhận & Thư Giãn', 'desc' => 'Chốt lịch trình, tài xế đón đúng giờ tận nơi.'],
                ['step' => '4', 'icon' => '🌟', 'title' => 'Tận Hưởng Chuyến Đi', 'desc' => 'Thanh toán trực tiếp cho tài xế sau chuyến đi.'],
            ] as $step)
            <div class="relative z-10 flex flex-col items-center text-center" data-aos="fade-up" data-aos-delay="{{ ($loop->index) * 100 }}">

                {{-- Step Number + Icon --}}
                <div class="relative mb-5">
                    {{-- Number badge --}}
                    <span class="absolute -top-2 -right-2 w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-black text-gray-900 z-10"
                          style="background:#FDBA12; box-shadow:0 2px 8px rgba(253,186,18,0.40);">
                        {{ $step['step'] }}
                    </span>
                    {{-- Icon circle --}}
                    <div class="w-20 h-20 rounded-2xl flex items-center justify-center text-4xl shadow-lg border"
                         style="background:#fff; border-color:#E5E7EB; box-shadow:0 4px 20px rgba(11,94,215,0.08);">
                        {{ $step['icon'] }}
                    </div>
                </div>

                {{-- Content --}}
                <div class="bg-white rounded-2xl p-5 w-full border shadow-sm" style="border-color:#E5E7EB;">
                    <h3 class="text-base font-extrabold mb-2" style="color:#0F172A;">{{ $step['title'] }}</h3>
                    <p class="text-xs leading-relaxed" style="color:#64748B;">{{ $step['desc'] }}</p>
                </div>

                {{-- Mobile arrow (not on last) --}}
                @if(!$loop->last)
                <div class="lg:hidden mt-3 text-2xl" style="color:#FDBA12;">↓</div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ════════════════════════════════════════════════════════
     6. TOURS
════════════════════════════════════════════════════════ --}}
<section class="py-20" style="background:#F8FAFC;">
    <div class="section-container">
        <div class="flex flex-col md:flex-row items-start md:items-end justify-between mb-12 gap-4">
            <div>
                <span class="section-badge">{{ __('messages.nav.tours') }}</span>
                <h2 class="section-title mt-3">{{ __('messages.tour.title') }}</h2>
                <p class="section-subtitle">{{ __('messages.tour.subtitle') }}</p>
            </div>
            <a href="{{ route($locale === 'vi' ? 'tours.index' : "$locale.tours.index") }}"
               class="btn-outline !px-5 !py-2.5 !text-sm !rounded-xl flex-shrink-0">
                {{ __('messages.buttons.view_all') }} →
            </a>
        </div>

        {{-- Tours Swiper --}}
        <div class="swiper swiper-tours overflow-visible pb-12">
            <div class="swiper-wrapper">
                @foreach($featuredTours as $tour)
                <div class="swiper-slide h-auto">
                    <x-tour-card :tour="$tour" />
                </div>
                @endforeach
            </div>
            <div class="swiper-tours-pagination flex justify-center gap-2 mt-4"></div>
        </div>
    </div>
</section>


{{-- ════════════════════════════════════════════════════════
     7. CUSTOMER REVIEWS
════════════════════════════════════════════════════════ --}}
<section class="py-20 border-y" style="background:#fff; border-color:#E5E7EB;">
    <div class="section-container">
        <div class="text-center flex flex-col items-center mb-12">
            <span class="section-badge">Đánh Giá</span>
            <h2 class="section-title mt-3">Khách Hàng Nói Gì?</h2>
            <p class="section-subtitle">Hàng ngàn phản hồi tích cực từ du khách trong nước và quốc tế.</p>
        </div>

        <div class="swiper swiper-testimonials overflow-visible pb-12">
            <div class="swiper-wrapper">
                @foreach($testimonials as $t)
                <div class="swiper-slide h-auto">
                    <x-testimonial-card :testimonial="$t" />
                </div>
                @endforeach
            </div>
            <div class="swiper-testimonials-pagination flex justify-center gap-2 mt-4"></div>
        </div>
    </div>
</section>


{{-- ════════════════════════════════════════════════════════
     9. FAQ
════════════════════════════════════════════════════════ --}}
<section class="py-20 border-y" style="background:#fff; border-color:#E5E7EB;"
         x-data="{ activeFaq: null }">
    <div class="section-container max-w-4xl">
        <div class="text-center flex flex-col items-center mb-12">
            <span class="section-badge">FAQ</span>
            <h2 class="section-title mt-3">Câu Hỏi Thường Gặp</h2>
            <p class="section-subtitle">Giải đáp thắc mắc phổ biến trước khi thuê xe tại HueCarTour.</p>
        </div>

        <div class="flex flex-col gap-3">
            @foreach($faqs as $faq)
            <div class="faq-item" :class="activeFaq === {{ $faq->id }} ? 'active' : ''">
                <button class="faq-btn"
                        @click="activeFaq === {{ $faq->id }} ? activeFaq = null : activeFaq = {{ $faq->id }}">
                    <span>{{ $faq->getTranslatedQuestion() }}</span>
                    <span x-text="activeFaq === {{ $faq->id }} ? '−' : '+'"
                          class="text-xl font-bold flex-shrink-0 ml-3"
                          style="color:#0B5ED7;"></span>
                </button>
                <div x-show="activeFaq === {{ $faq->id }}" x-transition x-cloak class="faq-answer">
                    {!! $faq->getTranslatedAnswer() !!}
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ════════════════════════════════════════════════════════
     10. GOOGLE MAPS
════════════════════════════════════════════════════════ --}}
@if($mapsEmbed)
<div class="relative border-y" style="height:360px; border-color:#E5E7EB;">
    <iframe src="{{ $mapsEmbed }}"
            class="w-full h-full border-0"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            title="HueCarTour – 147 Phùng Quán, phường Thanh Thủy, TP Huế">
    </iframe>
    {{-- Address overlay --}}
    <div class="absolute top-4 left-4 z-10 glass-card px-4 py-3 max-w-xs">
        <p class="text-xs font-bold" style="color:#0F172A;">📍 HueCarTour / Tiến Quốc Auto Spa</p>
        <p class="text-xs mt-0.5" style="color:#64748B;">147 Phùng Quán, phường Thanh Thủy, TP Huế</p>
        <a href="{{ env('COMPANY_MAPS_URL') }}" target="_blank"
           class="inline-flex items-center gap-1 text-xs font-bold mt-2 transition" style="color:#0B5ED7;">
            Chỉ đường →
        </a>
    </div>
</div>
@endif


{{-- ════════════════════════════════════════════════════════
     11. CONTACT CTA
════════════════════════════════════════════════════════ --}}
<x-contact-cta />

</x-app-layout>
