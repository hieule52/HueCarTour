<x-admin-layout>
    <div class="mb-8">
        <div class="flex items-center gap-2 text-xs text-slate-500 mb-3">
            <a href="{{ route('admin.blog.index') }}" class="hover:text-amber-400 transition-colors">Blog</a>
            <span>›</span><span class="text-slate-300">Chỉnh sửa</span>
        </div>
        <h1 class="text-2xl font-black text-white">Chỉnh sửa Bài viết</h1>
    </div>

    <form action="{{ route('admin.blog.update', $blog) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-5">
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider border-b border-slate-800 pb-3">Nội dung bài viết</h2>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Tiêu đề bài viết <span class="text-rose-400">*</span></label>
                        <input type="text" name="title" value="{{ old('title', $blog->title) }}" required
                               class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                        @error('title') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Tiêu đề (English)</label>
                        <input type="text" name="title_en" value="{{ old('title_en', $blog->title_en) }}"
                               class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Tóm tắt bài viết</label>
                        <textarea name="excerpt" rows="2"
                                  class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors resize-y">{{ old('excerpt', $blog->excerpt) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Nội dung đầy đủ <span class="text-rose-400">*</span></label>
                        <textarea name="content" rows="18" required
                                  class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors resize-y font-mono">{{ old('content', $blog->content) }}</textarea>
                        @error('content') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Tên tác giả</label>
                        <input type="text" name="author_name" value="{{ old('author_name', $blog->author_name) }}"
                               class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    </div>
                </div>

                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-5">
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider border-b border-slate-800 pb-3">SEO Meta</h2>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Meta Title (SEO)</label>
                        <input type="text" name="meta_title" value="{{ old('meta_title', $blog->meta_title) }}"
                               class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Meta Description (SEO)</label>
                        <textarea name="meta_description" rows="2"
                                  class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors resize-y">{{ old('meta_description', $blog->meta_description) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-4">
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider border-b border-slate-800 pb-3">Ảnh bìa bài viết</h2>
                    @if($blog->cover_image)
                        <img src="{{ $blog->getImageUrlAttribute() }}" alt="{{ $blog->title }}"
                             class="w-full h-40 object-cover rounded-xl border border-slate-700 mb-3" id="preview-img">
                    @else
                        <img src="#" class="w-full h-40 object-cover rounded-xl border border-slate-700 mb-3 hidden" id="preview-img">
                    @endif
                    <label class="block w-full border-2 border-dashed border-slate-700 rounded-xl p-4 text-center cursor-pointer hover:border-amber-400 transition-colors">
                        <span class="text-sm text-slate-400">📰 Thay đổi ảnh bìa</span>
                        <input type="file" name="cover_image" accept="image/*" class="hidden" onchange="previewImage(this)">
                    </label>
                </div>

                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-4">
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider border-b border-slate-800 pb-3">Xuất bản</h2>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="hidden" name="is_published" value="0">
                        <input type="checkbox" name="is_published" value="1" {{ old('is_published', $blog->is_published) ? 'checked' : '' }} class="w-4 h-4 accent-amber-400">
                        <span class="text-sm text-slate-300 font-semibold">Đã đăng công khai</span>
                    </label>
                    @if($blog->published_at)
                        <p class="text-xs text-slate-600">Ngày đăng: {{ $blog->published_at->format('d/m/Y H:i') }}</p>
                    @endif
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="flex-1 py-3 rounded-xl bg-amber-400 text-slate-950 text-sm font-bold hover:bg-amber-300 transition-colors">Lưu thay đổi</button>
                    <a href="{{ route('admin.blog.index') }}" class="px-6 py-3 rounded-xl bg-slate-800 text-slate-300 text-sm font-bold hover:bg-slate-700 transition-colors">Hủy</a>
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
