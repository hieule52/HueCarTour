<x-admin-layout>
    <!-- Title -->
    <div class="mb-8">
        <h1 class="text-2xl font-black text-white">Bảng Điều Khiển / Dashboard</h1>
        <p class="text-xs text-slate-500 mt-1">Tổng quan thông số và liên hệ gần đây từ website HueCarTour</p>
    </div>

    <!-- Quick Stats Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        
        <!-- Vehicles Count -->
        <div class="p-6 rounded-2xl bg-slate-950 border border-slate-800 flex items-center justify-between">
            <div>
                <span class="text-xs text-slate-500 font-bold uppercase tracking-wider block">Tổng số xe</span>
                <span class="text-2xl font-extrabold text-white mt-1 block">{{ $stats['vehicles'] }}</span>
            </div>
            <span class="text-3xl">🚗</span>
        </div>

        <!-- Tours Count -->
        <div class="p-6 rounded-2xl bg-slate-950 border border-slate-800 flex items-center justify-between">
            <div>
                <span class="text-xs text-slate-500 font-bold uppercase tracking-wider block">Tours hoạt động</span>
                <span class="text-2xl font-extrabold text-white mt-1 block">{{ $stats['tours'] }}</span>
            </div>
            <span class="text-3xl">🗺️</span>
        </div>

        <!-- Published Blog Posts -->
        <div class="p-6 rounded-2xl bg-slate-950 border border-slate-800 flex items-center justify-between">
            <div>
                <span class="text-xs text-slate-500 font-bold uppercase tracking-wider block">Bài viết cẩm nang</span>
                <span class="text-2xl font-extrabold text-white mt-1 block">{{ $stats['blog_posts'] }}</span>
            </div>
            <span class="text-3xl">📝</span>
        </div>

        <!-- Unread Messages -->
        <div class="p-6 rounded-2xl bg-slate-950 border border-slate-800 flex items-center justify-between">
            <div>
                <span class="text-xs text-slate-500 font-bold uppercase tracking-wider block">Tin nhắn chưa đọc</span>
                <span class="text-2xl font-extrabold text-rose-400 mt-1 block">{{ $stats['unread_messages'] }}</span>
            </div>
            <span class="text-3xl">✉️</span>
        </div>

    </div>

    <!-- Recent contact messages table -->
    <div class="rounded-2xl border border-slate-800 overflow-hidden bg-slate-950">
        <div class="px-6 py-4 border-b border-slate-800 flex items-center justify-between">
            <h2 class="text-sm font-bold text-white uppercase tracking-wider">Tin nhắn liên hệ mới nhất</h2>
            <a href="{{ route('admin.messages.index') }}" class="text-xs font-bold text-amber-400 hover:underline">
                Xem tất cả &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead>
                    <tr class="bg-slate-900 border-b border-slate-800 text-slate-400 font-bold uppercase">
                        <th class="px-6 py-4">Tên khách hàng</th>
                        <th class="px-6 py-4">Số điện thoại</th>
                        <th class="px-6 py-4">Ngày gửi</th>
                        <th class="px-6 py-4">Trạng thái</th>
                        <th class="px-6 py-4 text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-850 text-slate-300">
                    @forelse($recentMessages as $msg)
                        <tr class="hover:bg-slate-900 transition-colors">
                            <td class="px-6 py-4 font-semibold text-white">{{ $msg->name }}</td>
                            <td class="px-6 py-4 font-mono">{{ $msg->phone }}</td>
                            <td class="px-6 py-4">{{ $msg->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-4">
                                @if($msg->is_read)
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-800 text-slate-400">Đã đọc</span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-500/10 text-rose-400 border border-rose-500/20">Chưa đọc</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('admin.messages.show', $msg->id) }}" class="text-xs text-blue-400 hover:text-blue-300 font-semibold">
                                    Xem chi tiết
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-500">Chưa nhận được yêu cầu liên hệ nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
