<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">

    {{-- Google Fonts: Multi-language support (Vietnamese, Korean, Japanese, Chinese) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700;800;900&family=Noto+Sans:wght@400;500;600;700;800;900&family=Noto+Sans+KR:wght@400;500;600;700;800;900&family=Noto+Sans+JP:wght@400;500;600;700;800;900&family=Noto+Sans+SC:wght@400;500;600;700;800;900&family=Noto+Sans+TC:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    {{-- SEO Meta Tags --}}
    @isset($meta)
        <x-seo-head :meta="$meta" />
    @else
        <title>HueCarTour – Dịch Vụ Xe Du Lịch Huế Chuyên Nghiệp 24/7</title>
        <meta name="description" content="HueCarTour – Thuê xe VinFast VF5, Limo Green, Ford Transit cùng tài xế tại Huế, Đà Nẵng, Hội An, Quảng Trị. Giá hợp lý, phục vụ 24/24.">
    @endisset

    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    {{-- Vite CSS & JS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')

    <style>
        [x-cloak] { display: none !important; }
        html, body {
            font-family: 'Be Vietnam Pro', 'Inter', 'Noto Sans', 'Noto Sans KR', 'Noto Sans JP', 'Noto Sans SC', 'Noto Sans TC', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        h1, h2, h3, .hero-title {
            font-family: 'Be Vietnam Pro', 'Inter', 'Noto Sans', sans-serif;
            letter-spacing: -0.04em;
        }
    </style>
</head>
<body class="antialiased" style="background:#F8FAFC; color:#0F172A;">

    {{-- Navbar --}}
    <x-navbar />

    {{-- Main Content --}}
    {{-- Hero pages (.hero-fullscreen) handle their own top padding via pt-24/28/32 --}}
    {{-- Other pages need the 68px spacer below the fixed navbar --}}
    <main class="min-h-screen pb-24 md:pb-0" id="main-content">
        <div class="non-hero-spacer" style="height:68px;" aria-hidden="true"></div>
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <x-footer />

    {{-- Sticky Mobile Bottom Contact Bar --}}
    <x-mobile-bottom-nav />

    {{-- Global Lightbox --}}
    <div x-data x-show="$store.lightbox.open"
         class="fixed inset-0 z-[100] bg-black/90 flex flex-col items-center justify-center p-4 select-none"
         x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         @keydown.window.escape="$store.lightbox.close()">

        <div class="absolute inset-0 cursor-zoom-out" @click="$store.lightbox.close()"></div>

        <button @click="$store.lightbox.close()"
                class="absolute top-5 right-5 z-10 w-12 h-12 rounded-full bg-white/10 border border-white/20 text-white text-2xl hover:bg-white/20 transition flex items-center justify-center"
                aria-label="Đóng">✕</button>

        <button @click="$store.lightbox.prev()"
                class="absolute left-3 md:left-8 top-1/2 -translate-y-1/2 z-10 w-12 h-12 rounded-full bg-white/10 border border-white/20 text-white text-2xl hover:bg-white/20 transition flex items-center justify-center"
                aria-label="Ảnh trước">&#8249;</button>

        <button @click="$store.lightbox.next()"
                class="absolute right-3 md:right-8 top-1/2 -translate-y-1/2 z-10 w-12 h-12 rounded-full bg-white/10 border border-white/20 text-white text-2xl hover:bg-white/20 transition flex items-center justify-center"
                aria-label="Ảnh tiếp">&#8250;</button>

        <div class="relative max-w-5xl max-h-[85vh] z-10 flex items-center justify-center pointer-events-none">
            <img :src="$store.lightbox.images[$store.lightbox.current]"
                 class="max-w-full max-h-[80vh] object-contain rounded-2xl shadow-2xl border border-white/10"
                 alt="Gallery">
        </div>

        <div class="absolute bottom-5 left-1/2 -translate-x-1/2 z-10 px-4 py-1.5 rounded-full bg-black/60 text-white/80 text-sm font-semibold">
            <span x-text="$store.lightbox.current + 1"></span> / <span x-text="$store.lightbox.images.length"></span>
        </div>
    </div>

    {{-- Global Contact Modal --}}
    <x-contact-modal />

    @stack('scripts')
</body>
</html>
