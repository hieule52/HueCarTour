<x-admin-layout>
    <div class="mb-8">
        <h1 class="text-2xl font-black text-white">Quản lý Cấu hình SEO / SEO Metadata</h1>
        <p class="text-xs text-slate-500 mt-1">Thiết lập tiêu đề (meta title), từ khóa, mô tả hiển thị trên Google và Mạng xã hội cho từng trang con đa ngôn ngữ.</p>
    </div>

    <div x-data="{ activePage: 'home', activeLocale: 'vi' }" class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        
        <!-- Left Side: List of Pages -->
        <div class="bg-slate-950 rounded-2xl border border-slate-800 p-4 h-fit space-y-1">
            <span class="text-[10px] text-slate-500 font-bold uppercase tracking-wider px-3 block mb-3">Danh sách trang con</span>
            
            @foreach($pages as $page)
                <button type="button" 
                        @click="activePage = '{{ $page }}'"
                        :class="activePage === '{{ $page }}' ? 'bg-amber-400/10 text-amber-400 border-amber-400/20' : 'text-slate-400 hover:bg-slate-900/50 hover:text-white border-transparent'"
                        class="w-full text-left px-3 py-2.5 rounded-xl text-xs font-semibold border transition-all flex items-center justify-between">
                    <span>
                        @switch($page)
                            @case('home') 🏠 Trang chủ @break
                            @case('vehicles') 🚗 Danh sách xe @break
                            @case('tours') 🗺️ Tours du lịch @break
                            @case('spa') ✨ Auto Spa Tiến Quốc @break
                            @case('blog') 📝 Tin tức / Blog @break
                            @case('gallery') 🖼️ Thư viện ảnh @break
                            @case('contact') ✉️ Liên hệ @break
                            @case('route_hue-da-nang') 🛣️ Huế đi Đà Nẵng @break
                            @case('route_hue-hoi-an') 🛣️ Huế đi Hội An @break
                            @case('route_hue-ba-na-hills') 🛣️ Huế đi Bà Nà @break
                            @case('route_hue-quang-tri') 🛣️ Huế đi Quảng Trị @break
                            @case('route_hue-airport') ✈️ Sân bay Huế @break
                            @case('route_danang-airport') ✈️ Sân bay Đà Nẵng @break
                            @default {{ $page }}
                        @endswitch
                    </span>
                    <span class="text-[9px] px-1.5 py-0.5 rounded bg-slate-900 border border-slate-800/80 font-mono">SEO</span>
                </button>
            @endforeach
        </div>

        <!-- Right Side: Form content -->
        <div class="lg:col-span-3">
            <form action="{{ route('admin.seo.update') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Page Header Card -->
                <div class="bg-slate-950 rounded-2xl border border-slate-800 p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <span class="text-[9px] uppercase tracking-widest font-black text-amber-500">Cấu hình SEO</span>
                        <h2 class="text-lg font-extrabold text-white mt-0.5">
                            Trang: <span x-text="
                                activePage === 'home' ? 'Trang chủ' :
                                activePage === 'vehicles' ? 'Danh sách xe' :
                                activePage === 'tours' ? 'Tours du lịch' :
                                activePage === 'spa' ? 'Auto Spa Tiến Quốc' :
                                activePage === 'blog' ? 'Tin tức / Blog' :
                                activePage === 'gallery' ? 'Thư viện ảnh' :
                                activePage === 'contact' ? 'Liên hệ' :
                                activePage === 'route_hue-da-nang' ? 'Huế đi Đà Nẵng' :
                                activePage === 'route_hue-hoi-an' ? 'Huế đi Hội An' :
                                activePage === 'route_hue-ba-na-hills' ? 'Huế đi Bà Nà' :
                                activePage === 'route_hue-quang-tri' ? 'Huế đi Quảng Trị' :
                                activePage === 'route_hue-airport' ? 'Sân bay Huế' :
                                activePage === 'route_danang-airport' ? 'Sân bay Đà Nẵng' : activePage
                            "></span>
                        </h2>
                    </div>

                    <!-- Subtabs for Locales -->
                    <div class="flex flex-wrap gap-1 bg-slate-900/60 p-1 rounded-xl border border-slate-800">
                        @foreach($locales as $locale)
                            <button type="button" 
                                    @click="activeLocale = '{{ $locale }}'"
                                    :class="activeLocale === '{{ $locale }}' ? 'bg-slate-800 text-white font-bold' : 'text-slate-500 hover:text-slate-300'"
                                    class="px-2.5 py-1 text-[10px] uppercase rounded-lg transition-colors flex items-center gap-1.5">
                                @switch($locale)
                                    @case('vi') 🇻🇳 VI @break
                                    @case('en') 🇬🇧 EN @break
                                    @case('ko') 🇰🇷 KO @break
                                    @case('ja') 🇯🇵 JA @break
                                    @case('zh-cn') 🇨🇳 ZH-CN @break
                                    @case('zh-tw') 🇹🇼 ZH-TW @break
                                @endswitch
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Page Panels -->
                @foreach($pages as $page)
                    <div x-show="activePage === '{{ $page }}'" class="space-y-6">
                        @foreach($locales as $locale)
                            <div x-show="activeLocale === '{{ $locale }}'" class="bg-slate-950 rounded-2xl border border-slate-800 p-6 md:p-8 space-y-6">
                                <div class="flex items-center gap-2 border-b border-slate-800 pb-3 mb-2">
                                    <span class="text-xs">🌐</span>
                                    <h3 class="text-xs font-black uppercase text-slate-300 tracking-wider">
                                        SEO metadata cho ngôn ngữ: 
                                        @switch($locale)
                                            @case('vi') Tiếng Việt @break
                                            @case('en') English @break
                                            @case('ko') Korean @break
                                            @case('ja') Japanese @break
                                            @case('zh-cn') Chinese Simplified @break
                                            @case('zh-tw') Chinese Traditional @break
                                        @endswitch
                                    </h3>
                                </div>

                                @php
                                    $key = "{$page}_{$locale}";
                                    $meta = $seoMetas[$key] ?? null;
                                @endphp

                                <!-- Meta Title -->
                                <div>
                                    <label for="{{ $page }}__{{ $locale }}__meta_title" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Tiêu đề trang (Meta Title)</label>
                                    <input type="text" 
                                           name="{{ $page }}__{{ $locale }}__meta_title" 
                                           id="{{ $page }}__{{ $locale }}__meta_title" 
                                           value="{{ $meta ? $meta->meta_title : '' }}"
                                           placeholder="Nhập tiêu đề hiển thị trên thẻ tab trình duyệt & kết quả tìm kiếm Google"
                                           class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                                </div>

                                <!-- Meta Description -->
                                <div>
                                    <label for="{{ $page }}__{{ $locale }}__meta_description" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Mô tả trang (Meta Description)</label>
                                    <textarea name="{{ $page }}__{{ $locale }}__meta_description" 
                                              id="{{ $page }}__{{ $locale }}__meta_description" 
                                              rows="4" 
                                              placeholder="Mô tả tóm tắt nội dung trang dưới 160 ký tự"
                                              class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">{{ $meta ? $meta->meta_description : '' }}</textarea>
                                </div>

                                <!-- Meta Keywords -->
                                <div>
                                    <label for="{{ $page }}__{{ $locale }}__meta_keywords" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Từ khóa (Meta Keywords)</label>
                                    <input type="text" 
                                           name="{{ $page }}__{{ $locale }}__meta_keywords" 
                                           id="{{ $page }}__{{ $locale }}__meta_keywords" 
                                           value="{{ $meta ? $meta->meta_keywords : '' }}"
                                           placeholder="Từ khóa phân cách bằng dấu phẩy (e.g. thuê xe huế đà nẵng, xe du lịch huế)"
                                           class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                                </div>

                                <!-- Canonical URL -->
                                <div>
                                    <label for="{{ $page }}__{{ $locale }}__canonical_url" class="block text-[11px] font-bold text-slate-400 mb-1.5 uppercase">Đường dẫn chuẩn (Canonical URL - Tùy chọn)</label>
                                    <input type="text" 
                                           name="{{ $page }}__{{ $locale }}__canonical_url" 
                                           id="{{ $page }}__{{ $locale }}__canonical_url" 
                                           value="{{ $meta ? $meta->canonical_url : '' }}"
                                           placeholder="e.g. https://huecartour.vn/vi/xe"
                                           class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition-colors">
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach

                <!-- Submit Bar -->
                <div class="bg-slate-950 rounded-2xl border border-slate-800 p-4 flex items-center justify-between">
                    <p class="text-[10px] text-slate-500 italic">Lưu ý: Thay đổi sẽ áp dụng trực tiếp cho ngôn ngữ và trang đã chỉnh sửa.</p>
                    <button type="submit" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-600 active:bg-amber-700 text-slate-950 font-bold text-xs rounded-lg transition-colors">
                        Lưu Thay Đổi / Save SEO
                    </button>
                </div>
            </form>
        </div>

    </div>
</x-admin-layout>
