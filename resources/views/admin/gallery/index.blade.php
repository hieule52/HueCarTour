<x-admin-layout>
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-black text-white">Thư Viện Ảnh</h1>
            <p class="text-xs text-slate-500 mt-1">Quản lý ảnh trong thư viện ảnh của website</p>
        </div>
        <a href="{{ route('admin.gallery.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-amber-400 text-slate-950 text-sm font-bold hover:bg-amber-300 transition-colors">
            <span>+</span> Thêm ảnh
        </a>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
        @forelse($images as $image)
            <div class="relative group rounded-xl overflow-hidden border border-slate-800 bg-slate-950">
                <img src="{{ $image->getImageUrlAttribute() }}" alt="{{ $image->title ?? 'Gallery' }}"
                     class="w-full h-32 object-cover transition-transform duration-300 group-hover:scale-105">
                <div class="absolute inset-0 bg-slate-950/80 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center gap-2 p-2">
                    <a href="{{ route('admin.gallery.edit', $image) }}"
                       class="w-full text-center py-1.5 rounded-lg bg-blue-500/20 text-blue-400 text-xs font-bold border border-blue-500/30 hover:bg-blue-500/30 transition-colors">
                        Sửa
                    </a>
                    <form action="{{ route('admin.gallery.destroy', $image) }}" method="POST"
                          onsubmit="return confirm('Xóa ảnh này?')" class="w-full">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full py-1.5 rounded-lg bg-rose-500/20 text-rose-400 text-xs font-bold border border-rose-500/30 hover:bg-rose-500/30 transition-colors">
                            Xóa
                        </button>
                    </form>
                </div>
                @if($image->category)
                    <div class="absolute bottom-0 left-0 right-0 px-2 py-1 bg-gradient-to-t from-slate-950">
                        <span class="text-[9px] text-slate-400 font-semibold">{{ $image->category }}</span>
                    </div>
                @endif
            </div>
        @empty
            <div class="col-span-full py-16 text-center text-slate-500">
                Chưa có ảnh nào trong thư viện.
                <a href="{{ route('admin.gallery.create') }}" class="text-amber-400 hover:underline ml-1">Thêm ảnh đầu tiên</a>
            </div>
        @endforelse
    </div>

    @if($images->hasPages())
        <div class="mt-8">{{ $images->links() }}</div>
    @endif
</x-admin-layout>
