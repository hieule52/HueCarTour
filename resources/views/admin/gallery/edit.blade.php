<x-admin-layout>
    <div class="mb-8">
        <div class="flex items-center gap-2 text-xs text-slate-500 mb-3">
            <a href="{{ route('admin.gallery.index') }}" class="hover:text-amber-400 transition-colors">Thư viện ảnh</a>
            <span>›</span><span class="text-slate-300">Chỉnh sửa</span>
        </div>
        <h1 class="text-2xl font-black text-white">Chỉnh sửa Thông Tin Ảnh</h1>
    </div>

    <div class="max-w-2xl">
        <form action="{{ route('admin.gallery.update', $gallery) }}" method="POST">
            @csrf @method('PUT')
            <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-5">
                <div class="mb-4">
                    <img src="{{ $gallery->getImageUrlAttribute() }}" alt="{{ $gallery->title }}"
                         class="w-full h-64 object-cover rounded-xl border border-slate-700">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1.5">Tiêu đề ảnh</label>
                    <input type="text" name="title" value="{{ old('title', $gallery->title) }}"
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1.5">Alt text (SEO)</label>
                    <input type="text" name="alt_text" value="{{ old('alt_text', $gallery->alt_text) }}"
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1.5">Danh mục</label>
                    <select name="category" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                        @foreach(['general' => 'Tổng hợp', 'vehicles' => 'Đội xe', 'tours' => 'Tours', 'destinations' => 'Điểm đến', 'customers' => 'Khách hàng', 'spa' => 'Auto Spa'] as $val => $label)
                            <option value="{{ $val }}" {{ old('category', $gallery->category) == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1.5">Thứ tự sắp xếp</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $gallery->sort_order) }}" min="0"
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                </div>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $gallery->is_active ?? true) ? 'checked' : '' }} class="w-4 h-4 accent-amber-400">
                    <span class="text-sm text-slate-300 font-semibold">Hiển thị ảnh</span>
                </label>

                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 py-3 rounded-xl bg-amber-400 text-slate-950 text-sm font-bold hover:bg-amber-300 transition-colors">Lưu thay đổi</button>
                    <a href="{{ route('admin.gallery.index') }}" class="px-6 py-3 rounded-xl bg-slate-800 text-slate-300 text-sm font-bold hover:bg-slate-700 transition-colors">Hủy</a>
                </div>
            </div>
        </form>
    </div>
</x-admin-layout>
