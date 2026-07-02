@php
    $phone     = \App\Models\Setting::get('phone',  env('COMPANY_PHONE', '+84 364 483 597'));
    $phone2    = \App\Models\Setting::get('phone2', env('COMPANY_PHONE2', '+84 566 075 075'));
    $zalo      = env('COMPANY_ZALO', '84364483597');
    $messenger = env('COMPANY_MESSENGER', 'https://m.me/HueCarTour');
    $whatsapp  = env('COMPANY_WHATSAPP', '84364483597');
    $mapsUrl   = env('COMPANY_MAPS_URL', 'https://www.google.com/maps/search/?api=1&query=147+Ph%C3%B9ng+Qu%C3%A1n+Thanh+Th%E1%BB%A7y+Hu%E1%BA%BF');
@endphp

{{-- Sticky Mobile Bottom Contact Bar — visible on < md --}}
<div class="fixed bottom-0 left-0 right-0 z-50 md:hidden mobile-bottom-nav" style="padding-bottom:env(safe-area-inset-bottom);">
    <div class="flex justify-around items-stretch">

        {{-- CALL --}}
        <a href="tel:{{ str_replace(['+', ' '], '', $phone) }}"
           class="mobile-nav-btn group"
           aria-label="Gọi ngay">
            <div class="icon-wrap relative" style="background:#DCFCE7;">
                {{-- Pulse ring --}}
                <span class="absolute inset-0 rounded-xl call-pulse-ring"
                      style="background:rgba(34,197,94,0.3);"></span>
                <img class="w-6 h-6 object-contain" src="{{ asset('assets/icons/icon_call.png') }}?v=3" alt="Call">
            </div>
            <span class="text-[10px] font-bold" style="color:#16A34A;">Gọi</span>
        </a>

        {{-- ZALO --}}
        <a href="https://zalo.me/{{ str_replace(['+', ' '], '', $zalo) }}"
           target="_blank" rel="noopener"
           class="mobile-nav-btn group"
           aria-label="Chat Zalo">
            <div class="icon-wrap" style="background:#EFF6FF;">
                <img class="w-6 h-6 object-contain" src="{{ asset('assets/icons/iconzalo.png') }}?v=3" alt="Zalo">
            </div>
            <span class="text-[10px] font-bold" style="color:#0068FF;">Zalo</span>
        </a>

        {{-- MESSENGER --}}
        <a href="{{ $messenger }}"
           target="_blank" rel="noopener"
           class="mobile-nav-btn group"
           aria-label="Facebook Messenger">
            <div class="icon-wrap" style="background:#F3E8FF;">
                <img class="w-6 h-6 object-contain" src="{{ asset('assets/icons/icon_messenger.png') }}?v=3" alt="Messenger">
            </div>
            <span class="text-[10px] font-bold" style="color:#7C3AED;">Messenger</span>
        </a>

        {{-- WHATSAPP --}}
        <a href="https://wa.me/{{ str_replace(['+', ' '], '', $whatsapp) }}?text=Xin+chào+HueCarTour!+Tôi+muốn+hỏi+về+dịch+vụ+xe."
           target="_blank" rel="noopener"
           class="mobile-nav-btn group"
           aria-label="WhatsApp">
            <div class="icon-wrap" style="background:#DCFCE7;">
                <img class="w-6 h-6 object-contain" src="{{ asset('assets/icons/icon_whatapps.png') }}?v=3" alt="WhatsApp">
            </div>
            <span class="text-[10px] font-bold" style="color:#16A34A;">WhatsApp</span>
        </a>

        {{-- GOOGLE MAPS --}}
        <a href="{{ $mapsUrl }}"
           target="_blank" rel="noopener"
           class="mobile-nav-btn group"
           aria-label="Google Maps">
            <div class="icon-wrap" style="background:#FFF1F2;">
                <img class="w-6 h-6 object-contain" src="{{ asset('assets/icons/icon_map.png') }}?v=3" alt="Map">
            </div>
            <span class="text-[10px] font-bold" style="color:#E11D48;">Bản đồ</span>
        </a>

    </div>
</div>
