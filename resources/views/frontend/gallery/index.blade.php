<x-app-layout :meta="$meta">
    <!-- Header Hero -->
    <section class="relative py-16 border-b overflow-hidden" style="background:linear-gradient(135deg,#EAF4FF,#F8FAFC); border-color:#E5E7EB;">
        <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
            <div class="absolute -top-32 -right-32 w-80 h-80 rounded-full opacity-10" style="background:#0B5ED7;"></div>
            <div class="absolute -bottom-24 -left-24 w-64 h-64 rounded-full opacity-10" style="background:#FDBA12;"></div>
        </div>

        <div class="section-container relative z-10 text-center flex flex-col items-center">
            <span class="section-badge mb-3">{{ __('messages.nav.gallery') }}</span>
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-[#0F172A]" style="font-family:'Fustat','Schibsted Grotesk',sans-serif;">
                {{ __('messages.gallery_page.title') }}
            </h1>
            <p class="text-sm sm:text-base text-gray-600 mt-3 max-w-xl leading-relaxed">
                {{ __('messages.gallery_page.subtitle') }}
            </p>
        </div>
    </section>

    <!-- Gallery Grid with Alpine Filter -->
    <section class="py-16 bg-white" x-data="{ activeCat: 'all' }">
        <div class="section-container">
            
            <!-- Category Tabs -->
            <div class="flex flex-wrap justify-center gap-2.5 mb-12 select-none">
                <button @click="activeCat = 'all'" 
                        class="px-5 py-2.5 rounded-2xl text-xs font-bold border-2 transition-all duration-200"
                        :class="activeCat === 'all' ? 'bg-[#0B5ED7] border-[#0B5ED7] text-white' : 'bg-white border-gray-200 text-gray-500 hover:border-[#0B5ED7]/35'">
                    {{ __('messages.gallery_page.all') }}
                </button>
                @foreach($categories as $cat)
                    <button @click="activeCat = '{{ $cat }}'" 
                            class="px-5 py-2.5 rounded-2xl text-xs font-bold border-2 transition-all duration-200 capitalize"
                            :class="activeCat === '{{ $cat }}' ? 'bg-[#0B5ED7] border-[#0B5ED7] text-white' : 'bg-white border-gray-200 text-gray-500 hover:border-[#0B5ED7]/35'">
                        {{ $cat }}
                    </button>
                @endforeach
            </div>

            <!-- Photos Grid -->
            @php
                $imgUrls = $gallery->pluck('image_url')->toArray();
            @endphp
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($gallery as $item)
                    <div x-show="activeCat === 'all' || activeCat === '{{ $item->category }}'"
                         x-transition
                         class="relative aspect-square overflow-hidden rounded-2xl bg-gray-50 border border-gray-100 group cursor-zoom-in shadow-md"
                         @click="$store.lightbox.show({!! json_encode($imgUrls) !!}, {{ $loop->index }})">
                        <img src="{{ $item->image_url }}" 
                             alt="{{ $item->title }}" 
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" 
                             loading="lazy">
                        
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-200 p-5 flex flex-col justify-end">
                            <span class="text-[10px] text-yellow-400 font-extrabold uppercase tracking-widest">{{ $item->category }}</span>
                            <h3 class="text-sm font-bold text-white mt-1 leading-tight">{{ $item->title }}</h3>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($gallery->hasPages())
                <div class="mt-12 flex justify-center">
                    {{ $gallery->links() }}
                </div>
            @endif

        </div>
    </section>

    <!-- Global CTA -->
    <x-contact-cta />
</x-app-layout>
