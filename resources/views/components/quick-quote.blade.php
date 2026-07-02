{{--
    Quick Quotation Bar
    Used on homepage hero section to help customers contact faster.
    NOT a booking system — pressing CTA opens the contact modal.
--}}
<div x-data="{
    from: '',
    to: '',
    vehicle: '',
    openModal() {
        const subject = [this.from, this.to, this.vehicle].filter(Boolean).join(' → ');
        $store.contactModal.open(subject ? 'Báo giá: ' + subject : 'Tư vấn & Báo giá xe');
    }
}" class="quote-bar w-full max-w-[calc(100vw-24px)] md:max-w-none mx-auto px-4 py-5 md:p-6 rounded-[20px] bg-white shadow-xl border border-gray-150">

    <div class="flex flex-col md:flex-row gap-3.5 md:gap-4 md:items-center">

        {{-- Điểm đón --}}
        <div class="flex-1 min-w-0">
            <label class="block text-xs font-bold mb-1.5" style="color:#64748B;">
                📍 Điểm đón / Pickup
            </label>
            <select x-model="from" class="quote-select w-full" style="min-height: 48px;">
                <option value="">Chọn điểm đón...</option>
                <optgroup label="🏙️ Thành phố">
                    <option>Huế (nội thành)</option>
                    <option>Đà Nẵng</option>
                    <option>Hội An</option>
                    <option>Quảng Trị</option>
                </optgroup>
                <optgroup label="✈️ Sân bay">
                    <option>Sân bay Phú Bài (HUI)</option>
                    <option>Sân bay Đà Nẵng (DAD)</option>
                </optgroup>
                <optgroup label="🏨 Khách sạn">
                    <option>Khách sạn tại Huế</option>
                    <option>Khách sạn tại Đà Nẵng</option>
                    <option>Khách sạn tại Hội An</option>
                </optgroup>
            </select>
        </div>

        {{-- Arrow (desktop only) --}}
        <div class="hidden md:flex items-end pb-1" style="color:#0B5ED7;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
            </svg>
        </div>

        {{-- Điểm đến --}}
        <div class="flex-1 min-w-0">
            <label class="block text-xs font-bold mb-1.5" style="color:#64748B;">
                🏁 Điểm đến / Destination
            </label>
            <select x-model="to" class="quote-select w-full" style="min-height: 48px;">
                <option value="">Chọn điểm đến...</option>
                <optgroup label="🏙️ Thành phố">
                    <option>Huế (nội thành)</option>
                    <option>Đà Nẵng</option>
                    <option>Hội An</option>
                    <option>Quảng Trị</option>
                    <option>Bà Nà Hills</option>
                </optgroup>
                <optgroup label="✈️ Sân bay">
                    <option>Sân bay Phú Bài (HUI)</option>
                    <option>Sân bay Đà Nẵng (DAD)</option>
                </optgroup>
                <optgroup label="🏨 Khách sạn">
                    <option>Khách sạn tại Huế</option>
                    <option>Khách sạn tại Đà Nẵng</option>
                    <option>Khách sạn tại Hội An</option>
                </optgroup>
            </select>
        </div>

        {{-- Loại xe --}}
        <div class="flex-1 min-w-0">
            <label class="block text-xs font-bold mb-1.5" style="color:#64748B;">
                🚗 Loại xe / Vehicle
            </label>
            <select x-model="vehicle" class="quote-select w-full" style="min-height: 48px;">
                <option value="">Chọn loại xe...</option>
                <option value="VinFast VF5 (4 chỗ)">⚡ VinFast VF5 – 4 chỗ</option>
                <option value="VinFast Limo Green (7 chỗ)">⭐ VinFast Limo Green – 7 chỗ</option>
                <option value="Ford Transit (16 chỗ)">🚐 Ford Transit – 16 chỗ</option>
            </select>
        </div>

        {{-- CTA Button --}}
        <div class="md:self-end w-full md:w-auto">
            <button @click="openModal()"
                    class="btn-gold w-full md:w-auto whitespace-nowrap px-7 py-3.5 text-sm rounded-2xl shadow-lg hover:shadow-xl active:scale-95 transition-all flex items-center justify-center gap-2"
                    style="min-height: 52px;">
                <span>📋</span>
                <span>Liên hệ báo giá</span>
            </button>
        </div>
    </div>

    {{-- Quick note --}}
    <p class="text-center text-xs mt-3.5 font-semibold" style="color:#94A3B8;">
        ✅ Giá trọn gói · Không phụ phí · Phản hồi trong 5 phút
    </p>
</div>
