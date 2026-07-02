<x-admin-layout>
    <div class="mb-8">
        <div class="flex items-center gap-2 text-xs text-slate-500 mb-3">
            <a href="{{ route('admin.testimonials.index') }}" class="hover:text-amber-400 transition-colors">Đánh giá</a>
            <span>/</span>
            <span class="text-slate-300">Chỉnh sửa</span>
        </div>
        <h1 class="text-2xl font-black text-white">Chỉnh Sửa Đánh Giá</h1>
    </div>

    <div class="bg-slate-950 rounded-2xl border border-slate-800 p-6 md:p-8 max-w-4xl">
        <form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Tên khách hàng -->
                <div>
                    <label for="customer_name" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Tên khách hàng <span class="text-rose-500">*</span></label>
                    <input type="text" name="customer_name" id="customer_name" required value="{{ old('customer_name', $testimonial->customer_name) }}"
                           class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    @error('customer_name')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Quốc tịch / Quốc gia -->
                <div>
                    <label for="customer_nationality" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Quốc tịch / Quốc gia (e.g. USA, Việt Nam)</label>
                    <input type="text" name="customer_nationality" id="customer_nationality" value="{{ old('customer_nationality', $testimonial->customer_nationality) }}"
                           class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    @error('customer_nationality')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Vị trí / Địa điểm cụ thể -->
                <div>
                    <label for="customer_location" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Địa điểm cụ thể (e.g. TripAdvisor, Google)</label>
                    <input type="text" name="customer_location" id="customer_location" value="{{ old('customer_location', $testimonial->customer_location) }}"
                           class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    @error('customer_location')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Loại dịch vụ -->
                <div>
                    <label for="service_type" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Dịch vụ sử dụng</label>
                    <select name="service_type" id="service_type"
                            class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                        <option value="Thuê xe tự lái" {{ old('service_type', $testimonial->service_type) == 'Thuê xe tự lái' ? 'selected' : '' }}>Thuê xe tự lái</option>
                        <option value="Thuê xe có lái" {{ old('service_type', $testimonial->service_type) == 'Thuê xe có lái' ? 'selected' : '' }}>Thuê xe có lái</option>
                        <option value="Tour du lịch" {{ old('service_type', $testimonial->service_type) == 'Tour du lịch' ? 'selected' : '' }}>Tour du lịch</option>
                        <option value="Auto Spa" {{ old('service_type', $testimonial->service_type) == 'Auto Spa' ? 'selected' : '' }}>Auto Spa</option>
                        <option value="Khác" {{ old('service_type', $testimonial->service_type) == 'Khác' ? 'selected' : '' }}>Khác</option>
                    </select>
                    @error('service_type')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Đánh giá số sao -->
                <div>
                    <label for="rating" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Đánh giá (Sao) <span class="text-rose-500">*</span></label>
                    <select name="rating" id="rating" required
                            class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                        <option value="5" {{ old('rating', $testimonial->rating) == '5' ? 'selected' : '' }}>⭐⭐⭐⭐⭐ (5 Sao)</option>
                        <option value="4" {{ old('rating', $testimonial->rating) == '4' ? 'selected' : '' }}>⭐⭐⭐⭐ (4 Sao)</option>
                        <option value="3" {{ old('rating', $testimonial->rating) == '3' ? 'selected' : '' }}>⭐⭐⭐ (3 Sao)</option>
                        <option value="2" {{ old('rating', $testimonial->rating) == '2' ? 'selected' : '' }}>⭐⭐ (2 Sao)</option>
                        <option value="1" {{ old('rating', $testimonial->rating) == '1' ? 'selected' : '' }}>⭐ (1 Sao)</option>
                    </select>
                    @error('rating')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Thứ tự hiển thị -->
                <div>
                    <label for="sort_order" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Thứ tự hiển thị (Nhỏ đứng trước)</label>
                    <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $testimonial->sort_order) }}"
                           class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    @error('sort_order')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Avatar khách hàng -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Ảnh đại diện (Avatar)</label>
                
                @if($testimonial->customer_avatar)
                    <div class="flex items-center gap-4 mb-3">
                        <div class="w-16 h-16 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center overflow-hidden">
                            <img src="{{ asset('storage/' . $testimonial->customer_avatar) }}" class="w-full h-full object-cover" alt="">
                        </div>
                        <span class="text-xs text-slate-500">Ảnh hiện tại</span>
                    </div>
                @endif

                <input type="file" name="customer_avatar" accept="image/*"
                       class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-xs text-slate-400 focus:outline-none focus:border-amber-400 transition-colors file:mr-4 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-slate-300 hover:file:bg-slate-700">
                <p class="text-[10px] text-slate-500 mt-1">Định dạng: JPG, PNG, WEBP. Tối đa 2MB. Để trống nếu giữ nguyên.</p>
                @error('customer_avatar')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nội dung đánh giá (Tiếng Việt) -->
            <div>
                <label for="content" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Nội dung đánh giá (Tiếng Việt) <span class="text-rose-500">*</span></label>
                <textarea name="content" id="content" rows="4" required
                          class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">{{ old('content', $testimonial->content) }}</textarea>
                @error('content')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nội dung đánh giá (Tiếng Anh) -->
            <div>
                <label for="content_en" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Nội dung đánh giá (Tiếng Anh - Tùy chọn)</label>
                <textarea name="content_en" id="content_en" rows="4"
                          class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">{{ old('content_en', $testimonial->content_en) }}</textarea>
                @error('content_en')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Trạng thái -->
            <div class="flex flex-wrap gap-8 pt-2">
                <label class="flex items-center gap-3 cursor-pointer select-none">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $testimonial->is_featured) ? 'checked' : '' }}
                           class="w-4 h-4 rounded bg-slate-900 border-slate-800 text-amber-500 focus:ring-0 focus:ring-offset-0">
                    <span class="text-xs font-semibold text-slate-300">Đánh giá nổi bật (Đặt lên trang chủ)</span>
                </label>

                <label class="flex items-center gap-3 cursor-pointer select-none">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $testimonial->is_active) ? 'checked' : '' }}
                           class="w-4 h-4 rounded bg-slate-900 border-slate-800 text-amber-500 focus:ring-0 focus:ring-offset-0">
                    <span class="text-xs font-semibold text-slate-300">Hiển thị công khai</span>
                </label>
            </div>

            <!-- Nút gửi -->
            <div class="flex items-center gap-4 pt-4 border-t border-slate-800/60">
                <button type="submit" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-600 active:bg-amber-700 text-slate-950 font-bold text-xs rounded-lg transition-colors">
                    Cập nhật / Update
                </button>
                <a href="{{ route('admin.testimonials.index') }}" class="px-6 py-2.5 bg-slate-900 hover:bg-slate-800 border border-slate-800 text-slate-300 hover:text-white font-bold text-xs rounded-lg transition-colors">
                    Hủy bỏ
                </a>
            </div>
        </form>
    </div>
</x-admin-layout>
