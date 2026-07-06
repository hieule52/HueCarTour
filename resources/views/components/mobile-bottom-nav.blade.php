@php
    $phone     = 'tel:+84364483597';
    $zalo      = 'https://zalo.me/84364483597';
    $messenger = 'https://m.me/HueCarTour';
    $whatsapp  = 'https://wa.me/84364483597';
    $mapsUrl   = 'https://www.google.com/maps/search/?api=1&query=147+Phùng+Quán+Thanh+Thủy+Huế';
@endphp

{{-- Sticky Mobile Bottom Contact Bar — visible on < md --}}
<div class="fixed bottom-0 left-0 right-0 z-50 md:hidden mobile-bottom-nav" style="padding-bottom:env(safe-area-inset-bottom);">
    <div class="flex justify-around items-stretch">

        {{-- CALL --}}
        <a href="{{ $phone }}"
           class="mobile-nav-btn group"
           aria-label="Gọi ngay">
           <div class="icon-wrap relative" style="background:#DCFCE7;">
                {{-- Pulse ring --}}
                <span class="absolute inset-0 rounded-xl call-pulse-ring"
                      style="background:rgba(34,197,94,0.3);"></span>
                <img class="w-6 h-6 object-contain" src="{{ asset('assets/icons/icon_call.png') }}" alt="Call">
           </div>
           <span class="text-[10px] font-bold mt-1" style="color:#16A34A;">Gọi</span>
        </a>

        {{-- ZALO --}}
        <a href="{{ $zalo }}"
           target="_blank" rel="noopener"
           class="mobile-nav-btn group"
           aria-label="Chat Zalo">
           <div class="icon-wrap" style="background:#EFF6FF;">
                <img class="w-6 h-6 object-contain" src="{{ asset('assets/icons/iconzalo.png') }}" alt="Zalo">
           </div>
           <span class="text-[10px] font-bold mt-1" style="color:#0068FF;">Zalo</span>
        </a>

        {{-- MESSENGER --}}
        <a href="{{ $messenger }}"
           target="_blank" rel="noopener"
           class="mobile-nav-btn group"
           aria-label="Facebook Messenger">
           <div class="icon-wrap" style="background:#F3E8FF;">
                <img class="w-6 h-6 object-contain" src="{{ asset('assets/icons/icon_messenger.png') }}" alt="Messenger">
           </div>
           <span class="text-[10px] font-bold mt-1" style="color:#7C3AED;">Messenger</span>
        </a>

        {{-- WHATSAPP --}}
        <a href="{{ $whatsapp }}"
           target="_blank" rel="noopener"
           class="mobile-nav-btn group"
           aria-label="WhatsApp">
           <div class="icon-wrap" style="background:#DCFCE7;">
                <img class="w-6 h-6 object-contain" src="{{ asset('assets/icons/icon_whatapps.png') }}" alt="WhatsApp">
           </div>
           <span class="text-[10px] font-bold mt-1" style="color:#16A34A;">WhatsApp</span>
        </a>

        {{-- GOOGLE MAPS --}}
        <a href="{{ $mapsUrl }}"
           target="_blank" rel="noopener"
           class="mobile-nav-btn group"
           aria-label="Google Maps">
           <div class="icon-wrap" style="background:#FFF1F2;">
                <img class="w-6 h-6 object-contain" src="{{ asset('assets/icons/icon_map.png') }}" alt="Map">
           </div>
           <span class="text-[10px] font-bold mt-1" style="color:#E11D48;">Bản đồ</span>
        </a>

    </div>
</div>