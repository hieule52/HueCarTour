<x-admin-layout>
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-black text-white">Quản lý Câu hỏi thường gặp / FAQ</h1>
            <p class="text-xs text-slate-500 mt-1">Quản lý các câu hỏi thường gặp hiển thị đa ngôn ngữ trên website.</p>
        </div>
        <a href="{{ route('admin.faqs.create') }}" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 active:bg-amber-700 text-slate-950 font-bold text-xs rounded-lg transition-colors flex items-center gap-2">
            <span>+</span> Thêm Câu Hỏi
        </a>
    </div>

    <div class="bg-slate-950 rounded-2xl border border-slate-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="border-b border-slate-800 text-[10px] text-slate-400 font-bold uppercase tracking-wider bg-slate-900/50">
                        <th class="py-4 px-6 w-16">Thứ tự</th>
                        <th class="py-4 px-6 w-40">Danh mục</th>
                        <th class="py-4 px-6">Câu hỏi</th>
                        <th class="py-4 px-6 w-24">Hiển thị</th>
                        <th class="py-4 px-6 w-24 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($faqs as $faq)
                        <tr class="hover:bg-slate-900/30 transition-colors">
                            <td class="py-4 px-6 font-mono text-xs text-slate-400">
                                {{ $faq->sort_order }}
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-0.5 rounded text-[10px] font-semibold bg-slate-800 text-slate-300">
                                    {{ $faq->category ?: 'Chung / General' }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-semibold text-white text-xs mb-1">{{ $faq->question }}</div>
                                <div class="text-[10px] text-slate-400 max-w-xl line-clamp-2">{{ $faq->answer }}</div>
                                
                                <div class="flex items-center gap-2 mt-2">
                                    @if($faq->question_en)
                                        <span class="text-[9px] px-1 py-0.5 rounded bg-slate-900 border border-slate-800 text-slate-500" title="{{ $faq->question_en }}">🇬🇧 EN</span>
                                    @endif
                                    @if($faq->question_ko)
                                        <span class="text-[9px] px-1 py-0.5 rounded bg-slate-900 border border-slate-800 text-slate-500" title="{{ $faq->question_ko }}">🇰🇷 KO</span>
                                    @endif
                                    @if($faq->question_ja)
                                        <span class="text-[9px] px-1 py-0.5 rounded bg-slate-900 border border-slate-800 text-slate-500" title="{{ $faq->question_ja }}">🇯🇵 JA</span>
                                    @endif
                                    @if($faq->question_zh_cn)
                                        <span class="text-[9px] px-1 py-0.5 rounded bg-slate-900 border border-slate-800 text-slate-500" title="{{ $faq->question_zh_cn }}">🇨🇳 ZH-CN</span>
                                    @endif
                                    @if($faq->question_zh_tw)
                                        <span class="text-[9px] px-1 py-0.5 rounded bg-slate-900 border border-slate-800 text-slate-500" title="{{ $faq->question_zh_tw }}">🇹🇼 ZH-TW</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                @if($faq->is_active)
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
                                    <a href="{{ route('admin.faqs.edit', $faq) }}" class="p-1 text-slate-400 hover:text-amber-400 transition-colors" title="Chỉnh sửa">
                                        ✏️
                                    </a>
                                    <form action="{{ route('admin.faqs.destroy', $faq) }}" method="POST" class="inline" onsubmit="return confirm('Bạn có chắc muốn xóa câu hỏi này?')">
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
                            <td colspan="5" class="py-8 px-6 text-center text-slate-500 text-xs">
                                Chưa có câu hỏi nào. Nhấp vào nút "Thêm Câu Hỏi" để tạo mới.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($faqs->hasPages())
            <div class="px-6 py-4 border-t border-slate-800">
                {{ $faqs->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
