@props(['tour'])

@php
    $locale = app()->getLocale();
    $showRoute = route($locale === 'vi' ? 'tours.show' : "{$locale}.tours.show", ['tour' => $tour->slug]);
@endphp

<div class="card group flex flex-col h-full bg-white border border-gray-200 rounded-2xl overflow-hidden hover:border-[#0B5ED7] transition-all duration-300 shadow-md">
    <!-- Image -->
    <div class="relative aspect-[16/10] overflow-hidden bg-gray-100">
        @if($tour->is_featured)
            <span class="absolute top-4 left-4 z-10 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-widest bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-sm border border-blue-500/20">
                Best Seller
            </span>
        @endif
        <img src="{{ $tour->getCoverImageUrl() }}"
             alt="{{ $tour->getTranslatedName() }}"
             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
             loading="lazy">
    </div>

    <!-- Body -->
    <div class="p-5 flex flex-col flex-1 gap-3">
        <div>
            <!-- Duration & Departure -->
            <div class="flex items-center gap-3 text-xs text-gray-500 font-semibold mb-1">
                <span>⏱️ {{ $tour->duration }}</span>
                <span>•</span>
                <span>📍 {{ $tour->departure_point }}</span>
            </div>
            <!-- Title -->
            <h3 class="text-base font-extrabold text-[#0F172A] group-hover:text-[#0B5ED7] transition-colors line-clamp-2 leading-tight">
                {{ $tour->getTranslatedName() }}
            </h3>
        </div>

        <!-- Description Snippet -->
        <p class="text-xs text-gray-600 line-clamp-2 leading-relaxed flex-1">
            {{ strip_tags($tour->getTranslatedDescription()) }}
        </p>

        <!-- Price Block — 3 seat types -->
        <div class="mt-auto pt-3 border-t border-gray-100">
            <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400 mb-2">
                💰 Giá tham khảo
            </p>
            <div class="grid grid-cols-3 gap-1.5 mb-3">
                <!-- 4 seats -->
                <div class="rounded-xl px-2 py-2 text-center" style="background:#EAF4FF;">
                    <div class="text-[9px] font-bold uppercase tracking-wide mb-0.5" style="color:#64748B;">4 chỗ</div>
                    <div class="text-xs font-black" style="color:#0B5ED7;">
                        @if($tour->price_4_seats)
                            {{ number_format($tour->price_4_seats / 1000) }}k
                        @elseif($tour->price_from)
                            {{ number_format($tour->price_from / 1000) }}k
                        @else
                            —
                        @endif
                    </div>
                </div>
                <!-- 7 seats -->
                <div class="rounded-xl px-2 py-2 text-center" style="background:#FFF7ED;">
                    <div class="text-[9px] font-bold uppercase tracking-wide mb-0.5" style="color:#64748B;">7 chỗ</div>
                    <div class="text-xs font-black" style="color:#F97316;">
                        @if($tour->price_7_seats)
                            {{ number_format($tour->price_7_seats / 1000) }}k
                        @else
                            —
                        @endif
                    </div>
                </div>
                <!-- 16 seats -->
                <div class="rounded-xl px-2 py-2 text-center" style="background:#F0FDF4;">
                    <div class="text-[9px] font-bold uppercase tracking-wide mb-0.5" style="color:#64748B;">16 chỗ</div>
                    <div class="text-xs font-black" style="color:#22C55E;">
                        @if($tour->price_16_seats)
                            {{ number_format($tour->price_16_seats / 1000) }}k
                        @else
                            —
                        @endif
                    </div>
                </div>
            </div>
            <p class="text-[9px] text-gray-400 italic leading-snug mb-3">
                * Giá có thể thay đổi theo lịch trình và thời điểm liên hệ.
            </p>
            <a href="{{ $showRoute }}"
               class="block w-full text-center btn-outline !px-4 !py-2.5 !text-xs !rounded-xl">
                {{ __('messages.buttons.view_details') }}
            </a>
        </div>
    </div>
</div>
