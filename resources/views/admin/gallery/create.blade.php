<x-admin-layout>
    <div class="mb-8">
        <div class="flex items-center gap-2 text-xs text-slate-500 mb-3">
            <a href="{{ route('admin.gallery.index') }}" class="hover:text-amber-400 transition-colors">Thư viện ảnh</a>
            <span>›</span><span class="text-slate-300">Thêm ảnh</span>
        </div>
        <h1 class="text-2xl font-black text-white">Thêm Ảnh Mới</h1>
    </div>

    <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-5">
                <h2 class="text-sm font-bold text-white uppercase tracking-wider border-b border-slate-800 pb-3">Upload ảnh</h2>

                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1.5">Chọn ảnh <span class="text-rose-400">*</span></label>
                    <label class="block w-full border-2 border-dashed border-slate-700 rounded-xl p-10 text-center cursor-pointer hover:border-amber-400 transition-colors" id="drop-zone">
                        <span class="text-5xl block mb-3">🖼️</span>
                        <span class="text-base text-slate-300 font-semibold">Kéo thả hoặc click để chọn ảnh</span>
                        <span class="text-xs text-slate-600 block mt-2">JPG, PNG, WebP — Tối đa 5MB/ảnh — Có thể chọn nhiều ảnh</span>
                        <input type="file" name="images[]" accept="image/*" multiple required class="hidden" id="gallery-input"
                               onchange="previewGallery(this)">
                    </label>
                    @error('images') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div id="preview-grid" class="grid grid-cols-4 gap-3 hidden"></div>
            </div>

            <div class="space-y-6">
                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-4">
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider border-b border-slate-800 pb-3">Thông tin ảnh</h2>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Tiêu đề ảnh</label>
                        <input type="text" name="title" value="{{ old('title') }}"
                               class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-amber-400 transition-colors"
                               placeholder="Cố đô Huế đẹp...">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Danh mục ảnh</label>
                        <select name="category" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                            <option value="general" {{ old('category') == 'general' ? 'selected' : '' }}>Tổng hợp</option>
                            <option value="vehicles" {{ old('category') == 'vehicles' ? 'selected' : '' }}>Đội xe</option>
                            <option value="tours" {{ old('category') == 'tours' ? 'selected' : '' }}>Tours du lịch</option>
                            <option value="destinations" {{ old('category') == 'destinations' ? 'selected' : '' }}>Điểm đến</option>
                            <option value="customers" {{ old('category') == 'customers' ? 'selected' : '' }}>Khách hàng</option>
                            <option value="spa" {{ old('category') == 'spa' ? 'selected' : '' }}>Auto Spa</option>
                        </select>
                    </div>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="flex-1 py-3 rounded-xl bg-amber-400 text-slate-950 text-sm font-bold hover:bg-amber-300 transition-colors">Upload ảnh</button>
                    <a href="{{ route('admin.gallery.index') }}" class="px-6 py-3 rounded-xl bg-slate-800 text-slate-300 text-sm font-bold hover:bg-slate-700 transition-colors">Hủy</a>
                </div>
            </div>
        </div>
    </form>
</x-admin-layout>

@push('scripts')
<script>
function previewGallery(input) {
    const grid = document.getElementById('preview-grid');
    grid.innerHTML = '';
    grid.classList.remove('hidden');
    Array.from(input.files).forEach(file => {
        const reader = new FileReader();
        reader.onload = e => {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.className = 'w-full h-24 object-cover rounded-lg border border-slate-700';
            grid.appendChild(img);
        };
        reader.readAsDataURL(file);
    });
}
</script>
@endpush
