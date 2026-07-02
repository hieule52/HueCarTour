@php
    $breadcrumbItems = array_map(fn($item) => [
        'name' => $item['name'],
        'url' => $item['item'] ?? '',
    ], $breadcrumbs['itemListElement'] ?? []);
    $locale = app()->getLocale();
    $phone = \App\Models\Setting::get('phone', env('COMPANY_PHONE', '+84 364 483 597'));
    $zalo = env('COMPANY_ZALO', '84364483597');
@endphp

<x-app-layout :meta="$meta">
    <!-- Breadcrumbs -->
    <div class="py-2 border-b" style="background:#F8FAFC; border-color:#E5E7EB;">
        <x-breadcrumb :items="$breadcrumbItems" />
    </div>

    <!-- Main Detail Section -->
    <section class="py-12 bg-white">
        <div class="section-container">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                
                <!-- Left Column: Image Gallery Slider -->
                <div class="lg:col-span-7 flex flex-col gap-4">
                    <div class="swiper swiper-vehicle-main rounded-2xl overflow-hidden border shadow-md relative" style="border-color:#E5E7EB; background:#F8FAFC;">
                        <div class="swiper-wrapper">
                            <!-- Main Slide (Cover) -->
                            <div class="swiper-slide aspect-[16/10] bg-gray-50">
                                <div class="swiper-zoom-container w-full h-full">
                                    <img src="{{ $vehicle->getCoverImageUrl() }}" alt="{{ $vehicle->getTranslatedName() }}" class="w-full h-full object-cover">
                                </div>
                            </div>
                            <!-- Gallery Slides -->
                            @foreach($vehicle->images as $img)
                                <div class="swiper-slide aspect-[16/10] bg-gray-50">
                                    <div class="swiper-zoom-container w-full h-full">
                                        <img src="{{ asset('storage/' . $img->image_path) }}" alt="{{ $vehicle->getTranslatedName() }}" class="w-full h-full object-cover">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- Navigation Buttons -->
                        <button class="swiper-vehicle-prev absolute left-4 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-white/80 border text-gray-700 flex items-center justify-center text-xl hover:bg-white transition-all select-none shadow" style="border-color:#E5E7EB;">
                            &#8249;
                        </button>
                        <button class="swiper-vehicle-next absolute right-4 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-white/80 border text-gray-700 flex items-center justify-center text-xl hover:bg-white transition-all select-none shadow" style="border-color:#E5E7EB;">
                            &#8250;
                        </button>
                    </div>

                    <!-- Thumbs Slider -->
                    @if($vehicle->images->count() > 0)
                        <div class="swiper swiper-vehicle-thumbs select-none">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide cursor-pointer aspect-[4/3] rounded-xl overflow-hidden border opacity-60 hover:opacity-100 transition-all duration-200" style="border-color:#E5E7EB;">
                                    <img src="{{ $vehicle->getCoverImageUrl() }}" class="w-full h-full object-cover">
                                </div>
                                @foreach($vehicle->images as $img)
                                    <div class="swiper-slide cursor-pointer aspect-[4/3] rounded-xl overflow-hidden border opacity-60 hover:opacity-100 transition-all duration-200" style="border-color:#E5E7EB;">
                                        <img src="{{ asset('storage/' . $img->image_path) }}" class="w-full h-full object-cover">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Right Column: Specs & Booking Details -->
                <div class="lg:col-span-5 flex flex-col gap-6">
                    <div>
                        <span class="section-badge">
                            {{ $vehicle->category?->getTranslatedName() }}
                        </span>
                        <h1 class="text-3xl font-extrabold mt-3" style="color:#0F172A;">{{ $vehicle->getTranslatedName() }}</h1>
                        <p class="text-xs font-bold uppercase mt-1.5" style="color:#64748B;">Hãng xe: {{ $vehicle->brand ?? 'Premium' }} • Model: {{ $vehicle->model ?? 'Đời mới' }}</p>
                    </div>

                    <!-- Specifications Table -->
                    <div class="grid grid-cols-2 gap-4 p-4 rounded-xl text-sm border bg-[#F8FAFC]" style="border-color:#E5E7EB;">
                        <div class="flex flex-col gap-1">
                            <span class="text-xs font-bold uppercase" style="color:#64748B;">Số ghế ngồi</span>
                            <span class="font-extrabold text-base text-gray-800">👥 {{ $vehicle->seat_capacity }} chỗ</span>
                        </div>
                        <div class="flex flex-col gap-1">
                            <span class="text-xs font-bold uppercase" style="color:#64748B;">Sức chứa hành lý</span>
                            <span class="font-extrabold text-base text-gray-800">💼 {{ $vehicle->luggage_capacity ?? 2 }} vali</span>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="text-sm leading-relaxed" style="color:#374151;">
                        <h3 class="font-bold text-base mb-2" style="color:#0F172A;">{{ __('messages.vehicle.specs') }}</h3>
                        <p class="whitespace-pre-line">{{ $vehicle->getTranslatedDescription() }}</p>
                    </div>

                    <!-- Features Tags -->
                    @php
                        $features = $vehicle->getTranslatedFeatures();
                    @endphp
                    @if(count($features) > 0)
                        <div>
                            <h3 class="font-bold text-sm mb-3" style="color:#0F172A;">{{ __('messages.vehicle.features') }}</h3>
                            <div class="flex flex-wrap gap-2">
                                @foreach($features as $feat)
                                    <span class="px-3 py-1.5 rounded-lg border text-xs font-medium" style="background:#F8FAFC; color:#475569; border-color:#E5E7EB;">
                                        ✨ {{ $feat }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Price Reference -->
                    <div class="p-6 rounded-2xl bg-gradient-to-br from-blue-500/5 to-transparent border flex flex-col gap-4" style="border-color:#BFDBFE;">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider block mb-1" style="color:#64748B;">
                                {{ __('messages.vehicle.price_from') }}
                            </span>
                            <div class="flex items-baseline gap-2">
                                <span class="text-3xl font-black" style="color:#0B5ED7;" x-data x-text="$store.currency.convert({{ $vehicle->price_from }})">
                                    {{ number_format($vehicle->price_from) }} ₫
                                </span>
                                <span class="text-xs font-semibold" style="color:#64748B;">/ ngày</span>
                            </div>
                            <span class="text-[10px] block mt-1" style="color:#94A3B8;">
                                * {{ __('messages.vehicle.reference_price') }}
                            </span>
                        </div>

                        <!-- Direct buttons -->
                        <div class="flex flex-col gap-2">
                            <a href="tel:{{ str_replace(' ', '', $phone) }}" 
                               class="btn-call w-full text-center py-3.5 font-bold flex items-center justify-center gap-2">
                                <img class="w-5 h-5 object-contain flex-shrink-0" src="{{ asset('assets/icons/icon_call.png') }}" alt="Call">
                                <span>{{ __('messages.buttons.call_now') }}</span>
                            </a>
                            <a href="https://zalo.me/{{ str_replace(['+', ' '], '', $zalo) }}" 
                               target="_blank"
                               class="btn-zalo w-full text-center py-3.5 font-bold flex items-center justify-center gap-2">
                                <img class="w-5 h-5 object-contain flex-shrink-0 rounded bg-white p-0.5" src="{{ asset('assets/icons/iconzalo.png') }}" alt="Zalo">
                                <span>Đặt qua Zalo</span>
                            </a>
                            <button @click="$store.contactModal.open('Đặt xe {{ $vehicle->name }}')"
                                    class="btn-gold w-full py-3.5 font-bold">
                                📋 Gửi Yêu Cầu Báo Giá
                            </button>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- Related Vehicles -->
    @if($related->count() > 0)
        <section class="py-16 border-t" style="background:#F8FAFC; border-color:#E5E7EB;">
            <div class="section-container">
                <h2 class="text-xl sm:text-2xl font-bold mb-8 flex items-center gap-2" style="color:#0F172A;">
                    <span>🚗</span>
                    <span>{{ __('messages.vehicle.related') }}</span>
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    @foreach($related as $relVehicle)
                        <x-vehicle-card :vehicle="$relVehicle" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-app-layout>
