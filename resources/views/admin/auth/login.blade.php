<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS Đăng Nhập - HueCarTour</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/admin.css'])
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-slate-900 border border-slate-800 rounded-3xl p-8 shadow-2xl relative">
        <div class="text-center mb-8">
            <span class="text-xs font-extrabold uppercase tracking-widest text-amber-400 bg-amber-400/5 px-3 py-1 rounded-full border border-amber-400/20">
                HueCarTour
            </span>
            <h1 class="text-2xl font-black text-white mt-4">Hệ Thống CMS</h1>
            <p class="text-xs text-slate-500 mt-1">Vui lòng đăng nhập tài khoản quản trị</p>
        </div>

        @if(session('success'))
            <div class="p-3 mb-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-semibold text-center">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.login.post') }}" method="POST" class="flex flex-col gap-4">
            @csrf

            <!-- Email -->
            <div>
                <label for="email" class="block text-xs font-bold uppercase text-slate-400 mb-2">Địa chỉ Email</label>
                <input type="email" 
                       name="email" 
                       id="email" 
                       value="{{ old('email') }}" 
                       required 
                       class="w-full rounded-xl bg-slate-950 border border-slate-850 px-4 py-3 text-sm text-white placeholder-slate-650 focus:border-amber-400 focus:outline-none transition-colors"
                       placeholder="admin@huecartour.vn">
                @error('email')
                    <span class="text-xs text-rose-400 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-xs font-bold uppercase text-slate-400 mb-2">Mật khẩu</label>
                <input type="password" 
                       name="password" 
                       id="password" 
                       required 
                       class="w-full rounded-xl bg-slate-950 border border-slate-850 px-4 py-3 text-sm text-white placeholder-slate-650 focus:border-amber-400 focus:outline-none transition-colors"
                       placeholder="••••••••">
                @error('password')
                    <span class="text-xs text-rose-400 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Remember me -->
            <div class="flex items-center justify-between text-xs text-slate-500 mt-1">
                <label class="flex items-center gap-2 cursor-pointer select-none">
                    <input type="checkbox" name="remember" class="rounded bg-slate-950 border-slate-800 text-amber-500 focus:ring-transparent">
                    <span>Ghi nhớ đăng nhập</span>
                </label>
            </div>

            <!-- Submit -->
            <button type="submit" 
                    class="w-full rounded-xl bg-amber-400 hover:bg-amber-500 text-slate-950 font-bold py-3 text-sm transition-colors mt-2">
                Đăng Nhập
            </button>
        </form>
    </div>

</body>
</html>
