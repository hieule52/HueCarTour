@php
    $phone     = \App\Models\Setting::get('phone',  env('COMPANY_PHONE', '+84 364 483 597'));
    $phone2    = \App\Models\Setting::get('phone2', env('COMPANY_PHONE2', '+84 566 075 075'));
    $address   = \App\Models\Setting::get('address', env('COMPANY_ADDRESS', '147 Phùng Quán, phường Thanh Thủy, TP Huế'));
    $email     = \App\Models\Setting::get('email',  env('COMPANY_EMAIL', 'contact@huecartour.vn'));
    $zalo      = env('COMPANY_ZALO', '84364483597');
    $messenger = env('COMPANY_MESSENGER', 'https://m.me/HueCarTour');
    $mapsUrl   = env('COMPANY_MAPS_URL', 'https://www.google.com/maps/search/?api=1&query=147+Ph%C3%B9ng+Qu%C3%A1n+Thanh+Th%E1%BB%A7y+Hu%E1%BA%BF');
    $locale    = app()->getLocale();

    $getRoute = fn($name) => $locale === 'vi' ? route($name) : (function() use ($locale, $name) {
        try { return route("{$locale}.{$name}"); } catch (\Exception $e) { return route('home'); }
    })();
@endphp

<footer style="background:#0F172A; color:#E2E8F0;">

    {{-- Top CTA Strip --}}
    <div class="py-8 px-4" style="background:linear-gradient(135deg,#0B5ED7,#1D6FEF);">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-6">
            <div>
                <h2 class="text-xl md:text-2xl font-extrabold text-white mb-1">Sẵn sàng đặt xe? Liên hệ ngay!</h2>
                <p class="text-blue-100 text-sm">Phản hồi trong 5 phút • Giá trọn gói • Không phụ phí ẩn</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="tel:{{ str_replace(['+', ' '], '', $phone) }}"
                   class="flex items-center gap-2.5 px-5 py-3 rounded-2xl font-bold text-gray-900 transition shadow-lg hover:scale-105 active:scale-95"
                   style="background:#FDBA12;">
                    <img class="w-6 h-6 object-contain flex-shrink-0" src="{{ asset('assets/icons/icon_call.png') }}" alt="Call"> {{ $phone }}
                </a>
                <a href="https://zalo.me/{{ str_replace(['+', ' '], '', $zalo) }}" target="_blank"
                   class="flex items-center gap-2.5 px-5 py-3 rounded-2xl font-bold text-white transition shadow-lg hover:scale-105 active:scale-95"
                   style="background:#0068FF;">
                    <img class="w-6 h-6 object-contain flex-shrink-0 bg-white p-0.5 rounded-lg shadow-sm" src="{{ asset('assets/icons/iconzalo.png') }}" alt="Zalo"> Zalo
                </a>
            </div>
        </div>
    </div>

    {{-- Main Footer --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">

            {{-- Brand --}}
            <div class="lg:col-span-1">
                <a href="{{ $getRoute('home') }}" class="flex items-center gap-2 mb-4 group">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center"
                         style="background:linear-gradient(135deg,#0B5ED7,#60A5FA);">
                        <span class="text-white font-black text-sm">HC</span>
                    </div>
                    <div>
                        <span class="text-xl font-black text-white tracking-tight">HUECAR</span><span class="text-xl font-black tracking-tight" style="color:#FDBA12;">TOUR</span>
                    </div>
                </a>
                <p class="text-sm leading-relaxed mb-4" style="color:#94A3B8;">
                    Dịch vụ xe du lịch VinFast VF5, Limo Green, Ford Transit cùng tài xế kinh nghiệm tại Huế, Đà Nẵng, Hội An và Quảng Trị.
                </p>
                <div class="flex flex-col gap-2 text-sm" style="color:#94A3B8;">
                    <div class="flex items-start gap-2">
                        <span>📍</span>
                        <span>{{ $address }}</span>
                    </div>
                    <a href="tel:{{ str_replace(['+', ' '], '', $phone) }}" class="flex items-center gap-2 hover:text-white transition">
                        <img class="w-4 h-4 object-contain flex-shrink-0" src="{{ asset('assets/icons/icon_call.png') }}" alt="Call"><span class="font-semibold text-white">{{ $phone }}</span>
                    </a>
                    <a href="tel:{{ str_replace(['+', ' '], '', $phone2) }}" class="flex items-center gap-2 hover:text-white transition">
                        <span>📱</span><span class="font-semibold text-white">{{ $phone2 }}</span>
                    </a>
                    <a href="mailto:{{ $email }}" class="flex items-center gap-2 hover:text-white transition">
                        <span>✉️</span><span>{{ $email }}</span>
                    </a>
                </div>
            </div>

            {{-- Dịch vụ --}}
            <div>
                <h3 class="font-bold text-white mb-4 text-sm uppercase tracking-wider">Dịch Vụ</h3>
                <ul class="flex flex-col gap-2.5 text-sm" style="color:#94A3B8;">
                    <li><a href="{{ $getRoute('vehicles.index') }}" class="hover:text-white hover:translate-x-1 inline-block transition-all">🚗 Xe VinFast VF5</a></li>
                    <li><a href="{{ $getRoute('vehicles.index') }}" class="hover:text-white hover:translate-x-1 inline-block transition-all">⭐ VinFast Limo Green</a></li>
                    <li><a href="{{ $getRoute('vehicles.index') }}" class="hover:text-white hover:translate-x-1 inline-block transition-all">🚐 Ford Transit 16 chỗ</a></li>
                    <li><a href="{{ $getRoute('tours.index') }}" class="hover:text-white hover:translate-x-1 inline-block transition-all">🗺️ Tour Huế - Đà Nẵng</a></li>
                    <li><a href="{{ $getRoute('tours.index') }}" class="hover:text-white hover:translate-x-1 inline-block transition-all">🗺️ Tour Huế - Hội An</a></li>
                    <li><a href="{{ $getRoute('spa.index') }}" class="hover:text-white hover:translate-x-1 inline-block transition-all">✨ Tiến Quốc Auto Spa</a></li>
                </ul>
            </div>

            {{-- Tuyến xe --}}
            <div>
                <h3 class="font-bold text-white mb-4 text-sm uppercase tracking-wider">Tuyến Xe Phổ Biến</h3>
                <ul class="flex flex-col gap-2.5 text-sm" style="color:#94A3B8;">
                    <li><a href="{{ route($locale === 'vi' ? 'routes.show' : "$locale.routes.show", 'hue-da-nang') }}" class="hover:text-white hover:translate-x-1 inline-block transition-all">→ Huế → Đà Nẵng</a></li>
                    <li><a href="{{ route($locale === 'vi' ? 'routes.show' : "$locale.routes.show", 'hue-hoi-an') }}" class="hover:text-white hover:translate-x-1 inline-block transition-all">→ Huế → Hội An</a></li>
                    <li><a href="{{ route($locale === 'vi' ? 'routes.show' : "$locale.routes.show", 'hue-quang-tri') }}" class="hover:text-white hover:translate-x-1 inline-block transition-all">→ Huế → Quảng Trị</a></li>
                    <li><a href="{{ route($locale === 'vi' ? 'routes.show' : "$locale.routes.show", 'san-bay-phu-bai') }}" class="hover:text-white hover:translate-x-1 inline-block transition-all">→ Sân bay Phú Bài</a></li>
                    <li><a href="{{ route($locale === 'vi' ? 'routes.show' : "$locale.routes.show", 'san-bay-da-nang') }}" class="hover:text-white hover:translate-x-1 inline-block transition-all">→ Sân bay Đà Nẵng</a></li>
                    <li><a href="{{ route($locale === 'vi' ? 'routes.show' : "$locale.routes.show", 'hue-ba-na-hills') }}" class="hover:text-white hover:translate-x-1 inline-block transition-all">→ Bà Nà Hills</a></li>
                </ul>
            </div>

            {{-- Liên hệ nhanh --}}
            <div>
                <h3 class="font-bold text-white mb-4 text-sm uppercase tracking-wider">Liên Hệ Nhanh</h3>
                <div class="flex flex-col gap-2">
                    <a href="tel:{{ str_replace(['+', ' '], '', $phone) }}"
                       class="flex items-center gap-3 px-3 py-1.5 rounded-xl text-sm transition-all hover:bg-white/10"
                       style="color:#CBD5E1;">
                        <img class="w-6 h-6 object-contain flex-shrink-0" src="{{ asset('assets/icons/icon_call.png') }}?v=3" alt="Call">
                        <span class="font-semibold text-white">{{ $phone }}</span>
                    </a>
                    <a href="https://zalo.me/{{ str_replace(['+', ' '], '', $zalo) }}" target="_blank"
                       class="flex items-center gap-3 px-3 py-1.5 rounded-xl text-sm transition-all hover:bg-white/10"
                       style="color:#CBD5E1;">
                        <img class="w-6 h-6 object-contain flex-shrink-0" src="{{ asset('assets/icons/iconzalo.png') }}?v=3" alt="Zalo">
                        <span class="font-semibold text-white">Zalo</span>
                    </a>
                    <a href="{{ $messenger }}" target="_blank"
                       class="flex items-center gap-3 px-3 py-1.5 rounded-xl text-sm transition-all hover:bg-white/10"
                       style="color:#CBD5E1;">
                        <img class="w-6 h-6 object-contain flex-shrink-0" src="{{ asset('assets/icons/icon_messenger.png') }}?v=3" alt="Messenger">
                        <span class="font-semibold text-white">Messenger</span>
                    </a>
                    <a href="https://wa.me/{{ str_replace(['+', ' '], '', $phone) }}" target="_blank"
                       class="flex items-center gap-3 px-3 py-1.5 rounded-xl text-sm transition-all hover:bg-white/10"
                       style="color:#CBD5E1;">
                        <img class="w-6 h-6 object-contain flex-shrink-0" src="{{ asset('assets/icons/icon_whatapps.png') }}?v=3" alt="WhatsApp">
                        <span class="font-semibold text-white">WhatsApp</span>
                    </a>
                    <a href="{{ $mapsUrl }}" target="_blank"
                       class="flex items-center gap-3 px-3 py-1.5 rounded-xl text-sm transition-all hover:bg-white/10"
                       style="color:#CBD5E1;">
                        <img class="w-6 h-6 object-contain flex-shrink-0" src="{{ asset('assets/icons/icon_map.png') }}?v=3" alt="Map">
                        <span class="font-medium" style="color:#94A3B8;">Bản đồ</span>
                    </a>
                </div>

                {{-- Working Hours --}}
                <div class="mt-4 p-3 rounded-2xl" style="background:#1E293B;">
                    <p class="text-xs font-bold text-white mb-1">⏰ Giờ phục vụ</p>
                    <p class="text-xs" style="color:#22C55E; font-weight:600;">Mở cửa 24/24 – 7 ngày/tuần</p>
                    <p class="text-xs mt-1" style="color:#94A3B8;">Kể cả ngày lễ và Tết</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom bar --}}
    <div class="border-t py-5 pb-24 md:pb-5 px-4" style="border-color:#1E293B;">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-3 text-xs" style="color:#64748B;">
            <p>© {{ date('Y') }} HueCarTour • Tiến Quốc Auto Spa. All rights reserved.</p>
            <div class="flex items-center gap-4">
                <a href="{{ $getRoute('contact.index') }}" class="hover:text-white transition">Liên hệ</a>
            </div>
        </div>
    </div>
</footer>
