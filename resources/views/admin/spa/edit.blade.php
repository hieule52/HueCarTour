<x-admin-layout>
    <div class="mb-8">
        <div class="flex items-center gap-2 text-xs text-slate-500 mb-3">
            <a href="{{ route('admin.spa.index') }}" class="hover:text-amber-400 transition-colors">Tiến Quốc Auto Spa</a>
            <span>/</span>
            <span class="text-slate-300">Chỉnh sửa dịch vụ</span>
        </div>
        <h1 class="text-2xl font-black text-white">Chỉnh Sửa Dịch Vụ Spa</h1>
    </div>

    <div class="bg-slate-950 rounded-2xl border border-slate-800 p-6 md:p-8 max-w-4xl">
        <form action="{{ route('admin.spa.update', $spa) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Tên dịch vụ (Tiếng Việt) -->
                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Tên dịch vụ (Tiếng Việt) <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" id="name" required value="{{ old('name', $spa->name) }}"
                           class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    @error('name')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tên dịch vụ (Tiếng Anh) -->
                <div>
                    <label for="name_en" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Tên dịch vụ (Tiếng Anh)</label>
                    <input type="text" name="name_en" id="name_en" value="{{ old('name_en', $spa->name_en) }}"
                           class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                </div>

                <!-- Phân loại / Nhóm dịch vụ -->
                <div>
                    <label for="category" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Phân loại / Nhóm dịch vụ <span class="text-rose-500">*</span></label>
                    <select name="category" id="category" required
                            class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                        <option value="Chăm sóc xe" {{ old('category', $spa->category) == 'Chăm sóc xe' ? 'selected' : '' }}>Chăm sóc xe / Car Detailing</option>
                        <option value="Làm đẹp xe" {{ old('category', $spa->category) == 'Làm đẹp xe' ? 'selected' : '' }}>Làm đẹp xe / Car Styling</option>
                        <option value="Phụ kiện ô tô" {{ old('category', $spa->category) == 'Phụ kiện ô tô' ? 'selected' : '' }}>Phụ kiện ô tô / Car Accessories</option>
                        <option value="Bảo dưỡng định kỳ" {{ old('category', $spa->category) == 'Bảo dưỡng định kỳ' ? 'selected' : '' }}>Bảo dưỡng định kỳ / Maintenance</option>
                    </select>
                    @error('category')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Giá khởi điểm (VND) -->
                <div>
                    <label for="price_from" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Giá khởi điểm (VND) <span class="text-rose-500">*</span></label>
                    <input type="number" name="price_from" id="price_from" required value="{{ old('price_from', intval($spa->price_from)) }}"
                           class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    @error('price_from')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Thứ tự sắp xếp -->
                <div>
                    <label for="sort_order" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Thứ tự sắp xếp (Nhỏ đứng trước)</label>
                    <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $spa->sort_order) }}"
                           class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    @error('sort_order')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Ảnh đại diện / Bìa -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Ảnh đại diện dịch vụ</label>
                    
                    @if($spa->cover_image)
                        <div class="flex items-center gap-4 mb-3">
                            <div class="w-24 h-16 rounded bg-slate-900 border border-slate-800 overflow-hidden">
                                <img src="{{ asset('storage/' . $spa->cover_image) }}" class="w-full h-full object-cover" alt="">
                            </div>
                            <span class="text-xs text-slate-500">Ảnh hiện tại</span>
                        </div>
                    @endif

                    <input type="file" name="cover_image" accept="image/*"
                           class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-xs text-slate-400 focus:outline-none focus:border-amber-400 transition-colors file:mr-4 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-slate-300 hover:file:bg-slate-700">
                    <p class="text-[10px] text-slate-500 mt-1">Định dạng JPG, PNG, WEBP. Tối đa 2MB. Để trống nếu giữ nguyên.</p>
                </div>
            </div>

            <!-- Mô tả ngắn (Tiếng Việt) -->
            <div>
                <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Mô tả dịch vụ (Tiếng Việt) <span class="text-rose-500">*</span></label>
                <textarea name="description" id="description" rows="4" required
                          class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">{{ old('description', $spa->description) }}</textarea>
                @error('description')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Mô tả ngắn (Tiếng Anh) -->
            <div>
                <label for="description_en" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Mô tả dịch vụ (Tiếng Anh)</label>
                <textarea name="description_en" id="description_en" rows="3"
                          class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">{{ old('description_en', $spa->description_en) }}</textarea>
            </div>

            <!-- Tùy chọn trạng thái -->
            <div class="flex flex-wrap gap-8 pt-2">
                <label class="flex items-center gap-3 cursor-pointer select-none">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $spa->is_featured) ? 'checked' : '' }}
                           class="w-4 h-4 rounded bg-slate-900 border-slate-800 text-amber-500 focus:ring-0 focus:ring-offset-0">
                    <span class="text-xs font-semibold text-slate-300">Dịch vụ nổi bật</span>
                </label>

                <label class="flex items-center gap-3 cursor-pointer select-none">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $spa->is_active) ? 'checked' : '' }}
                           class="w-4 h-4 rounded bg-slate-900 border-slate-800 text-amber-500 focus:ring-0 focus:ring-offset-0">
                    <span class="text-xs font-semibold text-slate-300">Hiển thị công khai</span>
                </label>
            </div>

            <!-- Nút gửi -->
            <div class="flex items-center gap-4 pt-4 border-t border-slate-800/60">
                <button type="submit" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-600 active:bg-amber-700 text-slate-950 font-bold text-xs rounded-lg transition-colors">
                    Cập nhật dịch vụ / Update Service
                </button>
                <a href="{{ route('admin.spa.index') }}" class="px-6 py-2.5 bg-slate-900 hover:bg-slate-800 border border-slate-800 text-slate-300 hover:text-white font-bold text-xs rounded-lg transition-colors">
                    Hủy bỏ
                </a>
            </div>
        </form>
    </div>
</x-admin-layout>
