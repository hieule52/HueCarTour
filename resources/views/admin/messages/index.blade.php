<x-admin-layout>
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-black text-white">Hộp Thư Liên Hệ / Messages</h1>
            <p class="text-xs text-slate-500 mt-1">Nơi tiếp nhận các form gửi liên hệ, yêu cầu báo giá từ khách hàng trên website.</p>
        </div>
        <div class="px-3 py-1.5 rounded-full bg-slate-950 border border-slate-800 text-[11px] font-semibold text-slate-300">
            ✉️ Chưa đọc: <span class="text-amber-400 font-bold font-mono">{{ $unreadCount }}</span>
        </div>
    </div>

    <div class="bg-slate-950 rounded-2xl border border-slate-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="border-b border-slate-800 text-[10px] text-slate-400 font-bold uppercase tracking-wider bg-slate-900/50">
                        <th class="py-4 px-6 w-12">Trạng thái</th>
                        <th class="py-4 px-6 w-56">Khách hàng</th>
                        <th class="py-4 px-6">Tiêu đề / Lời nhắn</th>
                        <th class="py-4 px-6 w-32">Dịch vụ quan tâm</th>
                        <th class="py-4 px-6 w-40">Thời gian nhận</th>
                        <th class="py-4 px-6 w-24 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($messages as $message)
                        <tr class="hover:bg-slate-900/30 transition-colors {{ !$message->is_read ? 'bg-amber-400/[0.02]' : '' }}">
                            <td class="py-4 px-6 text-center">
                                @if(!$message->is_read)
                                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500 inline-block animate-pulse" title="Mới"></span>
                                @else
                                    <span class="w-2.5 h-2.5 rounded-full bg-slate-700 inline-block" title="Đã đọc"></span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-bold text-white text-xs mb-1">{{ $message->name }}</div>
                                <div class="text-[10px] text-slate-400 font-mono">{{ $message->email }}</div>
                                <div class="text-[10px] text-slate-500 font-mono mt-0.5">{{ $message->phone }}</div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-semibold text-xs text-white line-clamp-1 mb-0.5">
                                    {{ $message->subject ?: 'Không có chủ đề' }}
                                </div>
                                <div class="text-[10px] text-slate-400 line-clamp-2" title="{{ $message->message }}">
                                    {{ $message->message }}
                                </div>
                                @if($message->locale)
                                    <span class="inline-block mt-2 px-1 rounded text-[8px] uppercase tracking-wider font-bold bg-slate-900 border border-slate-800/80 text-slate-500">
                                        🌐 {{ $message->locale }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-800 text-slate-300">
                                    {{ $message->service_type ?: 'Chung / Liên hệ' }}
                                </span>
                            </td>
                            <td class="py-4 px-6 font-mono text-[11px] text-slate-500">
                                {{ $message->created_at->setTimezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i') }}
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.messages.show', $message) }}" class="p-1 text-slate-400 hover:text-amber-400 transition-colors" title="Xem chi tiết">
                                        👁️
                                    </a>
                                    @if(!$message->is_read)
                                        <form action="{{ route('admin.messages.read', $message) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="p-1 text-slate-400 hover:text-emerald-400 transition-colors" title="Đánh dấu đã đọc">
                                                ✅
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" class="inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa tin nhắn này không?')">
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
                                Hộp thư trống. Chưa nhận được tin nhắn liên hệ nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($messages->hasPages())
            <div class="px-6 py-4 border-t border-slate-800">
                {{ $messages->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
