<x-app-layout :meta="$meta">
    <!-- Header Hero -->
    <section class="relative py-16 border-b overflow-hidden" style="background:linear-gradient(135deg,#EAF4FF,#F8FAFC); border-color:#E5E7EB;">
        <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
            <div class="absolute -top-32 -right-32 w-80 h-80 rounded-full opacity-10" style="background:#0B5ED7;"></div>
            <div class="absolute -bottom-24 -left-24 w-64 h-64 rounded-full opacity-10" style="background:#FDBA12;"></div>
        </div>

        <div class="section-container relative z-10 text-center flex flex-col items-center">
            <span class="section-badge mb-3">{{ __('messages.nav.blog') }}</span>
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-[#0F172A]" style="font-family:'Fustat','Schibsted Grotesk',sans-serif;">
                {{ __('messages.blog_page.title') }}
            </h1>
            <p class="text-sm sm:text-base text-gray-600 mt-3 max-w-xl leading-relaxed">
                {{ __('messages.blog_page.subtitle') }}
            </p>
        </div>
    </section>

    <!-- Blog Posts Grid -->
    <section class="py-16 bg-gray-50">
        <div class="section-container">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($posts as $post)
                    @php
                        $locale = app()->getLocale();
                        $showRoute = route($locale === 'vi' ? 'blog.show' : "{$locale}.blog.show", ['post' => $post->slug]);
                    @endphp
                    <article class="card flex flex-col h-full bg-white border border-gray-200 rounded-2xl overflow-hidden hover:border-[#0B5ED7] transition-all duration-300 group shadow-md"
                             data-aos="fade-up" 
                             data-aos-delay="{{ $loop->index * 50 }}">
                        <!-- Cover Image -->
                        <div class="relative aspect-[16/10] overflow-hidden bg-gray-100">
                            <img src="{{ $post->getCoverImageUrl() }}" 
                                 alt="{{ $post->getTranslatedTitle() }}" 
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" 
                                 loading="lazy">
                        </div>

                        <!-- Card Body -->
                        <div class="p-6 flex flex-col flex-1 gap-4">
                            <div>
                                <!-- Date & Views -->
                                <div class="flex items-center justify-between text-xs text-gray-500 font-semibold mb-2">
                                    <span>📅 {{ $post->published_at ? $post->published_at->format('d/m/Y') : '' }}</span>
                                    <span>👁️ {{ __('messages.blog_page.views', ['count' => $post->view_count]) }}</span>
                                </div>
                                <!-- Title -->
                                <h3 class="text-base font-extrabold text-[#0F172A] group-hover:text-[#0B5ED7] transition-colors line-clamp-2">
                                    <a href="{{ $showRoute }}">{{ $post->getTranslatedTitle() }}</a>
                                </h3>
                            </div>
                            
                            <!-- Excerpt -->
                            <p class="text-xs sm:text-sm text-gray-600 leading-relaxed line-clamp-3">
                                {{ $post->getTranslatedExcerpt() }}
                            </p>

                            <!-- Read more link -->
                            <div class="mt-auto pt-4 border-t border-gray-100">
                                <a href="{{ $showRoute }}" class="text-xs font-bold text-[#0B5ED7] group-hover:text-[#0847B0] transition-colors flex items-center gap-1.5">
                                    <span>{{ __('messages.blog_page.read_more') }}</span>
                                    <span class="group-hover:translate-x-1 transition-transform duration-200">&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($posts->hasPages())
                <div class="mt-12 flex justify-center">
                    {{ $posts->links() }}
                </div>
            @endif
        </div>
    </section>

    <!-- Global CTA -->
    <x-contact-cta />
</x-app-layout>
