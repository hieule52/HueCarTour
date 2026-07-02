<x-admin-layout>
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-black text-white">Quản lý Đánh Giá / Testimonials</h1>
            <p class="text-xs text-slate-500 mt-1">Quản lý các phản hồi từ khách hàng và hiển thị trên trang chủ.</p>
        </div>
        <a href="{{ route('admin.testimonials.create') }}" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 active:bg-amber-700 text-slate-950 font-bold text-xs rounded-lg transition-colors flex items-center gap-2">
            <span>+</span> Thêm Đánh Giá
        </a>
    </div>

    <div class="bg-slate-950 rounded-2xl border border-slate-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="border-b border-slate-800 text-[10px] text-slate-400 font-bold uppercase tracking-wider bg-slate-900/50">
                        <th class="py-4 px-6 w-16">Thứ tự</th>
                        <th class="py-4 px-6">Khách hàng</th>
                        <th class="py-4 px-6">Nội dung</th>
                        <th class="py-4 px-6 w-28">Đánh giá</th>
                        <th class="py-4 px-6 w-32">Dịch vụ</th>
                        <th class="py-4 px-6 w-24">Nổi bật</th>
                        <th class="py-4 px-6 w-24">Hiển thị</th>
                        <th class="py-4 px-6 w-24 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($testimonials as $testimonial)
                        <tr class="hover:bg-slate-900/30 transition-colors">
                            <td class="py-4 px-6 font-mono text-xs text-slate-400">
                                {{ $testimonial->sort_order }}
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center overflow-hidden shrink-0">
                                        @if($testimonial->customer_avatar)
                                            <img src="{{ asset('storage/' . $testimonial->customer_avatar) }}" class="w-full h-full object-cover" alt="">
                                        @else
                                            <span class="text-xs font-bold text-slate-500">{{ strtoupper(substr($testimonial->customer_name, 0, 2)) }}</span>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="font-semibold text-white text-xs leading-none mb-1">{{ $testimonial->customer_name }}</div>
                                        <div class="text-[10px] text-slate-500 flex items-center gap-1">
                                            @if($testimonial->customer_nationality)
                                                <span>{{ $testimonial->customer_nationality }}</span>
                                            @endif
                                            @if($testimonial->customer_location)
                                                <span>• {{ $testimonial->customer_location }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="text-xs text-slate-300 max-w-sm line-clamp-2" title="{{ $testimonial->content }}">
                                    {{ $testimonial->content }}
                                </div>
                                @if($testimonial->content_en)
                                    <div class="text-[10px] text-slate-500 max-w-sm line-clamp-1 mt-0.5" title="{{ $testimonial->content_en }}">
                                        🇬🇧 {{ $testimonial->content_en }}
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex text-amber-400 gap-0.5">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span class="text-xs">{{ $i <= $testimonial->rating ? '★' : '☆' }}</span>
                                    @endfor
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-800 text-slate-300">
                                    {{ $testimonial->service_type ?: 'Chung' }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                @if($testimonial->is_featured)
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
                                @if($testimonial->is_active)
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
                                    <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="p-1 text-slate-400 hover:text-amber-400 transition-colors" title="Chỉnh sửa">
                                        ✏️
                                    </a>
                                    <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" class="inline" onsubmit="return confirm('Bạn có chắc muốn xóa đánh giá này?')">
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
                                Chưa có đánh giá nào. Nhấp vào nút "Thêm Đánh Giá" để tạo mới.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($testimonials->hasPages())
            <div class="px-6 py-4 border-t border-slate-800">
                {{ $testimonials->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
