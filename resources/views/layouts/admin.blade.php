<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS Admin Panel - HueCarTour</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Vite Admin Assets -->
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])

    @stack('styles')
    
    <style>
        body {
            font-family: 'Inter', system-ui, sans-serif;
        }
    </style>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen flex flex-col">

    <!-- Header bar -->
    <header class="bg-slate-950 border-b border-slate-800 h-16 flex items-center justify-between px-6 z-30 sticky top-0">
        <a href="{{ route('admin.dashboard') }}" class="font-extrabold tracking-wider text-amber-400 text-lg">
            HUECAR<span class="text-white">TOUR</span> <span class="text-xs font-semibold px-2 py-0.5 rounded bg-slate-800 text-slate-400 ml-2">CMS</span>
        </a>

        <div class="flex items-center gap-4">
            <span class="text-xs font-medium bg-slate-800 px-3 py-1 rounded-full text-slate-300">
                👤 Administrator
            </span>
            <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="text-xs font-semibold text-rose-400 hover:text-rose-300 transition-colors">
                    Đăng xuất / Logout
                </button>
            </form>
        </div>
    </header>

    <div class="flex-1 flex relative">
        
        <!-- Sidebar Navigation -->
        <aside class="w-64 bg-slate-950 border-r border-slate-800 flex flex-col p-4 gap-2 z-20 shrink-0 hidden md:flex">
            <span class="text-[10px] text-slate-500 font-bold uppercase tracking-wider px-3 mb-2">QUẢN TRỊ NỘI DUNG</span>
            
            <a href="{{ route('admin.dashboard') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-all hover:bg-slate-900 {{ request()->routeIs('admin.dashboard') ? 'bg-amber-400/10 text-amber-400' : 'text-slate-300' }}">
                <span>📊</span> Dashboard
            </a>
            
            <a href="{{ route('admin.vehicles.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-all hover:bg-slate-900 {{ request()->routeIs('admin.vehicles.*') ? 'bg-amber-400/10 text-amber-400' : 'text-slate-300' }}">
                <span>🚗</span> Đội xe / Vehicles
            </a>

            <a href="{{ route('admin.tours.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-all hover:bg-slate-900 {{ request()->routeIs('admin.tours.*') ? 'bg-amber-400/10 text-amber-400' : 'text-slate-300' }}">
                <span>🗺️</span> Tours du lịch
            </a>

            <a href="{{ route('admin.routes.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-all hover:bg-slate-900 {{ request()->routeIs('admin.routes.*') ? 'bg-amber-400/10 text-amber-400' : 'text-slate-300' }}">
                <span>🛣️</span> Tuyến xe phổ biến
            </a>

            <a href="{{ route('admin.spa.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-all hover:bg-slate-900 {{ request()->routeIs('admin.spa.*') ? 'bg-amber-400/10 text-amber-400' : 'text-slate-300' }}">
                <span>✨</span> Auto Spa
            </a>

            <a href="{{ route('admin.blog.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-all hover:bg-slate-900 {{ request()->routeIs('admin.blog.*') ? 'bg-amber-400/10 text-amber-400' : 'text-slate-300' }}">
                <span>📝</span> Tin tức / Blog
            </a>

            <a href="{{ route('admin.gallery.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-all hover:bg-slate-900 {{ request()->routeIs('admin.gallery.*') ? 'bg-amber-400/10 text-amber-400' : 'text-slate-300' }}">
                <span>🖼️</span> Thư viện ảnh
            </a>

            <a href="{{ route('admin.testimonials.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-all hover:bg-slate-900 {{ request()->routeIs('admin.testimonials.*') ? 'bg-amber-400/10 text-amber-400' : 'text-slate-300' }}">
                <span>★</span> Đánh giá khách hàng
            </a>

            <a href="{{ route('admin.faqs.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-all hover:bg-slate-900 {{ request()->routeIs('admin.faqs.*') ? 'bg-amber-400/10 text-amber-400' : 'text-slate-300' }}">
                <span>❓</span> Câu hỏi FAQ
            </a>

            <a href="{{ route('admin.messages.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-all hover:bg-slate-900 {{ request()->routeIs('admin.messages.*') ? 'bg-amber-400/10 text-amber-400' : 'text-slate-300' }}">
                <span>✉️</span> Hộp thư liên hệ
            </a>

            <span class="text-[10px] text-slate-500 font-bold uppercase tracking-wider px-3 mt-6 mb-2">CẤU HÌNH</span>

            <a href="{{ route('admin.settings.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-all hover:bg-slate-900 {{ request()->routeIs('admin.settings.*') ? 'bg-amber-400/10 text-amber-400' : 'text-slate-300' }}">
                <span>⚙️</span> Cài đặt chung
            </a>

            <a href="{{ route('admin.seo.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-all hover:bg-slate-900 {{ request()->routeIs('admin.seo.*') ? 'bg-amber-400/10 text-amber-400' : 'text-slate-300' }}">
                <span>🔍</span> Cấu hình SEO
            </a>
        </aside>

        <!-- Main dashboard content -->
        <main class="flex-1 p-6 md:p-10 overflow-y-auto max-w-full">
            
            <!-- Notifications -->
            @if(session('success'))
                <div class="alert p-4 mb-6 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm font-semibold flex items-center justify-between">
                    <span class="flex items-center gap-2">✅ {{ session('success') }}</span>
                    <button data-dismiss class="text-emerald-400/60 hover:text-emerald-400 text-lg">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert p-4 mb-6 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-400 text-sm font-semibold flex items-center justify-between">
                    <span class="flex items-center gap-2">❌ {{ session('error') }}</span>
                    <button data-dismiss class="text-rose-400/60 hover:text-rose-400 text-lg">&times;</button>
                </div>
            @endif

            {{ $slot }}
        </main>
        
    </div>

    @stack('scripts')
</body>
</html>
