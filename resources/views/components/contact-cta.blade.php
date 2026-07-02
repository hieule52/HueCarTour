@php
    $phone     = \App\Models\Setting::get('phone',  env('COMPANY_PHONE', '+84 364 483 597'));
    $phone2    = \App\Models\Setting::get('phone2', env('COMPANY_PHONE2', '+84 566 075 075'));
    $zalo      = env('COMPANY_ZALO', '84364483597');
    $messenger = env('COMPANY_MESSENGER', 'https://m.me/HueCarTour');
    $whatsapp  = env('COMPANY_WHATSAPP', '84364483597');
@endphp

<section class="py-16 relative overflow-hidden" style="background:linear-gradient(135deg,#0B5ED7 0%,#1D6FEF 50%,#0847B0 100%);">
    {{-- Decorative circles --}}
    <div class="absolute -top-20 -right-20 w-64 h-64 rounded-full opacity-10" style="background:#fff;"></div>
    <div class="absolute -bottom-20 -left-20 w-96 h-96 rounded-full opacity-10" style="background:#FDBA12;"></div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 relative z-10">
        <div class="text-center mb-8">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest"
                  style="background:rgba(255,255,255,0.15); color:#fff; border:1px solid rgba(255,255,255,0.25);">
                HueCarTour Support 24/7
            </span>
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-white leading-tight mt-4 mb-3">
                {{ __('messages.contact_page.form_title') }}
            </h2>
            <p class="text-sm sm:text-base text-blue-100 max-w-xl mx-auto leading-relaxed">
                {{ __('messages.contact_page.subtitle') }}
            </p>
        </div>

        {{-- Buttons Grid --}}
        <div class="flex flex-wrap justify-center gap-3 mb-6">

            {{-- Phone --}}
            <a href="tel:{{ str_replace(['+', ' '], '', $phone) }}"
               class="flex items-center gap-2.5 px-6 py-3 rounded-2xl font-bold text-gray-900 shadow-lg transition hover:scale-105 active:scale-95"
               style="background:#FDBA12;">
                <img class="w-6 h-6 object-contain flex-shrink-0" src="{{ asset('assets/icons/icon_call.png') }}?v=3" alt="Call">
                <span class="text-sm">{{ $phone }}</span>
            </a>

            {{-- WhatsApp --}}
            <a href="https://wa.me/{{ str_replace(['+', ' '], '', $whatsapp) }}" target="_blank"
               class="flex items-center gap-2.5 px-6 py-3 rounded-2xl font-bold text-white shadow-lg transition hover:scale-105 active:scale-95"
               style="background:#25D366;">
                <img class="w-6 h-6 object-contain flex-shrink-0 bg-white p-0.5 rounded-full shadow-sm" src="{{ asset('assets/icons/icon_whatapps.png') }}?v=3" alt="WhatsApp">
                <span class="text-sm">WhatsApp</span>
            </a>

            {{-- Zalo --}}
            <a href="https://zalo.me/{{ str_replace(['+', ' '], '', $zalo) }}" target="_blank"
               class="flex items-center gap-2.5 px-6 py-3 rounded-2xl font-bold text-white shadow-lg transition hover:scale-105 active:scale-95"
               style="background:#0068FF;">
                <img class="w-6 h-6 object-contain flex-shrink-0 bg-white p-0.5 rounded-full shadow-sm" src="{{ asset('assets/icons/iconzalo.png') }}?v=3" alt="Zalo">
                <span class="text-sm">Zalo</span>
            </a>

            {{-- Messenger --}}
            <a href="{{ $messenger }}" target="_blank"
               class="flex items-center gap-2.5 px-6 py-3 rounded-2xl font-bold text-white shadow-lg transition hover:scale-105 active:scale-95"
               style="background:linear-gradient(135deg,#0084FF,#A44CC4);">
                <img class="w-6 h-6 object-contain flex-shrink-0 bg-white p-0.5 rounded-full shadow-sm" src="{{ asset('assets/icons/icon_messenger.png') }}?v=3" alt="Messenger">
                <span class="text-sm">Messenger</span>
            </a>
        </div>

        <p class="text-center text-xs text-blue-200 font-semibold uppercase tracking-wider">
            ⚡ Phản hồi trong 5 phút • Hỗ trợ đa ngôn ngữ EN / KO / JA / ZH
        </p>
    </div>
</section>
