<x-admin-layout>
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-black text-white">Quản lý Tiến Quốc Auto Spa / Services</h1>
            <p class="text-xs text-slate-500 mt-1">Danh sách các dịch vụ chăm sóc và làm đẹp xe ô tô chuyên nghiệp.</p>
        </div>
        <a href="{{ route('admin.spa.create') }}" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 active:bg-amber-700 text-slate-950 font-bold text-xs rounded-lg transition-colors flex items-center gap-2">
            <span>+</span> Thêm Dịch Vụ
        </a>
    </div>

    <div class="bg-slate-950 rounded-2xl border border-slate-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="border-b border-slate-800 text-[10px] text-slate-400 font-bold uppercase tracking-wider bg-slate-900/50">
                        <th class="py-4 px-6 w-16">Thứ tự</th>
                        <th class="py-4 px-6 w-24">Hình ảnh</th>
                        <th class="py-4 px-6">Tên dịch vụ</th>
                        <th class="py-4 px-6 w-40">Danh mục</th>
                        <th class="py-4 px-6 w-32">Giá từ</th>
                        <th class="py-4 px-6 w-24">Nổi bật</th>
                        <th class="py-4 px-6 w-24">Hiển thị</th>
                        <th class="py-4 px-6 w-24 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($services as $service)
                        <tr class="hover:bg-slate-900/30 transition-colors">
                            <td class="py-4 px-6 font-mono text-xs text-slate-400">
                                {{ $service->sort_order }}
                            </td>
                            <td class="py-4 px-6">
                                <div class="w-16 h-12 rounded bg-slate-900 border border-slate-800 flex items-center justify-center overflow-hidden">
                                    @if($service->cover_image)
                                        <img src="{{ asset('storage/' . $service->cover_image) }}" class="w-full h-full object-cover" alt="">
                                    @else
                                        <span class="text-[9px] font-bold text-slate-600">No Image</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-bold text-white text-xs mb-1">{{ $service->name }}</div>
                                <div class="text-[10px] text-slate-500 max-w-sm line-clamp-1">{{ $service->description }}</div>
                                
                                <div class="flex items-center gap-1.5 mt-2">
                                    @if($service->name_en)
                                        <span class="text-[8px] px-1 py-0.2 rounded bg-slate-900 border border-slate-800 text-slate-500">EN</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-800 text-slate-300">
                                    {{ $service->category ?: 'Mặc định' }}
                                </span>
                            </td>
                            <td class="py-4 px-6 font-mono text-xs font-bold text-amber-400">
                                {{ $service->price_from ? number_format($service->price_from) . ' ₫' : 'Liên hệ' }}
                            </td>
                            <td class="py-4 px-6">
                                @if($service->is_featured)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-400/10 text-amber-400 border border-amber-400/20">
                                        Nổi bật
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-800 text-slate-500">
                                        Không
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                @if($service->is_active)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                        Bật
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-500/10 text-rose-400 border border-rose-500/20">
                                        Tắt
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.spa.edit', $service) }}" class="p-1 text-slate-400 hover:text-amber-400 transition-colors" title="Chỉnh sửa">
                                        ✏️
                                    </a>
                                    <form action="{{ route('admin.spa.destroy', $service) }}" method="POST" class="inline" onsubmit="return confirm('Bạn có chắc muốn xóa dịch vụ này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1 text-slate-400 hover:text-rose-400 transition-colors" title="Xóa">
                                            🗑️
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 px-6 text-center text-slate-500 text-xs">
                                Chưa có dịch vụ nào. Nhấp vào nút "Thêm Dịch Vụ" để tạo mới.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($services->hasPages())
            <div class="px-6 py-4 border-t border-slate-800">
                {{ $services->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
