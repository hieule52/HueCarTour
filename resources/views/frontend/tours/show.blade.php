@php
    $locale = app()->getLocale();
    $phone  = \App\Models\Setting::get('phone', env('COMPANY_PHONE', '+84 364 483 597'));
    $zalo   = env('COMPANY_ZALO', '84364483597');
@endphp

<x-app-layout :meta="$meta">
    <!-- Breadcrumbs -->
    <div class="py-2 border-b" style="background:#F8FAFC; border-color:#E5E7EB;">
        <div class="max-w-7xl mx-auto px-4">
            <x-breadcrumb :items="[
                ['name' => __('messages.nav.tours'), 'url' => route($locale === 'vi' ? 'tours.index' : \"{$locale}.tours.index\")],
                ['name' => $tour->getTranslatedName(), 'url' => '']
            ]" />
        </div>
    </div>

    <!-- Tour Main Info -->
    <section class="py-12 bg-white">
        <div class="section-container">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                
                <!-- Left Column: Tour Description, Highlights, Inclusions -->
                <div class="lg:col-span-8 flex flex-col gap-8">
                    <!-- Cover Image -->
                    <div class="relative aspect-[21/9] rounded-2xl overflow-hidden border shadow-sm bg-gray-50" style="border-color:#E5E7EB;">
                        <img src="{{ $tour->getCoverImageUrl() }}" 
                             alt="{{ $tour->getTranslatedName() }}" 
                             class="w-full h-full object-cover">
                    </div>

                    <!-- Intro -->
                    <div>
                        <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold leading-tight" style="color:#0F172A;">
                            {{ $tour->getTranslatedName() }}
                        </h1>
                        <div class="flex flex-wrap items-center gap-4 text-xs font-bold uppercase mt-3.5" style="color:#64748B;">
                            <span>⏱️ {{ __('messages.tour.duration') }}: {{ $tour->duration }}</span>
                            <span>•</span>
                            <span>📍 {{ __('messages.tour.departure') }}: {{ $tour->departure_point }}</span>
                        </div>
                    </div>

                    <!-- Detailed description -->
                    <div class="prose max-w-none text-sm leading-relaxed" style="color:#374151;">
                        <h2 class="text-lg font-bold mb-3" style="color:#0F172A;">Mô tả hành trình / Description</h2>
                        <div class="whitespace-pre-line">{!! $tour->getTranslatedDescription() !!}</div>
                    </div>

                    <!-- Highlights & Inclusions Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <!-- Highlights -->
                        <div class="p-6 rounded-2xl border" style="background:#F8FAFC; border-color:#E5E7EB;">
                            <h3 class="font-bold text-base mb-4 flex items-center gap-2" style="color:#0F172A;">
                                <span>🌟</span>
                                <span>{{ __('messages.tour.highlights') }}</span>
                            </h3>
                            @if(is_array($tour->highlights) && count($tour->highlights) > 0)
                                <ul class="flex flex-col gap-2.5 text-xs sm:text-sm text-gray-700">
                                    @foreach($tour->highlights as $hl)
                                        <li class="flex items-start gap-2.5">
                                            <span class="text-[#FDBA12]">★</span>
                                            <span>{{ $hl }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-xs text-gray-400">Đang cập nhật...</p>
                            @endif
                        </div>

                        <!-- Includes -->
                        <div class="p-6 rounded-2xl border" style="background:#F8FAFC; border-color:#E5E7EB;">
                            <h3 class="font-bold text-base mb-4 flex items-center gap-2" style="color:#0F172A;">
                                <span>✔️</span>
                                <span>{{ __('messages.tour.includes') }}</span>
                            </h3>
                            @if(is_array($tour->includes) && count($tour->includes) > 0)
                                <ul class="flex flex-col gap-2.5 text-xs sm:text-sm text-gray-700">
                                    @foreach($tour->includes as $inc)
                                        <li class="flex items-start gap-2.5">
                                            <span class="text-green-500 font-bold">✓</span>
                                            <span>{{ $inc }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-xs text-gray-400">Đang cập nhật...</p>
                            @endif
                        </div>

                    </div>
                </div>

                <!-- Right Column: Pricing & Quick Booking Call -->
                <div class="lg:col-span-4 flex flex-col gap-6">
                    <div class="p-6 rounded-2xl bg-gradient-to-br from-blue-500/5 to-transparent border flex flex-col gap-6 sticky top-24 shadow-md" style="border-color:#BFDBFE;">
                        
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider block mb-1" style="color:#64748B;">
                                {{ __('messages.vehicle.price_from') }}
                            </span>
                            <div class="flex items-baseline gap-2">
                                <span class="text-3xl font-black" style="color:#0B5ED7;" x-data x-text="$store.currency.convert({{ $tour->price_from }})">
                                    {{ number_format($tour->price_from) }} ₫
                                </span>
                                <span class="text-xs font-semibold" style="color:#64748B;">/ khách</span>
                            </div>
                            <span class="text-[10px] block mt-1" style="color:#94A3B8;">
                                * Giá tham khảo đổi theo loại xe và số lượng khách thực tế.
                            </span>
                        </div>

                        <!-- CTA Book -->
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
                            <button @click="$store.contactModal.open('Đặt Tour: {{ $tour->name }}')"
                                    class="btn-gold w-full py-3.5 font-bold">
                                📋 Tư Vấn Lộ Trình Tour
                            </button>
                        </div>

                        <!-- Trust notices -->
                        <div class="border-t pt-4 text-xs flex flex-col gap-2.5" style="border-color:#E5E7EB; color:#64748B;">
                            <div class="flex items-center gap-2">
                                <span>🛡️</span>
                                <span>Miễn phí huỷ trước 24h</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span>👨‍✈️</span>
                                <span>Lái xe thân thiện, hỗ trợ nhiệt tình</span>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Related Tours -->
    @if($related->count() > 0)
        <section class="py-16 border-t bg-gray-50" style="border-color:#E5E7EB;">
            <div class="section-container">
                <h2 class="text-xl sm:text-2xl font-bold mb-8 flex items-center gap-2" style="color:#0F172A;">
                    <span>🗺️</span>
                    <span>{{ __('messages.tour.related') }}</span>
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    @foreach($related as $relTour)
                        <x-tour-card :tour="$relTour" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-app-layout>
