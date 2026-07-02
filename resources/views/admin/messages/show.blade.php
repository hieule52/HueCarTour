<x-admin-layout>
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-3">
                <a href="{{ route('admin.messages.index') }}" class="hover:text-amber-400 transition-colors">Hộp thư liên hệ</a>
                <span>/</span>
                <span class="text-slate-300">Chi tiết thư</span>
            </div>
            <h1 class="text-2xl font-black text-white">Chi Tiết Tin Nhắn</h1>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.messages.index') }}" class="px-4 py-2 bg-slate-900 border border-slate-800 text-slate-300 hover:text-white font-bold text-xs rounded-lg transition-colors">
                Quay lại danh sách
            </a>
            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" class="inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa tin nhắn này không?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-rose-500 hover:bg-rose-600 active:bg-rose-700 text-white font-bold text-xs rounded-lg transition-colors">
                    Xóa tin nhắn này
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Main Message Content -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-slate-950 rounded-2xl border border-slate-800 p-6 md:p-8 space-y-6">
                
                <div>
                    <span class="text-[10px] text-slate-500 font-bold uppercase tracking-wider block mb-1">Tiêu đề / Chủ đề</span>
                    <h2 class="text-base font-extrabold text-white">
                        {{ $message->subject ?: 'Không có chủ đề' }}
                    </h2>
                </div>

                <div>
                    <span class="text-[10px] text-slate-500 font-bold uppercase tracking-wider block mb-2">Nội dung tin nhắn</span>
                    <div class="bg-slate-900/50 rounded-xl border border-slate-850 p-5 text-sm text-slate-300 whitespace-pre-wrap leading-relaxed">
                        {{ $message->message }}
                    </div>
                </div>

                @if($message->admin_notes)
                    <div>
                        <span class="text-[10px] text-slate-500 font-bold uppercase tracking-wider block mb-2">Ghi chú quản trị viên</span>
                        <div class="bg-amber-400/[0.02] rounded-xl border border-amber-400/10 p-5 text-xs text-amber-300 font-medium">
                            {{ $message->admin_notes }}
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Sender Meta Metadata -->
        <div class="space-y-6">
            <div class="bg-slate-950 rounded-2xl border border-slate-800 p-6 space-y-6">
                <h3 class="text-xs font-black uppercase text-slate-300 tracking-wider border-b border-slate-800 pb-3">Thông tin người gửi</h3>
                
                <div class="space-y-4 text-xs">
                    <div>
                        <span class="text-slate-500 block mb-0.5">Họ và tên:</span>
                        <span class="font-bold text-white text-sm">{{ $message->name }}</span>
                    </div>

                    <div>
                        <span class="text-slate-500 block mb-0.5">Email liên hệ:</span>
                        <a href="mailto:{{ $message->email }}" class="font-mono text-amber-400 hover:underline">{{ $message->email }}</a>
                    </div>

                    <div>
                        <span class="text-slate-500 block mb-0.5">Số điện thoại:</span>
                        <a href="tel:{{ $message->phone }}" class="font-mono text-amber-400 hover:underline">{{ $message->phone }}</a>
                        <div class="flex gap-2 mt-1.5">
                            <a href="https://zalo.me/{{ preg_replace('/\D/', '', $message->phone) }}" target="_blank" class="px-2 py-1 rounded bg-slate-900 border border-slate-800 text-[10px] font-semibold text-slate-400 hover:text-white transition-colors">
                                💬 Chat Zalo
                            </a>
                            <a href="https://wa.me/{{ preg_replace('/\D/', '', $message->phone) }}" target="_blank" class="px-2 py-1 rounded bg-slate-900 border border-slate-800 text-[10px] font-semibold text-slate-400 hover:text-white transition-colors">
                                🟢 WhatsApp
                            </a>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-800/60 space-y-3">
                        <div>
                            <span class="text-slate-500 block mb-0.5">Dịch vụ quan tâm:</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-800 text-slate-300">
                                {{ $message->service_type ?: 'Liên hệ / Đóng góp ý kiến' }}
                            </span>
                        </div>

                        <div>
                            <span class="text-slate-500 block mb-0.5">Ngôn ngữ website lúc gửi:</span>
                            <span class="text-white font-semibold uppercase font-mono">{{ $message->locale }}</span>
                        </div>

                        <div>
                            <span class="text-slate-500 block mb-0.5">Địa chỉ IP:</span>
                            <span class="text-slate-400 font-mono">{{ $message->ip_address }}</span>
                        </div>

                        <div>
                            <span class="text-slate-500 block mb-0.5">Thời gian gửi:</span>
                            <span class="text-slate-400 font-mono">{{ $message->created_at->setTimezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i:s') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-admin-layout>
