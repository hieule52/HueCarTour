<x-admin-layout>
    <div class="mb-8">
        <div class="flex items-center gap-2 text-xs text-slate-500 mb-3">
            <a href="{{ route('admin.tours.index') }}" class="hover:text-amber-400 transition-colors">Tours</a>
            <span>›</span><span class="text-slate-300">Thêm tour mới</span>
        </div>
        <h1 class="text-2xl font-black text-white">Thêm Tour Mới</h1>
    </div>

    <form action="{{ route('admin.tours.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-6">

                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-5">
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider border-b border-slate-800 pb-3">Thông tin tour</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Tên tour (Tiếng Việt) <span class="text-rose-400">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                   class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-amber-400 transition-colors"
                                   placeholder="Tour Hội An - Đà Nẵng 1 ngày">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Tên tour (English)</label>
                            <input type="text" name="name_en" value="{{ old('name_en') }}"
                                   class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-amber-400 transition-colors"
                                   placeholder="Hoi An - Da Nang 1-Day Tour">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Thời lượng</label>
                            <input type="text" name="duration" value="{{ old('duration') }}"
                                   class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-amber-400 transition-colors"
                                   placeholder="1 ngày / Full Day">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Giá từ (VND)</label>
                            <input type="number" name="price_from" value="{{ old('price_from') }}" min="0" step="1000"
                                   class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors"
                                   placeholder="500000">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Điểm khởi hành</label>
                            <input type="text" name="departure_point" value="{{ old('departure_point', 'Huế') }}"
                                   class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-amber-400 transition-colors">
                        </div>
                    </div>

                    {{-- 3 Seat Price Fields --}}
                    <div class="bg-slate-900 border border-amber-500/20 rounded-xl p-4 space-y-3">
                        <h3 class="text-xs font-bold text-amber-400 uppercase tracking-wider">💰 Giá theo loại xe (tham khảo)</h3>
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-400 mb-1.5">🚗 Xe 4 chỗ (VND)</label>
                                <input type="number" name="price_4_seats" value="{{ old('price_4_seats') }}" min="0" step="1000"
                                       class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3 py-2 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors"
                                       placeholder="650000">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-400 mb-1.5">⭐ Xe 7 chỗ (VND)</label>
                                <input type="number" name="price_7_seats" value="{{ old('price_7_seats') }}" min="0" step="1000"
                                       class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3 py-2 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors"
                                       placeholder="850000">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-400 mb-1.5">🚐 Xe 16 chỗ (VND)</label>
                                <input type="number" name="price_16_seats" value="{{ old('price_16_seats') }}" min="0" step="1000"
                                       class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3 py-2 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors"
                                       placeholder="1200000">
                            </div>
                        </div>
                        <p class="text-[11px] text-slate-500">* Để trống nếu chưa có giá. Giá hiển thị trên card tour theo từng loại xe.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Mô tả (Tiếng Việt)</label>
                        <textarea name="description" rows="5"
                                  class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-amber-400 transition-colors resize-y"
                                  placeholder="Mô tả chi tiết lịch trình và nội dung tour...">{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Mô tả (English)</label>
                        <textarea name="description_en" rows="3"
                                  class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-amber-400 transition-colors resize-y">{{ old('description_en') }}</textarea>
                    </div>
                </div>

                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-5">
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider border-b border-slate-800 pb-3">Điểm nổi bật & Bao gồm</h2>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Điểm nổi bật (mỗi dòng một điểm)</label>
                        <textarea name="highlights" rows="5"
                                  class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white font-mono placeholder-slate-600 focus:outline-none focus:border-amber-400 transition-colors resize-y"
                                  placeholder="Tham quan Đại Nội Huế&#10;Khám phá Phố cổ Hội An&#10;Ăn trưa nhà hàng địa phương">{{ old('highlights') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Dịch vụ bao gồm (mỗi dòng một dịch vụ)</label>
                        <textarea name="includes" rows="4"
                                  class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white font-mono placeholder-slate-600 focus:outline-none focus:border-amber-400 transition-colors resize-y"
                                  placeholder="Xe du lịch đời mới&#10;Lái xe chuyên nghiệp&#10;Nước uống miễn phí&#10;Hướng dẫn viên">{{ old('includes') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-4">
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider border-b border-slate-800 pb-3">Hình ảnh đại diện</h2>
                    <div id="image-preview" class="hidden">
                        <img id="preview-img" src="#" alt="Preview" class="w-full h-48 object-cover rounded-xl mb-3 border border-slate-700">
                    </div>
                    <label class="block w-full border-2 border-dashed border-slate-700 rounded-xl p-6 text-center cursor-pointer hover:border-amber-400 transition-colors">
                        <span class="text-3xl block mb-2">🖼️</span>
                        <span class="text-sm text-slate-400">Click để chọn ảnh bìa</span>
                        <span class="text-xs text-slate-600 block mt-1">JPG, PNG, WebP — Tối đa 5MB</span>
                        <input type="file" name="cover_image" accept="image/*" class="hidden" onchange="previewImage(this)">
                    </label>
                </div>

                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-4">
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider border-b border-slate-800 pb-3">Cài đặt hiển thị</h2>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', 1) ? 'checked' : '' }} class="w-4 h-4 accent-amber-400">
                        <span class="text-sm text-slate-300 font-semibold">Hiển thị trên trang web</span>
                    </label>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="hidden" name="is_featured" value="0">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="w-4 h-4 accent-amber-400">
                        <span class="text-sm text-slate-300 font-semibold">Tour nổi bật (trang chủ)</span>
                    </label>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Thứ tự sắp xếp</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0"
                               class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    </div>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="flex-1 py-3 rounded-xl bg-amber-400 text-slate-950 text-sm font-bold hover:bg-amber-300 transition-colors">Thêm tour</button>
                    <a href="{{ route('admin.tours.index') }}" class="px-6 py-3 rounded-xl bg-slate-800 text-slate-300 text-sm font-bold hover:bg-slate-700 transition-colors">Hủy</a>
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
