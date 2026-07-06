@php
    $locale = app()->getLocale();
    $phone  = \App\Models\Setting::get('phone', env('COMPANY_PHONE', '+84 364 483 597'));
    $zalo   = env('COMPANY_ZALO', '84364483597');
@endphp

<x-app-layout :meta="$meta">

{{-- ── Hero ────────────────────────────────────────────────────── --}}
<section class="py-16 border-b" style="background:linear-gradient(135deg,#EAF4FF,#F8FAFC); border-color:#E5E7EB;">
    <div class="section-container">
        <div class="text-center max-w-2xl mx-auto">
            <span class="section-badge">🚗 Đội xe</span>
            <h1 class="section-title mt-4">Đội Xe Huecartour</h1>
            <p class="section-subtitle mx-auto">Đội xe thực tế gồm VinFast Limo Green, VinFast VF5 và Ford Transit. Phù hợp đi sân bay, tour gia đình, công tác, cưới hỏi và đoàn khách.</p>
        </div>

        {{-- Category Filter Tabs --}}
        <div class="flex flex-wrap justify-center gap-2.5 mt-8" x-data="{ active: 'all' }">
            <button @click="active = 'all'; $refs.grid.querySelectorAll('.vehicle-grid-item').forEach(el => el.style.display = 'block')"
                    :class="active === 'all' ? 'bg-[#0B5ED7] text-white border-[#0B5ED7]' : 'bg-white text-gray-500 border-gray-200'"
                    class="px-5 py-2.5 rounded-2xl text-sm font-bold border-2 transition-all">
                Tất cả
            </button>
            @foreach($categories as $cat)
            @php
                $filterName = $cat->getTranslatedName();
                if ($cat->slug === 'xe-7-cho-limousine') {
                    $filterName = 'VinFast Limo Green';
                } elseif ($cat->slug === 'xe-4-cho') {
                    $filterName = 'VinFast VF5';
                } elseif ($cat->slug === 'xe-16-cho') {
                    $filterName = 'Ford Transit';
                }
            @endphp
            <button @click="active = '{{ $cat->slug }}'; filterVehicles('{{ $cat->slug }}')"
                    :class="active === '{{ $cat->slug }}' ? 'bg-[#0B5ED7] text-white border-[#0B5ED7]' : 'bg-white text-gray-500 border-gray-200'"
                    class="px-5 py-2.5 rounded-2xl text-sm font-bold border-2 transition-all">
                {{ $cat->icon }} {{ $filterName }}
            </button>
            @endforeach
        </div>
    </div>
</section>

{{-- ── Vehicle Grid ────────────────────────────────────────────── --}}
<section class="py-16" style="background:#F8FAFC;">
    <div class="section-container">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="vehicles-grid" x-ref="grid">
            @foreach($vehicles as $vehicle)
            <div class="vehicle-grid-item" data-category="{{ $vehicle->category?->slug }}" data-aos="fade-up" data-aos-delay="{{ $loop->index * 60 }}">
                <x-vehicle-card :vehicle="$vehicle" />
            </div>
            @endforeach
        </div>

        {{-- Empty state --}}
        @if($vehicles->isEmpty())
        <div class="flex flex-col items-center py-20 text-center">
            <span class="text-5xl mb-4">🚗</span>
            <h3 class="text-xl font-bold mb-2" style="color:#0F172A;">Chưa có xe nào</h3>
            <p class="text-sm" style="color:#64748B;">Liên hệ để được tư vấn</p>
            <a href="tel:{{ str_replace(['+', ' '], '', $phone) }}" class="btn-call mt-4 flex items-center gap-2"><img class="w-5 h-5 object-contain flex-shrink-0" src="{{ asset('assets/icons/icon_call.png') }}" alt="Call"> Gọi ngay</a>
        </div>
        @endif
    </div>
</section>

{{-- ── Why Our Vehicles ─────────────────────────────────────────── --}}
<section class="py-16 border-y" style="background:#fff; border-color:#E5E7EB;">
    <div class="section-container">
        <div class="text-center max-w-xl mx-auto mb-12">
            <span class="section-badge">✨ Vì sao chọn chúng tôi</span>
            <h2 class="section-title mt-3 text-2xl sm:text-3xl">Xe Sạch, Chuẩn, Đúng Giờ</h2>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
            @foreach([
                ['⚡', 'Xe điện xanh', 'VinFast VF5 & Limo Green 100% điện'],
                ['🛡️', 'An toàn', 'Camera, GPS, bảo hiểm toàn diện'],
                ['💰', 'Giá cố định', 'Không phụ phí, giá báo là giá cuối'],
                ['⏰', '24/7', 'Phục vụ 24 giờ, 7 ngày kể cả lễ Tết'],
            ] as [$icon, $title, $desc])
            <div class="card-blue p-5 text-center">
                <span class="text-3xl block mb-3">{{ $icon }}</span>
                <h3 class="font-extrabold text-sm mb-1" style="color:#0B5ED7;">{{ $title }}</h3>
                <p class="text-xs" style="color:#64748B;">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<x-contact-cta />

</x-app-layout>

@push('scripts')
<script>
function filterVehicles(cat) {
    document.querySelectorAll('.vehicle-grid-item').forEach(el => {
        if (cat === 'all' || el.dataset.category === cat) {
            el.style.display = 'block';
        } else {
            el.style.display = 'none';
        }
    });
}
</script>
@endpush
