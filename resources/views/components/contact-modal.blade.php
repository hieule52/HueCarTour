@php
    $phone     = \App\Models\Setting::get('phone',  env('COMPANY_PHONE', '+84 364 483 597'));
    $phone2    = \App\Models\Setting::get('phone2', env('COMPANY_PHONE2', '+84 566 075 075'));
    $zalo      = env('COMPANY_ZALO', '84364483597');
    $messenger = env('COMPANY_MESSENGER', 'https://m.me/HueCarTour');
    $whatsapp  = env('COMPANY_WHATSAPP', '84364483597');
@endphp

{{-- Contact Modal — triggered by Alpine $store.contactModal --}}
<div x-data
     x-show="$store.contactModal.open"
     x-cloak
     class="modal-overlay"
     @keydown.window.escape="$store.contactModal.close()"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0">

    {{-- Backdrop --}}
    <div class="absolute inset-0" @click="$store.contactModal.close()"></div>

    {{-- Modal Card --}}
    <div class="modal-card relative z-10 w-full sm:max-w-md"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="translate-y-full sm:translate-y-4 opacity-0"
         x-transition:enter-end="translate-y-0 opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="translate-y-0 opacity-100"
         x-transition:leave-end="translate-y-full sm:translate-y-4 opacity-0">

        {{-- Close button --}}
        <button @click="$store.contactModal.close()"
                class="absolute top-4 right-4 w-8 h-8 rounded-full flex items-center justify-center text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition"
                aria-label="Đóng">✕</button>

        {{-- Header --}}
        <div class="text-center mb-6">
            <div class="w-14 h-14 rounded-2xl mx-auto mb-3 flex items-center justify-center shadow-md"
                 style="background:linear-gradient(135deg,#0B5ED7,#60A5FA);">
                <span class="text-white text-2xl">🚗</span>
            </div>
            <h3 class="text-xl font-extrabold" style="color:#0F172A;">Liên hệ HueCarTour</h3>
            <p class="text-sm mt-1" style="color:#64748B;" x-text="$store.contactModal.subject || 'Chọn kênh liên hệ phù hợp nhất'"></p>
        </div>

        {{-- Contact Buttons --}}
        <div class="flex flex-col gap-2.5">

            {{-- Phone 1 --}}
            <a href="tel:{{ str_replace(['+', ' '], '', $phone) }}"
               class="flex items-center gap-3 p-3.5 rounded-2xl font-bold text-white transition active:scale-95 shadow-sm"
               style="background:linear-gradient(135deg,#22C55E,#34D978);">
                <span class="w-10 h-10 rounded-full flex items-center justify-center bg-white flex-shrink-0">
                    <img class="w-6 h-6 object-contain" src="{{ asset('assets/icons/icon_call.png') }}?v=3" alt="Call">
                </span>
                <div>
                    <div class="text-[11px] opacity-80 font-normal">Gọi điện ngay</div>
                    <div class="text-sm">{{ $phone }}</div>
                </div>
            </a>

            {{-- Phone 2 --}}
            <a href="tel:{{ str_replace(['+', ' '], '', $phone2) }}"
               class="flex items-center gap-3 p-3.5 rounded-2xl font-bold text-white transition active:scale-95 shadow-sm"
               style="background:linear-gradient(135deg,#16A34A,#22C55E);">
                <span class="w-10 h-10 rounded-full flex items-center justify-center bg-white flex-shrink-0">
                    <img class="w-6 h-6 object-contain" src="{{ asset('assets/icons/icon_call.png') }}?v=3" alt="Call 2">
                </span>
                <div>
                    <div class="text-[11px] opacity-80 font-normal">Hotline 2</div>
                    <div class="text-sm">{{ $phone2 }}</div>
                </div>
            </a>

            {{-- Zalo --}}
            <a href="https://zalo.me/{{ str_replace(['+', ' '], '', $zalo) }}"
               target="_blank" rel="noopener"
               class="flex items-center gap-3 p-3.5 rounded-2xl font-bold text-white transition active:scale-95 shadow-sm"
               style="background:linear-gradient(135deg,#0068FF,#1A7FFF);">
                <span class="w-10 h-10 rounded-full flex items-center justify-center bg-white flex-shrink-0">
                    <img class="w-6 h-6 object-contain" src="{{ asset('assets/icons/iconzalo.png') }}?v=3" alt="Zalo">
                </span>
                <div>
                    <div class="text-[11px] opacity-80 font-normal">Nhắn Zalo (nhanh nhất)</div>
                    <div class="text-sm">{{ $phone }}</div>
                </div>
            </a>

            {{-- Messenger --}}
            <a href="{{ $messenger }}"
               target="_blank" rel="noopener"
               class="flex items-center gap-3 p-3.5 rounded-2xl font-bold text-white transition active:scale-95 shadow-sm"
               style="background:linear-gradient(135deg,#0084FF,#A44CC4);">
                <span class="w-10 h-10 rounded-full flex items-center justify-center bg-white flex-shrink-0">
                    <img class="w-6 h-6 object-contain" src="{{ asset('assets/icons/icon_messenger.png') }}?v=3" alt="Messenger">
                </span>
                <div>
                    <div class="text-[11px] opacity-80 font-normal">Facebook Messenger</div>
                    <div class="text-sm">HueCarTour</div>
                </div>
            </a>

            {{-- WhatsApp --}}
            <a href="https://wa.me/{{ str_replace(['+', ' '], '', $whatsapp) }}?text=Xin+chào+HueCarTour!+Tôi+muốn+hỏi+về+dịch+vụ+xe."
               target="_blank" rel="noopener"
               class="flex items-center gap-3 p-3.5 rounded-2xl font-bold text-white transition active:scale-95 shadow-sm"
               style="background:linear-gradient(135deg,#25D366,#128C7E);">
                <span class="w-10 h-10 rounded-full flex items-center justify-center bg-white flex-shrink-0">
                    <img class="w-6 h-6 object-contain" src="{{ asset('assets/icons/icon_whatapps.png') }}?v=3" alt="WhatsApp">
                </span>
                <div>
                    <div class="text-[11px] opacity-80 font-normal">WhatsApp</div>
                    <div class="text-sm">{{ $phone }}</div>
                </div>
            </a>
        </div>

        {{-- Note --}}
        <p class="text-center text-xs mt-5 font-semibold" style="color:#94A3B8;">
            ⚡ Phản hồi trong 5 phút • Hỗ trợ 24/7
        </p>
    </div>
</div>
