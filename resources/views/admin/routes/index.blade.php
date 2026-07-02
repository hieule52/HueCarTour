<x-admin-layout>
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-black text-white">Quản lý Tuyến Xe Phổ Biến / Routes</h1>
            <p class="text-xs text-slate-500 mt-1">Danh sách các tuyến đường phổ biến phục vụ SEO landing page (e.g. Huế đi Đà Nẵng).</p>
        </div>
        <a href="{{ route('admin.routes.create') }}" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 active:bg-amber-700 text-slate-950 font-bold text-xs rounded-lg transition-colors flex items-center gap-2">
            <span>+</span> Thêm Tuyến Xe
        </a>
    </div>

    <div class="bg-slate-950 rounded-2xl border border-slate-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="border-b border-slate-800 text-[10px] text-slate-400 font-bold uppercase tracking-wider bg-slate-900/50">
                        <th class="py-4 px-6 w-16">Thứ tự</th>
                        <th class="py-4 px-6 w-32">Hình ảnh</th>
                        <th class="py-4 px-6">Tên tuyến / Lộ trình</th>
                        <th class="py-4 px-6 w-48">Thông số</th>
                        <th class="py-4 px-6 w-24">Hiển thị</th>
                        <th class="py-4 px-6 w-24 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($routes as $route)
                        <tr class="hover:bg-slate-900/30 transition-colors">
                            <td class="py-4 px-6 font-mono text-xs text-slate-400">
                                {{ $route->sort_order }}
                            </td>
                            <td class="py-4 px-6">
                                <div class="w-20 h-12 rounded-lg bg-slate-900 border border-slate-800 flex items-center justify-center overflow-hidden">
                                    @if($route->hero_image)
                                        <img src="{{ asset('storage/' . $route->hero_image) }}" class="w-full h-full object-cover" alt="">
                                    @else
                                        <span class="text-[9px] font-bold text-slate-650">No Image</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-bold text-white text-xs mb-1">{{ $route->name }}</div>
                                <div class="text-[10px] text-slate-500 font-mono">
                                    Slug: <span class="text-slate-400">{{ $route->slug }}</span>
                                </div>
                                <div class="flex items-center gap-2 mt-1.5">
                                    @if($route->name_en)
                                        <span class="text-[8px] px-1 py-0.5 rounded bg-slate-900 border border-slate-800 text-slate-500">EN</span>
                                    @endif
                                    @if($route->name_ko)
                                        <span class="text-[8px] px-1 py-0.5 rounded bg-slate-900 border border-slate-800 text-slate-500">KO</span>
                                    @endif
                                    @if($route->name_ja)
                                        <span class="text-[8px] px-1 py-0.5 rounded bg-slate-900 border border-slate-800 text-slate-500">JA</span>
                                    @endif
                                    @if($route->name_zh_cn)
                                        <span class="text-[8px] px-1 py-0.5 rounded bg-slate-900 border border-slate-800 text-slate-500">ZH-CN</span>
                                    @endif
                                    @if($route->name_zh_tw)
                                        <span class="text-[8px] px-1 py-0.5 rounded bg-slate-900 border border-slate-800 text-slate-500">ZH-TW</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="text-xs text-slate-300">
                                    📍 Lộ trình: {{ $route->from_location }} ➔ {{ $route->to_location }}
                                </div>
                                <div class="text-[10px] text-slate-500 mt-0.5">
                                    📐 Khoảng cách: <span class="text-slate-400 font-bold font-mono">{{ $route->distance_km }} km</span> | 🕒 {{ $route->duration_hours }}h
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                @if($route->is_active)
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
                                    <a href="{{ route('admin.routes.edit', $route) }}" class="p-1 text-slate-400 hover:text-amber-400 transition-colors" title="Chỉnh sửa">
                                        ✏️
                                    </a>
                                    <form action="{{ route('admin.routes.destroy', $route) }}" method="POST" class="inline" onsubmit="return confirm('Bạn có chắc muốn xóa tuyến đường này?')">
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
                            <td colspan="6" class="py-8 px-6 text-center text-slate-500 text-xs">
                                Chưa có tuyến đường nào. Nhấp vào nút "Thêm Tuyến Xe" để tạo mới.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($routes->hasPages())
            <div class="px-6 py-4 border-t border-slate-800">
                {{ $routes->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
