<x-admin-layout>
    <div class="mb-8">
        <div class="flex items-center gap-2 text-xs text-slate-500 mb-3">
            <a href="{{ route('admin.vehicles.index') }}" class="hover:text-amber-400 transition-colors">Đội xe</a>
            <span>›</span>
            <span class="text-slate-300">Thêm xe mới</span>
        </div>
        <h1 class="text-2xl font-black text-white">Thêm Xe Mới</h1>
    </div>

    <form action="{{ route('admin.vehicles.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Left Column: Core Info --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Basic Information --}}
                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-5">
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider border-b border-slate-800 pb-3">Thông tin cơ bản</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Tên xe (Tiếng Việt) <span class="text-rose-400">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                   class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-amber-400 transition-colors"
                                   placeholder="Xe Toyota Hiace 16 chỗ">
                            @error('name') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Tên xe (English)</label>
                            <input type="text" name="name_en" value="{{ old('name_en') }}"
                                   class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-amber-400 transition-colors"
                                   placeholder="Toyota Hiace 16-seater">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Thể loại <span class="text-rose-400">*</span></label>
                            <select name="vehicle_category_id" required
                                    class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                                <option value="">Chọn thể loại</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('vehicle_category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('vehicle_category_id') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Số chỗ <span class="text-rose-400">*</span></label>
                            <input type="number" name="seat_capacity" value="{{ old('seat_capacity', 4) }}" min="1" required
                                   class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Sức chứa hành lý</label>
                            <input type="number" name="luggage_capacity" value="{{ old('luggage_capacity', 0) }}" min="0"
                                   class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Hãng xe</label>
                            <input type="text" name="brand" value="{{ old('brand') }}"
                                   class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-amber-400 transition-colors"
                                   placeholder="Toyota, Ford, Hyundai...">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Model</label>
                            <input type="text" name="model" value="{{ old('model') }}"
                                   class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-amber-400 transition-colors"
                                   placeholder="Hiace, Transit...">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Mô tả (Tiếng Việt)</label>
                        <textarea name="description" rows="4"
                                  class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-amber-400 transition-colors resize-y"
                                  placeholder="Mô tả chi tiết về xe...">{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Mô tả (English)</label>
                        <textarea name="description_en" rows="3"
                                  class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-amber-400 transition-colors resize-y"
                                  placeholder="English description...">{{ old('description_en') }}</textarea>
                    </div>
                </div>

                {{-- Features --}}
                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-5">
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider border-b border-slate-800 pb-3">Tính năng & Tiện nghi</h2>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Tính năng (mỗi dòng một tính năng)</label>
                        <textarea name="features" rows="5"
                                  class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white font-mono placeholder-slate-600 focus:outline-none focus:border-amber-400 transition-colors resize-y"
                                  placeholder="Điều hòa không khí&#10;Wifi miễn phí&#10;Nước uống miễn phí&#10;GPS dẫn đường&#10;Lái xe chuyên nghiệp">{{ old('features') }}</textarea>
                        <p class="text-xs text-slate-600 mt-1">Mỗi tính năng trên một dòng riêng</p>
                    </div>
                </div>
            </div>

            {{-- Right Column: Image & Settings --}}
            <div class="space-y-6">

                {{-- Cover Image --}}
                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-4">
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider border-b border-slate-800 pb-3">Hình ảnh đại diện</h2>
                    <div id="image-preview" class="hidden">
                        <img id="preview-img" src="#" alt="Preview" class="w-full h-48 object-cover rounded-xl mb-3 border border-slate-700">
                    </div>
                    <label class="block w-full border-2 border-dashed border-slate-700 rounded-xl p-6 text-center cursor-pointer hover:border-amber-400 transition-colors">
                        <span class="text-3xl block mb-2">📷</span>
                        <span class="text-sm text-slate-400">Click để chọn ảnh bìa</span>
                        <span class="text-xs text-slate-600 block mt-1">JPG, PNG, WebP — Tối đa 5MB</span>
                        <input type="file" name="cover_image" accept="image/*" class="hidden" id="cover-image-input"
                               onchange="previewImage(this)">
                    </label>
                </div>

                {{-- Price --}}
                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-4">
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider border-b border-slate-800 pb-3">Giá tham khảo</h2>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Giá từ (VND)</label>
                        <input type="number" name="price_from" value="{{ old('price_from') }}" min="0" step="1000"
                               class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors"
                               placeholder="500000">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Giá đến (VND)</label>
                        <input type="number" name="price_to" value="{{ old('price_to') }}" min="0" step="1000"
                               class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors"
                               placeholder="2000000">
                    </div>
                </div>

                {{-- Settings --}}
                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-4">
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider border-b border-slate-800 pb-3">Cài đặt hiển thị</h2>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', 1) ? 'checked' : '' }}
                               class="w-4 h-4 accent-amber-400">
                        <span class="text-sm text-slate-300 font-semibold">Hiển thị trên trang web</span>
                    </label>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="hidden" name="is_featured" value="0">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}
                               class="w-4 h-4 accent-amber-400">
                        <span class="text-sm text-slate-300 font-semibold">Xe nổi bật (hiển thị trang chủ)</span>
                    </label>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Thứ tự sắp xếp</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0"
                               class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    </div>
                </div>

                {{-- Submit --}}
                <div class="flex gap-3">
                    <button type="submit"
                            class="flex-1 py-3 rounded-xl bg-amber-400 text-slate-950 text-sm font-bold hover:bg-amber-300 transition-colors">
                        Thêm xe
                    </button>
                    <a href="{{ route('admin.vehicles.index') }}"
                       class="px-6 py-3 rounded-xl bg-slate-800 text-slate-300 text-sm font-bold hover:bg-slate-700 transition-colors">
                        Hủy
                    </a>
                </div>
            </div>
        </div>
    </form>
</x-admin-layout>

@push('scripts')
<script>
function previewImage(input) {
    const preview = document.getElementById('image-preview');
    const img = document.getElementById('preview-img');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { img.src = e.target.result; preview.classList.remove('hidden'); };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
