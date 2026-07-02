<x-admin-layout>
    <div class="mb-8">
        <h1 class="text-2xl font-black text-white">Cài Đặt Chung / System Settings</h1>
        <p class="text-xs text-slate-500 mt-1">Cấu hình các thông tin liên hệ, mạng xã hội, và các thông tin cơ bản khác hiển thị trên toàn trang.</p>
    </div>

    <div class="bg-slate-950 rounded-2xl border border-slate-800 p-6 md:p-8 max-w-4xl">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf

            <!-- Section 1: Thông tin cơ bản -->
            <div class="space-y-4">
                <h3 class="text-xs font-black uppercase tracking-wider text-amber-400 border-b border-slate-800 pb-2">Thông tin cơ bản</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="site_name" class="block text-xs font-semibold text-slate-400 mb-1.5 uppercase">Tên website / Thương hiệu <span class="text-rose-500">*</span></label>
                        <input type="text" name="site_name" id="site_name" required value="{{ old('site_name', $settings['site_name']->value ?? 'HueCarTour') }}"
                               class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                        @error('site_name')
                            <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-400 mb-1.5 uppercase">Email liên hệ <span class="text-rose-500">*</span></label>
                        <input type="email" name="email" id="email" required value="{{ old('email', $settings['email']->value ?? 'contact@huecartour.vn') }}"
                               class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                        @error('email')
                            <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="site_description" class="block text-xs font-semibold text-slate-400 mb-1.5 uppercase">Mô tả ngắn website (SEO mặc định)</label>
                    <textarea name="site_description" id="site_description" rows="3"
                              class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">{{ old('site_description', $settings['site_description']->value ?? '') }}</textarea>
                </div>
            </div>

            <!-- Section 2: Thông tin liên lạc & Mạng xã hội -->
            <div class="space-y-4">
                <h3 class="text-xs font-black uppercase tracking-wider text-amber-400 border-b border-slate-800 pb-2">Thông tin liên lạc & Kênh Chat</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="phone" class="block text-xs font-semibold text-slate-400 mb-1.5 uppercase">Hotline / Số điện thoại <span class="text-rose-500">*</span></label>
                        <input type="text" name="phone" id="phone" required value="{{ old('phone', $settings['phone']->value ?? '') }}"
                               class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                        @error('phone')
                            <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="zalo" class="block text-xs font-semibold text-slate-400 mb-1.5 uppercase">Số điện thoại Zalo (Không chứa khoảng trắng)</label>
                        <input type="text" name="zalo" id="zalo" value="{{ old('zalo', $settings['zalo']->value ?? '') }}" placeholder="e.g. 0905123456"
                               class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    </div>

                    <div>
                        <label for="whatsapp" class="block text-xs font-semibold text-slate-400 mb-1.5 uppercase">Số điện thoại WhatsApp (Quốc tế)</label>
                        <input type="text" name="whatsapp" id="whatsapp" value="{{ old('whatsapp', $settings['whatsapp']->value ?? '') }}" placeholder="e.g. +84905123456"
                               class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    </div>

                    <div>
                        <label for="messenger" class="block text-xs font-semibold text-slate-400 mb-1.5 uppercase">Username / ID Facebook Messenger</label>
                        <input type="text" name="messenger" id="messenger" value="{{ old('messenger', $settings['messenger']->value ?? '') }}" placeholder="e.g. huecartour"
                               class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    </div>

                    <div class="md:col-span-2">
                        <label for="address" class="block text-xs font-semibold text-slate-400 mb-1.5 uppercase">Địa chỉ văn phòng</label>
                        <input type="text" name="address" id="address" value="{{ old('address', $settings['address']->value ?? '') }}"
                               class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    </div>

                    <div class="md:col-span-2">
                        <label for="facebook" class="block text-xs font-semibold text-slate-400 mb-1.5 uppercase">Trang Fanpage Facebook (URL)</label>
                        <input type="text" name="facebook" id="facebook" value="{{ old('facebook', $settings['facebook']->value ?? '') }}" placeholder="https://facebook.com/..."
                               class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                    </div>
                </div>
            </div>

            <!-- Section 3: Embed bản đồ & SEO mặc định -->
            <div class="space-y-4">
                <h3 class="text-xs font-black uppercase tracking-wider text-amber-400 border-b border-slate-800 pb-2">Bản đồ & Hình ảnh SEO mặc định</h3>
                
                <div class="space-y-6">
                    <div>
                        <label for="maps_embed" class="block text-xs font-semibold text-slate-400 mb-1.5 uppercase">Google Maps Embed URL (Thẻ iframe src)</label>
                        <textarea name="maps_embed" id="maps_embed" rows="3" placeholder="https://www.google.com/maps/embed?pb=..."
                                  class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-xs text-white focus:outline-none focus:border-amber-400 transition-colors">{{ old('maps_embed', $settings['maps_embed']->value ?? '') }}</textarea>
                        <p class="text-[10px] text-slate-500 mt-1">Chỉ dán thuộc tính src của thẻ iframe được Google chia sẻ.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-2 uppercase">Ảnh SEO Mặc Định (Open Graph Image)</label>
                        @if(isset($settings['og_image']) && $settings['og_image']->value)
                            <div class="flex items-center gap-4 mb-3">
                                <div class="w-32 h-20 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center overflow-hidden">
                                    <img src="{{ asset('storage/' . $settings['og_image']->value) }}" class="w-full h-full object-cover" alt="OG Image">
                                </div>
                                <span class="text-xs text-slate-500">Ảnh hiện tại</span>
                            </div>
                        @endif
                        <input type="file" name="og_image" accept="image/*"
                               class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-xs text-slate-400 focus:outline-none focus:border-amber-400 transition-colors file:mr-4 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-slate-300 hover:file:bg-slate-700">
                        <p class="text-[10px] text-slate-500 mt-1">Kích thước khuyên dùng: 1200x630px. Định dạng: JPG, PNG, WEBP. Tối đa 2MB.</p>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="pt-6 border-t border-slate-800/60 flex items-center gap-4">
                <button type="submit" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-600 active:bg-amber-700 text-slate-950 font-bold text-xs rounded-lg transition-colors">
                    Lưu cài đặt / Save Settings
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>
