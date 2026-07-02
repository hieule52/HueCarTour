@php
    $locale = app()->getLocale();

    $getRoute = function($name, $params = []) use ($locale) {
        $routeName = $locale === 'vi' ? $name : "{$locale}.{$name}";
        try { return route($routeName, $params); } catch (\Exception $e) { return route('home'); }
    };

    $getLanguageUrl = function($code) use ($locale) {
        $segments = request()->segments();
        $supportedLocales = ['en', 'ko', 'ja', 'zh-cn', 'zh-tw'];
        if (count($segments) > 0 && in_array($segments[0], $supportedLocales)) {
            array_shift($segments);
        }
        $cleanPath = implode('/', $segments);
        if ($code === 'vi') return url($cleanPath ?: '/');
        return url($code . '/' . $cleanPath);
    };

    $navItems = [
        ['name' => __('messages.nav.home'),     'route' => 'home'],
        ['name' => __('messages.nav.vehicles'),  'route' => 'vehicles.index'],
        ['name' => __('messages.nav.tours'),     'route' => 'tours.index'],
        ['name' => __('messages.nav.spa'),       'route' => 'spa.index'],
        ['name' => __('messages.nav.contact'),   'route' => 'contact.index'],
    ];

    $languages = [
        'vi'    => ['name' => 'Tiếng Việt', 'flag' => '🇻🇳'],
        'en'    => ['name' => 'English',    'flag' => '🇺🇸'],
        'ko'    => ['name' => '한국어',     'flag' => '🇰🇷'],
        'ja'    => ['name' => '日本語',     'flag' => '🇯🇵'],
        'zh-cn' => ['name' => '简体中文',   'flag' => '🇨🇳'],
        'zh-tw' => ['name' => '繁體中文',   'flag' => '🇹🇼'],
    ];

    $phone  = \App\Models\Setting::get('phone', env('COMPANY_PHONE', '+84 364 483 597'));
    $phone2 = \App\Models\Setting::get('phone2', env('COMPANY_PHONE2', '+84 566 075 075'));
    $zalo   = env('COMPANY_ZALO', '84364483597');
@endphp

<header id="main-header"
        class="fixed top-0 left-0 right-0 z-40 transition-all duration-300"
        style="background:rgba(255,255,255,0.96); backdrop-filter:blur(20px); -webkit-backdrop-filter:blur(20px); border-bottom:1px solid #E5E7EB;"
        x-data="{ mobileOpen: false, langOpen: false, currencyOpen: false }">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-18" style="height:72px;">

            {{-- Logo --}}
            <a href="{{ $getRoute('home') }}" class="flex items-center gap-2 group flex-shrink-0">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center shadow-md"
                     style="background:linear-gradient(135deg,#0B5ED7,#60A5FA);">
                    <span class="text-white font-black text-sm">HC</span>
                </div>
                <div class="leading-tight">
                    <span class="text-xl font-black tracking-tight" style="color:#0B5ED7;">HUECAR</span><span class="text-xl font-black tracking-tight" style="color:#FDBA12;">TOUR</span>
                    <div class="text-[10px] font-semibold" style="color:#64748B; margin-top:-2px;">Xe Du Lịch Huế 24/7</div>
                </div>
            </a>

            {{-- Desktop Navigation --}}
            <nav class="hidden lg:flex items-center gap-1">
                @foreach($navItems as $item)
                    @php
                        $isActive = request()->routeIs($locale === 'vi' ? $item['route'] : "{$locale}.{$item['route']}");
                    @endphp
                    <a href="{{ $getRoute($item['route']) }}"
                       class="px-3 py-2 rounded-xl text-sm font-semibold transition-all duration-200 {{ $isActive ? 'text-[#0B5ED7] bg-[#EAF4FF]' : 'text-[#64748B] hover:text-[#0B5ED7] hover:bg-[#F8FAFC]' }}">
                        {{ $item['name'] }}
                    </a>
                @endforeach
            </nav>

            {{-- Right Controls --}}
            <div class="hidden lg:flex items-center gap-3">

                {{-- Currency Switcher --}}
                <div class="relative" @click.away="currencyOpen = false">
                    <button @click="currencyOpen = !currencyOpen"
                            class="flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold border transition-all"
                            style="border-color:#E5E7EB; color:#64748B; background:#F8FAFC;">
                        <span x-text="$store.currency.current">VND</span>
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="currencyOpen" x-cloak x-transition
                         class="absolute right-0 mt-2 w-24 rounded-2xl bg-white border shadow-xl p-1.5 z-50"
                         style="border-color:#E5E7EB; box-shadow:0 8px 32px rgba(15,23,42,0.12);">
                        <template x-for="curr in ['VND','USD','EUR','JPY','KRW','CNY','THB']">
                            <button @click="$store.currency.set(curr); currencyOpen = false"
                                    class="w-full text-left px-3 py-1.5 rounded-lg text-xs font-bold transition-colors"
                                    :class="$store.currency.current === curr ? 'bg-[#EAF4FF] text-[#0B5ED7]' : 'text-[#64748B] hover:bg-gray-50'"
                                    x-text="curr">
                            </button>
                        </template>
                    </div>
                </div>

                {{-- Language Switcher --}}
                <div class="relative" @click.away="langOpen = false">
                    <button @click="langOpen = !langOpen"
                            class="flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold border transition-all"
                            style="border-color:#E5E7EB; color:#64748B; background:#F8FAFC;">
                        <span>{{ $languages[$locale]['flag'] }}</span>
                        <span>{{ $languages[$locale]['name'] }}</span>
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="langOpen" x-cloak x-transition
                         class="absolute right-0 mt-2 w-40 rounded-2xl bg-white border shadow-xl p-1.5 z-50"
                         style="border-color:#E5E7EB; box-shadow:0 8px 32px rgba(15,23,42,0.12);">
                        @foreach($languages as $code => $lang)
                            <a href="{{ $getLanguageUrl($code) }}"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-bold transition-colors {{ $locale === $code ? 'bg-[#EAF4FF] text-[#0B5ED7]' : 'text-[#64748B] hover:bg-gray-50' }}">
                                <span>{{ $lang['flag'] }}</span>
                                <span>{{ $lang['name'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Phone quick-call --}}
                <a href="tel:{{ str_replace(['+', ' '], '', $phone) }}"
                   class="flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold text-white transition-all shadow-md hover:shadow-lg"
                   style="background:linear-gradient(135deg,#22C55E,#34D978);">
                    <img class="w-5 h-5 object-contain flex-shrink-0" src="{{ asset('assets/icons/icon_call.png') }}" alt="Call"> {{ $phone }}
                </a>

                {{-- Book CTA --}}
                <button @click="$store.contactModal.open('Tư vấn đặt xe')"
                        class="btn-gold !px-5 !py-2.5 !text-sm !rounded-xl">
                    {{ __('messages.buttons.book_now') }}
                </button>
            </div>

            {{-- Mobile controls --}}
            <div class="flex lg:hidden items-center gap-2">
                {{-- Mobile language --}}
                <div class="relative" @click.away="langOpen = false">
                    <button @click="langOpen = !langOpen"
                            class="w-9 h-9 flex items-center justify-center rounded-xl border text-lg"
                            style="border-color:#E5E7EB; background:#F8FAFC;">
                        {{ $languages[$locale]['flag'] }}
                    </button>
                    <div x-show="langOpen" x-cloak x-transition
                         class="absolute right-0 mt-2 w-40 rounded-2xl bg-white border shadow-xl p-1.5 z-50"
                         style="border-color:#E5E7EB;">
                        @foreach($languages as $code => $lang)
                            <a href="{{ $getLanguageUrl($code) }}"
                               class="flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-bold {{ $locale === $code ? 'bg-[#EAF4FF] text-[#0B5ED7]' : 'text-[#64748B] hover:bg-gray-50' }}">
                                <span>{{ $lang['flag'] }}</span><span>{{ $lang['name'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Mobile call button --}}
                <a href="tel:{{ str_replace(['+', ' '], '', $phone) }}"
                   class="w-9 h-9 flex items-center justify-center rounded-xl text-white text-lg"
                   style="background:#22C55E;">
                    <img class="w-5 h-5 object-contain" src="{{ asset('assets/icons/icon_call.png') }}" alt="Call">
                </a>

                {{-- Hamburger --}}
                <button @click="mobileOpen = !mobileOpen"
                        class="w-10 h-10 flex items-center justify-center rounded-xl border text-gray-600 hover:bg-gray-50 transition"
                        style="border-color:#E5E7EB;"
                        aria-label="Menu">
                    <svg x-show="!mobileOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="mobileOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

        </div>
    </div>

    {{-- Mobile Slide-down Menu --}}
    <div x-show="mobileOpen" x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="-translate-y-4 opacity-0"
         x-transition:enter-end="translate-y-0 opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="translate-y-0 opacity-100"
         x-transition:leave-end="-translate-y-4 opacity-0"
         class="lg:hidden border-t py-3 px-4"
         style="background:#fff; border-color:#E5E7EB;">

        <div class="flex flex-col gap-1 mb-4">
            @foreach($navItems as $item)
                @php $isActive = request()->routeIs($locale === 'vi' ? $item['route'] : "{$locale}.{$item['route']}"); @endphp
                <a href="{{ $getRoute($item['route']) }}"
                   @click="mobileOpen = false"
                   class="px-4 py-3 rounded-xl text-sm font-semibold transition {{ $isActive ? 'bg-[#EAF4FF] text-[#0B5ED7]' : 'text-[#64748B] hover:bg-gray-50 hover:text-[#0B5ED7]' }}">
                    {{ $item['name'] }}
                </a>
            @endforeach
        </div>

        {{-- Currency in mobile menu --}}
        <div class="border-t pt-3 pb-1" style="border-color:#E5E7EB;">
            <p class="text-[10px] font-bold uppercase tracking-wider px-1 mb-2" style="color:#94A3B8;">Đơn vị tiền tệ</p>
            <div class="flex flex-wrap gap-1.5 px-1">
                @foreach(['VND','USD','EUR','JPY','KRW','CNY','THB'] as $curr)
                    <button @click="$store.currency.set('{{ $curr }}')"
                            class="px-3 py-1.5 rounded-lg text-xs font-bold border transition"
                            :class="$store.currency.current === '{{ $curr }}' ? 'bg-[#0B5ED7] text-white border-[#0B5ED7]' : 'border-gray-200 text-gray-500 hover:border-blue-300'">
                        {{ $curr }}
                    </button>
                @endforeach
            </div>
        </div>

        <button @click="$store.contactModal.open('Tư vấn & Đặt xe'); mobileOpen = false"
                class="btn-gold w-full text-center mt-3 py-3.5 font-bold rounded-2xl">
            {{ __('messages.buttons.book_now') }} 🚗
        </button>
    </div>
</header>

{{-- Spacer --}}
<div style="height:72px;"></div>
