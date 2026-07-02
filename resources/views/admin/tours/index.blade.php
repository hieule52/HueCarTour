<x-admin-layout>
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-black text-white">Quản lý Tours Du Lịch</h1>
            <p class="text-xs text-slate-500 mt-1">Thêm, sửa, xóa các tour du lịch HueCarTour</p>
        </div>
        <a href="{{ route('admin.tours.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-amber-400 text-slate-950 text-sm font-bold hover:bg-amber-300 transition-colors">
            <span>+</span> Thêm tour mới
        </a>
    </div>

    <div class="rounded-2xl border border-slate-800 overflow-hidden bg-slate-950">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-slate-900 border-b border-slate-800 text-slate-400 font-bold uppercase text-xs tracking-wider">
                        <th class="px-6 py-4">Hình ảnh</th>
                        <th class="px-6 py-4">Tên Tour</th>
                        <th class="px-6 py-4">Thời gian</th>
                        <th class="px-6 py-4">Giá từ</th>
                        <th class="px-6 py-4 text-center">Nổi bật</th>
                        <th class="px-6 py-4 text-center">Trạng thái</th>
                        <th class="px-6 py-4 text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800 text-slate-300">
                    @forelse($tours as $tour)
                        <tr class="hover:bg-slate-900/60 transition-colors">
                            <td class="px-6 py-4">
                                <img src="{{ $tour->getCoverImageUrl() }}"
                                     alt="{{ $tour->name }}"
                                     class="w-20 h-14 object-cover rounded-lg border border-slate-700">
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-white block">{{ $tour->name }}</span>
                                <span class="text-xs text-slate-500">{{ Str::limit($tour->description, 60) }}</span>
                            </td>
                            <td class="px-6 py-4 font-semibold">{{ $tour->duration ?? '—' }}</td>
                            <td class="px-6 py-4 text-amber-400 font-semibold">
                                {{ $tour->price_from ? number_format($tour->price_from) . ' VND' : '—' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($tour->is_featured)
                                    <span class="text-amber-400 text-lg">★</span>
                                @else
                                    <span class="text-slate-600">☆</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($tour->is_active)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">Hoạt động</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-800 text-slate-500">Ẩn</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-3">
                                    <a href="{{ route('admin.tours.edit', $tour) }}"
                                       class="text-xs text-blue-400 hover:text-blue-300 font-semibold transition-colors">Sửa</a>
                                    <form action="{{ route('admin.tours.destroy', $tour) }}" method="POST"
                                          onsubmit="return confirm('Xóa tour này?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs text-rose-400 hover:text-rose-300 font-semibold transition-colors">Xóa</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                                Chưa có tour nào. <a href="{{ route('admin.tours.create') }}" class="text-amber-400 hover:underline">Thêm tour đầu tiên</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($tours->hasPages())
            <div class="px-6 py-4 border-t border-slate-800">{{ $tours->links() }}</div>
        @endif
    </div>
</x-admin-layout>
