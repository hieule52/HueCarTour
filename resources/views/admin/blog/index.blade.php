<x-admin-layout>
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-black text-white">Quản lý Bài Viết / Blog</h1>
            <p class="text-xs text-slate-500 mt-1">Thêm, sửa, xóa tin tức và cẩm nang du lịch</p>
        </div>
        <a href="{{ route('admin.blog.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-amber-400 text-slate-950 text-sm font-bold hover:bg-amber-300 transition-colors">
            <span>+</span> Viết bài mới
        </a>
    </div>

    <div class="rounded-2xl border border-slate-800 overflow-hidden bg-slate-950">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-slate-900 border-b border-slate-800 text-slate-400 font-bold uppercase text-xs tracking-wider">
                        <th class="px-6 py-4">Tiêu đề</th>
                        <th class="px-6 py-4">Tác giả</th>
                        <th class="px-6 py-4">Ngày đăng</th>
                        <th class="px-6 py-4 text-center">Trạng thái</th>
                        <th class="px-6 py-4 text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800 text-slate-300">
                    @forelse($posts as $post)
                        <tr class="hover:bg-slate-900/60 transition-colors">
                            <td class="px-6 py-4">
                                <span class="font-bold text-white block">{{ Str::limit($post->title, 70) }}</span>
                                <span class="text-xs text-slate-500">{{ Str::limit($post->excerpt, 80) }}</span>
                            </td>
                            <td class="px-6 py-4 text-slate-400">{{ $post->author_name ?? 'HueCarTour' }}</td>
                            <td class="px-6 py-4 text-slate-400">
                                {{ $post->published_at ? $post->published_at->format('d/m/Y') : '—' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($post->is_published)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">Đã đăng</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/10 text-amber-400 border border-amber-500/20">Nháp</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-3">
                                    <a href="{{ route('admin.blog.edit', $post) }}"
                                       class="text-xs text-blue-400 hover:text-blue-300 font-semibold transition-colors">Sửa</a>
                                    <form action="{{ route('admin.blog.destroy', $post) }}" method="POST"
                                          onsubmit="return confirm('Xóa bài viết này?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs text-rose-400 hover:text-rose-300 font-semibold transition-colors">Xóa</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-500">
                                Chưa có bài viết nào. <a href="{{ route('admin.blog.create') }}" class="text-amber-400 hover:underline">Viết bài đầu tiên</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($posts->hasPages())
            <div class="px-6 py-4 border-t border-slate-800">{{ $posts->links() }}</div>
        @endif
    </div>
</x-admin-layout>
