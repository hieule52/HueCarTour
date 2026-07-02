<x-admin-layout>
    <div class="mb-8">
        <div class="flex items-center gap-2 text-xs text-slate-500 mb-3">
            <a href="{{ route('admin.tours.index') }}" class="hover:text-amber-400 transition-colors">Tours</a>
            <span>›</span><span class="text-slate-300">Chỉnh sửa</span>
        </div>
        <h1 class="text-2xl font-black text-white">Chỉnh sửa Tour: {{ $tour->name }}</h1>
    </div>

    <form action="{{ route('admin.tours.update', $tour) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-5">
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider border-b border-slate-800 pb-3">Thông tin tour</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Tên tour (Tiếng Việt) <span class="text-rose-400">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $tour->name) }}" required
                                   class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Tên tour (English)</label>
                            <input type="text" name="name_en" value="{{ old('name_en', $tour->name_en) }}"
                                   class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Thời lượng</label>
                            <input type="text" name="duration" value="{{ old('duration', $tour->duration) }}"
                                   class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Giá từ (VND)</label>
                            <input type="number" name="price_from" value="{{ old('price_from', $tour->price_from) }}" min="0" step="1000"
                                   class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Điểm khởi hành</label>
                            <input type="text" name="departure_point" value="{{ old('departure_point', $tour->departure_point) }}"
                                   class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                        </div>
                    </div>

                    {{-- 3 Seat Price Fields --}}
                    <div class="bg-slate-900 border border-amber-500/20 rounded-xl p-4 space-y-3">
                        <h3 class="text-xs font-bold text-amber-400 uppercase tracking-wider">💰 Giá theo loại xe (tham khảo)</h3>
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-400 mb-1.5">🚗 Xe 4 chỗ (VND)</label>
                                <input type="number" name="price_4_seats" value="{{ old('price_4_seats', $tour->price_4_seats) }}" min="0" step="1000"
                                       class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3 py-2 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors"
                                       placeholder="650000">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-400 mb-1.5">⭐ Xe 7 chỗ (VND)</label>
                                <input type="number" name="price_7_seats" value="{{ old('price_7_seats', $tour->price_7_seats) }}" min="0" step="1000"
                                       class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3 py-2 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors"
                                       placeholder="850000">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-400 mb-1.5">🚐 Xe 16 chỗ (VND)</label>
                                <input type="number" name="price_16_seats" value="{{ old('price_16_seats', $tour->price_16_seats) }}" min="0" step="1000"
                                       class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3 py-2 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors"
                                       placeholder="1200000">
                            </div>
                        </div>
                        <p class="text-[11px] text-slate-500">* Để trống nếu chưa có giá. Giá hiển thị trên card tour theo từng loại xe.</p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Mô tả (Tiếng Việt)</label>
                        <textarea name="description" rows="5"
                                  class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors resize-y">{{ old('description', $tour->description) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Mô tả (English)</label>
                        <textarea name="description_en" rows="3"
                                  class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors resize-y">{{ old('description_en', $tour->description_en) }}</textarea>
                    </div>
                </div>

                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-5">
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider border-b border-slate-800 pb-3">Điểm nổi bật & Bao gồm</h2>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Điểm nổi bật (mỗi dòng một điểm)</label>
                        <textarea name="highlights" rows="5"
                                  class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white font-mono focus:outline-none focus:border-amber-400 transition-colors resize-y">{{ old('highlights', is_array($tour->highlights) ? implode("\n", $tour->highlights) : $tour->highlights) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Dịch vụ bao gồm</label>
                        <textarea name="includes" rows="4"
                                  class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white font-mono focus:outline-none focus:border-amber-400 transition-colors resize-y">{{ old('includes', is_array($tour->includes) ? implode("\n", $tour->includes) : $tour->includes) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-4">
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider border-b border-slate-800 pb-3">Hình ảnh đại diện</h2>
                    @if($tour->cover_image)
                        <img src="{{ $tour->getCoverImageUrl() }}" alt="{{ $tour->name }}"
                             class="w-full h-40 object-cover rounded-xl border border-slate-700 mb-3" id="preview-img">
                    @else
                        <img src="#" class="w-full h-40 object-cover rounded-xl border border-slate-700 mb-3 hidden" id="preview-img">
                    @endif
                    <label class="block w-full border-2 border-dashed border-slate-700 rounded-xl p-4 text-center cursor-pointer hover:border-amber-400 transition-colors">
                        <span class="text-sm text-slate-400">🖼️ Thay đổi ảnh bìa</span>
                        <input type="file" name="cover_image" accept="image/*" class="hidden" onchange="previewImage(this)">
                    </label>
                </div>

                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-4">
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider border-b border-slate-800 pb-3">Cài đặt hiển thị</h2>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $tour->is_active) ? 'checked' : '' }} class="w-4 h-4 accent-amber-400">
                        <span class="text-sm text-slate-300 font-semibold">Hiển thị trên trang web</span>
                    </label>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="hidden" name="is_featured" value="0">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $tour->is_featured) ? 'checked' : '' }} class="w-4 h-4 accent-amber-400">
                        <span class="text-sm text-slate-300 font-semibold">Tour nổi bật</span>
                    </label>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Thứ tự sắp xếp</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $tour->sort_order) }}" min="0"
                               class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    </div>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="flex-1 py-3 rounded-xl bg-amber-400 text-slate-950 text-sm font-bold hover:bg-amber-300 transition-colors">Lưu thay đổi</button>
                    <a href="{{ route('admin.tours.index') }}" class="px-6 py-3 rounded-xl bg-slate-800 text-slate-300 text-sm font-bold hover:bg-slate-700 transition-colors">Hủy</a>
                </div>
            </div>
        </div>
    </form>
</x-admin-layout>

@push('scripts')
<script>
function previewImage(input) {
    const img = document.getElementById('preview-img');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { img.src = e.target.result; img.classList.remove('hidden'); };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
