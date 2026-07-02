<x-admin-layout>
    <div class="mb-8">
        <div class="flex items-center gap-2 text-xs text-slate-500 mb-3">
            <a href="{{ route('admin.routes.index') }}" class="hover:text-amber-400 transition-colors">Tuyến xe</a>
            <span>/</span>
            <span class="text-slate-300">Chỉnh sửa</span>
        </div>
        <h1 class="text-2xl font-black text-white">Chỉnh Sửa Tuyến Xe</h1>
    </div>

    <form action="{{ route('admin.routes.update', $route) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div x-data="{ 
            prices: {{ json_encode(old('vehicle_prices', $route->vehicle_prices ?? [])) }}, 
            faqs: {{ json_encode(old('faqs', $route->faqs ?? [])) }}, 
            addPrice() { this.prices.push({ vehicle_type: '', price: 0 }) },
            removePrice(idx) { this.prices.splice(idx, 1) },
            addFaq() { this.faqs.push({ question: '', answer: '' }) },
            removeFaq(idx) { this.faqs.splice(idx, 1) }
        }" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left Side: Basic & Multilingual Info -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- TIẾNG VIỆT (Mặc định) -->
                <div class="bg-slate-950 rounded-2xl border border-slate-800 p-6 space-y-4">
                    <h2 class="text-xs font-black uppercase text-amber-400 tracking-wider flex items-center gap-2">
                        🇻🇳 Tiếng Việt (Mặc định)
                    </h2>
                    <div>
                        <label for="name" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Tên tuyến xe <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" id="name" required value="{{ old('name', $route->name) }}"
                               class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                        @error('name')
                            <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="description" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Mô tả tuyến xe <span class="text-rose-500">*</span></label>
                        <textarea name="description" id="description" rows="4" required
                                  class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">{{ old('description', $route->description) }}</textarea>
                        @error('description')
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
                        <label for="name_en" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Route Name (EN)</label>
                        <input type="text" name="name_en" id="name_en" value="{{ old('name_en', $route->name_en) }}"
                               class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    </div>
                    <div>
                        <label for="description_en" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Description (EN)</label>
                        <textarea name="description_en" id="description_en" rows="3"
                                  class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">{{ old('description_en', $route->description_en) }}</textarea>
                    </div>
                </div>

                <!-- KOREAN -->
                <div class="bg-slate-950 rounded-2xl border border-slate-800 p-6 space-y-4">
                    <h2 class="text-xs font-black uppercase text-slate-400 tracking-wider flex items-center gap-2">
                        🇰🇷 Korean (한국어)
                    </h2>
                    <div>
                        <label for="name_ko" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Route Name (KO)</label>
                        <input type="text" name="name_ko" id="name_ko" value="{{ old('name_ko', $route->name_ko) }}"
                               class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    </div>
                    <div>
                        <label for="description_ko" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Description (KO)</label>
                        <textarea name="description_ko" id="description_ko" rows="3"
                                  class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">{{ old('description_ko', $route->description_ko) }}</textarea>
                    </div>
                </div>

                <!-- JAPANESE -->
                <div class="bg-slate-950 rounded-2xl border border-slate-800 p-6 space-y-4">
                    <h2 class="text-xs font-black uppercase text-slate-400 tracking-wider flex items-center gap-2">
                        🇯🇵 Japanese (日本語)
                    </h2>
                    <div>
                        <label for="name_ja" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Route Name (JA)</label>
                        <input type="text" name="name_ja" id="name_ja" value="{{ old('name_ja', $route->name_ja) }}"
                               class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    </div>
                    <div>
                        <label for="description_ja" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Description (JA)</label>
                        <textarea name="description_ja" id="description_ja" rows="3"
                                  class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">{{ old('description_ja', $route->description_ja) }}</textarea>
                    </div>
                </div>

                <!-- CHINESE SIMPLIFIED -->
                <div class="bg-slate-950 rounded-2xl border border-slate-800 p-6 space-y-4">
                    <h2 class="text-xs font-black uppercase text-slate-400 tracking-wider flex items-center gap-2">
                        🇨🇳 Chinese Simplified (简体中文)
                    </h2>
                    <div>
                        <label for="name_zh_cn" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Route Name (ZH-CN)</label>
                        <input type="text" name="name_zh_cn" id="name_zh_cn" value="{{ old('name_zh_cn', $route->name_zh_cn) }}"
                               class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    </div>
                    <div>
                        <label for="description_zh_cn" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Description (ZH-CN)</label>
                        <textarea name="description_zh_cn" id="description_zh_cn" rows="3"
                                  class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">{{ old('description_zh_cn', $route->description_zh_cn) }}</textarea>
                    </div>
                </div>

                <!-- CHINESE TRADITIONAL -->
                <div class="bg-slate-950 rounded-2xl border border-slate-800 p-6 space-y-4">
                    <h2 class="text-xs font-black uppercase text-slate-400 tracking-wider flex items-center gap-2">
                        🇹🇼 Chinese Traditional (繁體中文)
                    </h2>
                    <div>
                        <label for="name_zh_tw" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Route Name (ZH-TW)</label>
                        <input type="text" name="name_zh_tw" id="name_zh_tw" value="{{ old('name_zh_tw', $route->name_zh_tw) }}"
                               class="w-full bg-slate-900 border border-slate-850 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    </div>
                    <div>
                        <label for="description_zh_tw" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Description (ZH-TW)</label>
                        <textarea name="description_zh_tw" id="description_zh_tw" rows="3"
                                  class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">{{ old('description_zh_tw', $route->description_zh_tw) }}</textarea>
                    </div>
                </div>

                <!-- DYNAMIC ROW: BẢNG GIÁ DỊCH VỤ -->
                <div class="bg-slate-950 rounded-2xl border border-slate-800 p-6">
                    <div class="flex items-center justify-between border-b border-slate-800 pb-3 mb-4">
                        <h3 class="text-xs font-black uppercase text-white tracking-wider flex items-center gap-2">
                            💰 Bảng giá xe tham khảo
                        </h3>
                        <button type="button" @click="addPrice()" class="px-3 py-1 bg-slate-900 hover:bg-slate-800 border border-slate-800 text-[10px] font-bold rounded-lg text-amber-400 transition-colors">
                            + Thêm loại xe & Giá
                        </button>
                    </div>

                    <div class="space-y-3">
                        <template x-for="(priceItem, index) in prices" :key="index">
                            <div class="flex items-center gap-4 bg-slate-900/50 p-3 rounded-xl border border-slate-850">
                                <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <input type="text" :name="'vehicle_prices['+index+'][vehicle_type]'" x-model="priceItem.vehicle_type" required placeholder="Tên loại xe"
                                               class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amber-400 transition-colors">
                                    </div>
                                    <div>
                                        <input type="number" :name="'vehicle_prices['+index+'][price]'" x-model.number="priceItem.price" required placeholder="Giá VND"
                                               class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amber-400 transition-colors">
                                    </div>
                                </div>
                                <button type="button" @click="removePrice(index)" class="p-1.5 text-slate-500 hover:text-rose-500 transition-colors text-xs" title="Xóa dòng">
                                    🗑️
                                </button>
                            </div>
                        </template>

                        <div x-show="prices.length === 0" class="text-center text-xs text-slate-500 py-4 italic">
                            Chưa có giá trị nào. Bấm nút phía trên để thêm loại xe và giá tham khảo.
                        </div>
                    </div>
                </div>

                <!-- DYNAMIC ROW: FAQ CHO TUYẾN XE -->
                <div class="bg-slate-950 rounded-2xl border border-slate-800 p-6">
                    <div class="flex items-center justify-between border-b border-slate-800 pb-3 mb-4">
                        <h3 class="text-xs font-black uppercase text-white tracking-wider flex items-center gap-2">
                            ❓ Câu hỏi thường gặp riêng cho tuyến
                        </h3>
                        <button type="button" @click="addFaq()" class="px-3 py-1 bg-slate-900 hover:bg-slate-800 border border-slate-800 text-[10px] font-bold rounded-lg text-amber-400 transition-colors">
                            + Thêm câu hỏi/trả lời
                        </button>
                    </div>

                    <div class="space-y-4">
                        <template x-for="(faqItem, index) in faqs" :key="index">
                            <div class="bg-slate-900/50 p-4 rounded-xl border border-slate-855 space-y-3 relative">
                                <button type="button" @click="removeFaq(index)" class="absolute top-3 right-3 text-slate-500 hover:text-rose-500 transition-colors text-xs" title="Xóa FAQ">
                                    🗑️
                                </button>
                                
                                <div>
                                    <label class="block text-[9px] uppercase font-bold text-slate-500 mb-1">Câu hỏi</label>
                                    <input type="text" :name="'faqs['+index+'][question]'" x-model="faqItem.question" required placeholder="Câu hỏi"
                                           class="w-full bg-slate-950 border border-slate-800 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-amber-400 transition-colors">
                                </div>
                                <div>
                                    <label class="block text-[9px] uppercase font-bold text-slate-500 mb-1">Câu trả lời</label>
                                    <textarea :name="'faqs['+index+'][answer]'" x-model="faqItem.answer" required rows="2" placeholder="Nhập câu trả lời..."
                                              class="w-full bg-slate-950 border border-slate-800 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-amber-400 transition-colors"></textarea>
                                </div>
                            </div>
                        </template>

                        <div x-show="faqs.length === 0" class="text-center text-xs text-slate-500 py-4 italic">
                            Chưa cấu hình câu hỏi nào cho tuyến xe này.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Config parameters & Image -->
            <div class="space-y-6">
                <div class="bg-slate-950 rounded-2xl border border-slate-800 p-6 space-y-6 sticky top-24">
                    <h3 class="text-xs font-black uppercase text-slate-300 tracking-wider border-b border-slate-800 pb-3">Cấu hình lộ trình</h3>

                    <!-- Điểm xuất phát -->
                    <div>
                        <label for="from_location" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Điểm khởi hành <span class="text-rose-500">*</span></label>
                        <input type="text" name="from_location" id="from_location" required value="{{ old('from_location', $route->from_location) }}"
                               class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    </div>

                    <!-- Điểm kết thúc -->
                    <div>
                        <label for="to_location" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Điểm đến <span class="text-rose-500">*</span></label>
                        <input type="text" name="to_location" id="to_location" required value="{{ old('to_location', $route->to_location) }}"
                               class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    </div>

                    <!-- Thông số di chuyển -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="distance_km" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Khoảng cách (km)</label>
                            <input type="number" name="distance_km" id="distance_km" value="{{ old('distance_km', $route->distance_km) }}"
                                   class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                        </div>
                        <div>
                            <label for="duration_hours" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Thời gian đi (giờ)</label>
                            <input type="number" step="0.1" name="duration_hours" id="duration_hours" value="{{ old('duration_hours', $route->duration_hours) }}"
                                   class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                        </div>
                    </div>

                    <!-- Ảnh đại diện tuyến xe -->
                    <div>
                        <label class="block text-[11px] font-bold text-slate-400 mb-2 uppercase">Ảnh đại diện banner</label>
                        
                        @if($route->hero_image)
                            <div class="flex items-center gap-4 mb-3">
                                <div class="w-24 h-16 rounded bg-slate-900 border border-slate-850 overflow-hidden">
                                    <img src="{{ asset('storage/' . $route->hero_image) }}" class="w-full h-full object-cover" alt="">
                                </div>
                                <span class="text-[10px] text-slate-500">Ảnh hiện tại</span>
                            </div>
                        @endif

                        <input type="file" name="hero_image" accept="image/*"
                               class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3 py-2.5 text-xs text-slate-400 focus:outline-none focus:border-amber-400 transition-colors file:mr-3 file:py-1 file:px-2.5 file:rounded-full file:border-0 file:text-[10px] file:font-semibold file:bg-slate-800 file:text-slate-300 hover:file:bg-slate-700">
                    </div>

                    <!-- Bản đồ nhúng -->
                    <div>
                        <label for="map_embed_url" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Google Maps Embed URL</label>
                        <textarea name="map_embed_url" id="map_embed_url" rows="3"
                                  class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3 py-2.5 text-xs text-white focus:outline-none focus:border-amber-400 transition-colors">{{ old('map_embed_url', $route->map_embed_url) }}</textarea>
                    </div>

                    <!-- Thứ tự & Trạng thái -->
                    <div class="space-y-4">
                        <div>
                            <label for="sort_order" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Thứ tự hiển thị</label>
                            <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $route->sort_order) }}"
                                   class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                        </div>

                        <label class="flex items-center gap-3 cursor-pointer select-none">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $route->is_active) ? 'checked' : '' }}
                                   class="w-4 h-4 rounded bg-slate-900 border-slate-800 text-amber-500 focus:ring-0 focus:ring-offset-0">
                            <span class="text-xs font-semibold text-slate-300">Hiển thị công khai</span>
                        </label>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="pt-4 border-t border-slate-800/60 flex flex-col gap-2">
                        <button type="submit" class="w-full py-2.5 bg-amber-500 hover:bg-amber-600 active:bg-amber-700 text-slate-950 font-bold text-xs rounded-lg transition-colors">
                            Cập nhật tuyến xe / Update Route
                        </button>
                        <a href="{{ route('admin.routes.index') }}" class="w-full py-2.5 bg-slate-900 hover:bg-slate-800 border border-slate-800 text-slate-300 hover:text-white font-bold text-xs rounded-lg text-center transition-colors">
                            Hủy bỏ
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </form>
</x-admin-layout>
