@props(['vehicle'])
@php
    $locale    = app()->getLocale();
    $zalo      = env('COMPANY_ZALO', '84364483597');
    $messenger = env('COMPANY_MESSENGER', 'https://m.me/HueCarTour');
    $phone     = \App\Models\Setting::get('phone', env('COMPANY_PHONE', '+84 364 483 597'));
    $whatsapp  = env('COMPANY_WHATSAPP', '84364483597');
    $phoneRaw  = str_replace(['+', ' '], '', $phone);
    $detailUrl = route($locale === 'vi' ? 'vehicles.show' : "$locale.vehicles.show", $vehicle->slug);
@endphp

<div class="card overflow-hidden group h-full flex flex-col relative">

    {{-- Featured Badge --}}
    @if($vehicle->is_featured)
    <div class="absolute top-3 left-1/2 -translate-x-1/2 z-20">
        <span class="px-3 py-1 rounded-full text-[11px] font-black text-white shadow-lg"
              style="background:linear-gradient(135deg,#F59E0B,#FDBA12); box-shadow:0 2px 12px rgba(245,158,11,0.5);">
            ⭐ Phổ biến
        </span>
    </div>
    @endif

    {{-- Cover Image --}}
    <div class="relative overflow-hidden" style="aspect-ratio:16/10; background:#EAF4FF;">
        <img src="{{ $vehicle->getCoverImageUrl() }}"
             alt="{{ $vehicle->getTranslatedName() }}"
             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
             loading="lazy">

        {{-- Category badge --}}
        <div class="absolute top-3 left-3">
            <span class="px-2.5 py-1 rounded-xl text-xs font-bold text-white shadow"
                  style="background:rgba(11,94,215,0.85); backdrop-filter:blur(4px);">
                {{ $vehicle->category?->getTranslatedName() ?? '🚗 Xe du lịch' }}
            </span>
        </div>

        {{-- Seat count badge --}}
        <div class="absolute top-3 right-3">
            <span class="px-2.5 py-1 rounded-xl text-xs font-bold text-white shadow"
                  style="background:rgba(15,23,42,0.65); backdrop-filter:blur(4px);">
                👥 {{ $vehicle->seat_capacity }} chỗ
            </span>
        </div>
    </div>

    {{-- Body --}}
    <div class="p-4 sm:p-5 flex flex-col flex-1" style="{{ $vehicle->is_featured ? 'padding-top:2.25rem;' : '' }}">
        <h3 class="font-extrabold text-base group-hover:text-[#0B5ED7] transition-colors mb-1"
            style="color:#0F172A;">
            {{ $vehicle->getTranslatedName() }}
        </h3>
        <p class="text-xs leading-relaxed line-clamp-2 mb-3 flex-1" style="color:#64748B;">
            {{ Str::limit(strip_tags($vehicle->getTranslatedDescription()), 90) }}
        </p>

        {{-- Passenger & Luggage Info --}}
        <div class="flex items-center gap-4 mb-3 py-2 px-3 rounded-xl" style="background:#F8FAFC; border:1px solid #E5E7EB;">
            <div class="flex items-center gap-1.5 text-xs font-semibold" style="color:#0F172A;">
                <span>👥</span>
                <span>{{ $vehicle->seat_capacity - 1 }} hành khách</span>
            </div>
            <div class="w-px h-4 bg-gray-200"></div>
            <div class="flex items-center gap-1.5 text-xs font-semibold" style="color:#0F172A;">
                <span>🧳</span>
                <span>{{ $vehicle->luggage_capacity }} hành lý</span>
            </div>
        </div>

        {{-- Key features --}}
        <div class="flex flex-wrap gap-1.5 mb-4">
            @foreach(array_slice($vehicle->getTranslatedFeatures(), 0, 3) as $feat)
            <span class="text-[11px] px-2 py-0.5 rounded-lg font-medium"
                  style="background:#F8FAFC; color:#64748B; border:1px solid #E5E7EB;">
                {{ $feat }}
            </span>
            @endforeach
        </div>

        {{-- Action Buttons (4 cols: Call, Zalo, Messenger, WhatsApp) --}}
        <div class="grid grid-cols-4 gap-1 mt-auto text-[10px]">
            <a href="tel:{{ str_replace(['+', ' '], '', $phone) }}"
               class="flex flex-col items-center justify-center gap-1 py-2 rounded-xl font-bold text-white transition active:scale-95 shadow-sm"
               style="background:#22C55E;">
                <img class="w-4.5 h-4.5 object-contain flex-shrink-0" src="{{ asset('assets/icons/icon_call.png') }}" alt="Call">
                <span>Gọi</span>
            </a>
            <a href="https://zalo.me/{{ str_replace(['+', ' '], '', $zalo) }}" target="_blank" rel="noopener"
               class="flex flex-col items-center justify-center gap-1 py-2 rounded-xl font-bold text-white transition active:scale-95 shadow-sm"
               style="background:#0068FF;">
                <img class="w-4.5 h-4.5 object-contain flex-shrink-0 rounded bg-white p-0.5" src="{{ asset('assets/icons/iconzalo.png') }}" alt="Zalo">
                <span>Zalo</span>
            </a>
            <a href="{{ $messenger }}" target="_blank" rel="noopener"
               class="flex flex-col items-center justify-center gap-1 py-2 rounded-xl font-bold text-white transition active:scale-95 shadow-sm"
               style="background:linear-gradient(135deg,#0084FF,#A44CC4);">
                <img class="w-4.5 h-4.5 object-contain flex-shrink-0 rounded bg-white p-0.5" src="{{ asset('assets/icons/icon_messenger.png') }}" alt="Messenger">
                <span>Mess</span>
            </a>
            <a href="https://wa.me/{{ str_replace(['+', ' '], '', $whatsapp) }}" target="_blank" rel="noopener"
               class="flex flex-col items-center justify-center gap-1 py-2 rounded-xl font-bold text-white transition active:scale-95 shadow-sm"
               style="background:#16A34A;">
                <img class="w-4.5 h-4.5 object-contain flex-shrink-0" src="{{ asset('assets/icons/icon_whatapps.png') }}" alt="WhatsApp">
                <span>WhatsApp</span>
            </a>
        </div>
    </div>
</div>
    </div>
</div>

