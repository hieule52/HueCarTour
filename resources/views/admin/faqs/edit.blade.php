<x-admin-layout>
    <div class="mb-8">
        <div class="flex items-center gap-2 text-xs text-slate-500 mb-3">
            <a href="{{ route('admin.faqs.index') }}" class="hover:text-amber-400 transition-colors">FAQ</a>
            <span>/</span>
            <span class="text-slate-300">Chỉnh sửa câu hỏi</span>
        </div>
        <h1 class="text-2xl font-black text-white">Chỉnh Sửa FAQ</h1>
    </div>

    <form action="{{ route('admin.faqs.update', $faq) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Side: Multilingual inputs -->
            <div class="lg:col-span-2 space-y-6">
                <!-- VIETNAMESE (Default) -->
                <div class="bg-slate-950 rounded-2xl border border-slate-800 p-6 space-y-4">
                    <h2 class="text-xs font-black uppercase text-amber-400 tracking-wider flex items-center gap-2">
                        🇻🇳 Tiếng Việt (Mặc định)
                    </h2>
                    <div>
                        <label for="question" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Câu hỏi <span class="text-rose-500">*</span></label>
                        <input type="text" name="question" id="question" required value="{{ old('question', $faq->question) }}"
                               class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                        @error('question')
                            <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="answer" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Câu trả lời <span class="text-rose-500">*</span></label>
                        <textarea name="answer" id="answer" rows="4" required
                                  class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">{{ old('answer', $faq->answer) }}</textarea>
                        @error('answer')
                            <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- ENGLISH -->
                <div class="bg-slate-950 rounded-2xl border border-slate-800 p-6 space-y-4">
                    <h2 class="text-xs font-black uppercase text-slate-400 tracking-wider flex items-center gap-2">
                        🇬🇧 English (English)
                    </h2>
                    <div>
                        <label for="question_en" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Question (EN)</label>
                        <input type="text" name="question_en" id="question_en" value="{{ old('question_en', $faq->question_en) }}"
                               class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    </div>
                    <div>
                        <label for="answer_en" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Answer (EN)</label>
                        <textarea name="answer_en" id="answer_en" rows="3"
                                  class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">{{ old('answer_en', $faq->answer_en) }}</textarea>
                    </div>
                </div>

                <!-- KOREAN -->
                <div class="bg-slate-950 rounded-2xl border border-slate-800 p-6 space-y-4">
                    <h2 class="text-xs font-black uppercase text-slate-400 tracking-wider flex items-center gap-2">
                        🇰🇷 Korean (한국어)
                    </h2>
                    <div>
                        <label for="question_ko" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Question (KO)</label>
                        <input type="text" name="question_ko" id="question_ko" value="{{ old('question_ko', $faq->question_ko) }}"
                               class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    </div>
                    <div>
                        <label for="answer_ko" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Answer (KO)</label>
                        <textarea name="answer_ko" id="answer_ko" rows="3"
                                  class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">{{ old('answer_ko', $faq->answer_ko) }}</textarea>
                    </div>
                </div>

                <!-- JAPANESE -->
                <div class="bg-slate-950 rounded-2xl border border-slate-800 p-6 space-y-4">
                    <h2 class="text-xs font-black uppercase text-slate-400 tracking-wider flex items-center gap-2">
                        🇯🇵 Japanese (日本語)
                    </h2>
                    <div>
                        <label for="question_ja" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Question (JA)</label>
                        <input type="text" name="question_ja" id="question_ja" value="{{ old('question_ja', $faq->question_ja) }}"
                               class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    </div>
                    <div>
                        <label for="answer_ja" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Answer (JA)</label>
                        <textarea name="answer_ja" id="answer_ja" rows="3"
                                  class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">{{ old('answer_ja', $faq->answer_ja) }}</textarea>
                    </div>
                </div>

                <!-- SIMPLIFIED CHINESE -->
                <div class="bg-slate-950 rounded-2xl border border-slate-800 p-6 space-y-4">
                    <h2 class="text-xs font-black uppercase text-slate-400 tracking-wider flex items-center gap-2">
                        🇨🇳 Chinese Simplified (简体中文)
                    </h2>
                    <div>
                        <label for="question_zh_cn" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Question (ZH-CN)</label>
                        <input type="text" name="question_zh_cn" id="question_zh_cn" value="{{ old('question_zh_cn', $faq->question_zh_cn) }}"
                               class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    </div>
                    <div>
                        <label for="answer_zh_cn" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Answer (ZH-CN)</label>
                        <textarea name="answer_zh_cn" id="answer_zh_cn" rows="3"
                                  class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">{{ old('answer_zh_cn', $faq->answer_zh_cn) }}</textarea>
                    </div>
                </div>

                <!-- TRADITIONAL CHINESE -->
                <div class="bg-slate-950 rounded-2xl border border-slate-800 p-6 space-y-4">
                    <h2 class="text-xs font-black uppercase text-slate-400 tracking-wider flex items-center gap-2">
                        🇹🇼 Chinese Traditional (繁體中文)
                    </h2>
                    <div>
                        <label for="question_zh_tw" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Question (ZH-TW)</label>
                        <input type="text" name="question_zh_tw" id="question_zh_tw" value="{{ old('question_zh_tw', $faq->question_zh_tw) }}"
                               class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    </div>
                    <div>
                        <label for="answer_zh_tw" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Answer (ZH-TW)</label>
                        <textarea name="answer_zh_tw" id="answer_zh_tw" rows="3"
                                  class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">{{ old('answer_zh_tw', $faq->answer_zh_tw) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Right Side: Config metadata -->
            <div class="space-y-6">
                <div class="bg-slate-950 rounded-2xl border border-slate-800 p-6 space-y-6 sticky top-24">
                    <h3 class="text-xs font-black uppercase text-slate-300 tracking-wider border-b border-slate-800 pb-3">Cấu hình câu hỏi</h3>

                    <!-- Danh mục -->
                    <div>
                        <label for="category" class="block text-[11px] font-bold text-slate-400 mb-2 uppercase">Danh mục / Phân loại</label>
                        <select name="category" id="category"
                                class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                            <option value="Chung" {{ old('category', $faq->category) == 'Chung' ? 'selected' : '' }}>Chung / General</option>
                            <option value="Thuê xe" {{ old('category', $faq->category) == 'Thuê xe' ? 'selected' : '' }}>Thuê xe / Vehicle Rental</option>
                            <option value="Tours du lịch" {{ old('category', $faq->category) == 'Tours du lịch' ? 'selected' : '' }}>Tours du lịch / Tours</option>
                            <option value="Thanh toán" {{ old('category', $faq->category) == 'Thanh toán' ? 'selected' : '' }}>Thanh toán / Payment</option>
                            <option value="Tiến Quốc Auto Spa" {{ old('category', $faq->category) == 'Tiến Quốc Auto Spa' ? 'selected' : '' }}>Tiến Quốc Auto Spa</option>
                        </select>
                    </div>

                    <!-- Thứ tự -->
                    <div>
                        <label for="sort_order" class="block text-[11px] font-bold text-slate-400 mb-2 uppercase">Thứ tự hiển thị</label>
                        <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $faq->sort_order) }}"
                               class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    </div>

                    <!-- Trạng thái -->
                    <div>
                        <label class="flex items-center gap-3 cursor-pointer select-none">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $faq->is_active) ? 'checked' : '' }}
                                   class="w-4 h-4 rounded bg-slate-900 border-slate-800 text-amber-500 focus:ring-0 focus:ring-offset-0">
                            <span class="text-xs font-semibold text-slate-300">Hiển thị công khai</span>
                        </label>
                    </div>

                    <!-- Buttons -->
                    <div class="pt-4 border-t border-slate-800/60 flex flex-col gap-2">
                        <button type="submit" class="w-full py-2.5 bg-amber-500 hover:bg-amber-600 active:bg-amber-700 text-slate-950 font-bold text-xs rounded-lg transition-colors">
                            Cập nhật FAQ / Update FAQ
                        </button>
                        <a href="{{ route('admin.faqs.index') }}" class="w-full py-2.5 bg-slate-900 hover:bg-slate-800 border border-slate-800 text-slate-300 hover:text-white font-bold text-xs rounded-lg text-center transition-colors">
                            Quay lại
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</x-admin-layout>
