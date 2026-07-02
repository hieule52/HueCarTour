<x-admin-layout>
    <div class="mb-8">
        <div class="flex items-center gap-2 text-xs text-slate-500 mb-3">
            <a href="{{ route('admin.vehicles.index') }}" class="hover:text-amber-400 transition-colors">Đội xe</a>
            <span>›</span>
            <span class="text-slate-300">Chỉnh sửa: {{ $vehicle->name }}</span>
        </div>
        <h1 class="text-2xl font-black text-white">Chỉnh sửa Xe</h1>
    </div>

    <form action="{{ route('admin.vehicles.update', $vehicle) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-6">

                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-5">
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider border-b border-slate-800 pb-3">Thông tin cơ bản</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Tên xe (Tiếng Việt) <span class="text-rose-400">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $vehicle->name) }}" required
                                   class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Tên xe (English)</label>
                            <input type="text" name="name_en" value="{{ old('name_en', $vehicle->name_en) }}"
                                   class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Thể loại <span class="text-rose-400">*</span></label>
                            <select name="vehicle_category_id" required
                                    class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('vehicle_category_id', $vehicle->vehicle_category_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Số chỗ <span class="text-rose-400">*</span></label>
                            <input type="number" name="seat_capacity" value="{{ old('seat_capacity', $vehicle->seat_capacity) }}" min="1" required
                                   class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Sức chứa hành lý</label>
                            <input type="number" name="luggage_capacity" value="{{ old('luggage_capacity', $vehicle->luggage_capacity) }}" min="0"
                                   class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Hãng xe</label>
                            <input type="text" name="brand" value="{{ old('brand', $vehicle->brand) }}"
                                   class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Model</label>
                            <input type="text" name="model" value="{{ old('model', $vehicle->model) }}"
                                   class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Mô tả (Tiếng Việt)</label>
                        <textarea name="description" rows="4"
                                  class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors resize-y">{{ old('description', $vehicle->description) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Mô tả (English)</label>
                        <textarea name="description_en" rows="3"
                                  class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors resize-y">{{ old('description_en', $vehicle->description_en) }}</textarea>
                    </div>
                </div>

                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-5">
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider border-b border-slate-800 pb-3">Tính năng & Tiện nghi</h2>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Tính năng (mỗi dòng một tính năng)</label>
                        <textarea name="features" rows="6"
                                  class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white font-mono focus:outline-none focus:border-amber-400 transition-colors resize-y">{{ old('features', is_array($vehicle->features) ? implode("\n", $vehicle->features) : $vehicle->features) }}</textarea>
                    </div>
                </div>

                {{-- Gallery images --}}
                @if($vehicle->images->count() > 0)
                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6">
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider border-b border-slate-800 pb-3 mb-4">Thư viện ảnh ({{ $vehicle->images->count() }} ảnh)</h2>
                    <div class="grid grid-cols-4 sm:grid-cols-6 gap-3">
                        @foreach($vehicle->images as $img)
                            <div class="relative group">
                                <img src="{{ asset('storage/' . $img->image_path) }}" alt="Gallery"
                                     class="w-full h-20 object-cover rounded-lg border border-slate-700">
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <div class="space-y-6">
                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-4">
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider border-b border-slate-800 pb-3">Hình ảnh đại diện</h2>
                    @if($vehicle->cover_image)
                        <img src="{{ $vehicle->getCoverImageUrl() }}" alt="{{ $vehicle->name }}"
                             class="w-full h-40 object-cover rounded-xl border border-slate-700 mb-3" id="preview-img">
                    @else
                        <img src="#" alt="Preview" class="w-full h-40 object-cover rounded-xl border border-slate-700 mb-3 hidden" id="preview-img">
                    @endif
                    <label class="block w-full border-2 border-dashed border-slate-700 rounded-xl p-4 text-center cursor-pointer hover:border-amber-400 transition-colors">
                        <span class="text-sm text-slate-400">📷 Thay đổi ảnh bìa</span>
                        <input type="file" name="cover_image" accept="image/*" class="hidden"
                               onchange="previewImage(this)">
                    </label>
                </div>

                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-4">
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider border-b border-slate-800 pb-3">Giá tham khảo</h2>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Giá từ (VND)</label>
                        <input type="number" name="price_from" value="{{ old('price_from', $vehicle->price_from) }}" min="0" step="1000"
                               class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Giá đến (VND)</label>
                        <input type="number" name="price_to" value="{{ old('price_to', $vehicle->price_to) }}" min="0" step="1000"
                               class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    </div>
                </div>

                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-4">
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider border-b border-slate-800 pb-3">Cài đặt hiển thị</h2>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $vehicle->is_active) ? 'checked' : '' }}
                               class="w-4 h-4 accent-amber-400">
                        <span class="text-sm text-slate-300 font-semibold">Hiển thị trên trang web</span>
                    </label>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="hidden" name="is_featured" value="0">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $vehicle->is_featured) ? 'checked' : '' }}
                               class="w-4 h-4 accent-amber-400">
                        <span class="text-sm text-slate-300 font-semibold">Xe nổi bật</span>
                    </label>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Thứ tự sắp xếp</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $vehicle->sort_order) }}" min="0"
                               class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    </div>
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                            class="flex-1 py-3 rounded-xl bg-amber-400 text-slate-950 text-sm font-bold hover:bg-amber-300 transition-colors">
                        Lưu thay đổi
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
    const img = document.getElementById('preview-img');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { img.src = e.target.result; img.classList.remove('hidden'); };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
