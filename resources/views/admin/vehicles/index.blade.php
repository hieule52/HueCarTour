<x-admin-layout>
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-black text-white">Quản lý Đội xe</h1>
            <p class="text-xs text-slate-500 mt-1">Thêm, sửa, xóa xe trong đội xe của HueCarTour</p>
        </div>
        <a href="{{ route('admin.vehicles.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-amber-400 text-slate-950 text-sm font-bold hover:bg-amber-300 transition-colors">
            <span>+</span> Thêm xe mới
        </a>
    </div>

    <div class="rounded-2xl border border-slate-800 overflow-hidden bg-slate-950">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-slate-900 border-b border-slate-800 text-slate-400 font-bold uppercase text-xs tracking-wider">
                        <th class="px-6 py-4">Hình ảnh</th>
                        <th class="px-6 py-4">Tên xe / Thể loại</th>
                        <th class="px-6 py-4">Số chỗ</th>
                        <th class="px-6 py-4">Giá từ</th>
                        <th class="px-6 py-4 text-center">Nổi bật</th>
                        <th class="px-6 py-4 text-center">Trạng thái</th>
                        <th class="px-6 py-4 text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800 text-slate-300">
                    @forelse($vehicles as $vehicle)
                        <tr class="hover:bg-slate-900/60 transition-colors">
                            <td class="px-6 py-4">
                                <img src="{{ $vehicle->getCoverImageUrl() }}"
                                     alt="{{ $vehicle->name }}"
                                     class="w-20 h-14 object-cover rounded-lg border border-slate-700">
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-white block">{{ $vehicle->name }}</span>
                                <span class="text-xs text-slate-500">{{ $vehicle->category->name ?? '—' }}</span>
                            </td>
                            <td class="px-6 py-4 font-semibold">{{ $vehicle->seat_capacity }} chỗ</td>
                            <td class="px-6 py-4 text-amber-400 font-semibold">
                                {{ $vehicle->price_from ? number_format($vehicle->price_from) . ' VND' : '—' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($vehicle->is_featured)
                                    <span class="text-amber-400 text-lg">★</span>
                                @else
                                    <span class="text-slate-600">☆</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($vehicle->is_active)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">Hoạt động</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-800 text-slate-500">Ẩn</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-3">
                                    <a href="{{ route('admin.vehicles.edit', $vehicle) }}"
                                       class="text-xs text-blue-400 hover:text-blue-300 font-semibold transition-colors">Sửa</a>
                                    <form action="{{ route('admin.vehicles.destroy', $vehicle) }}" method="POST"
                                          onsubmit="return confirm('Xóa xe này?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs text-rose-400 hover:text-rose-300 font-semibold transition-colors">Xóa</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                                Chưa có xe nào. <a href="{{ route('admin.vehicles.create') }}" class="text-amber-400 hover:underline">Thêm xe đầu tiên</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($vehicles->hasPages())
            <div class="px-6 py-4 border-t border-slate-800">
                {{ $vehicles->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
