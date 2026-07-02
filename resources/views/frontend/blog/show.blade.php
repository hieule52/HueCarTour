@php
    $locale = app()->getLocale();
@endphp

<x-app-layout :meta="$meta">
    <!-- Breadcrumbs -->
    <div class="py-2 border-b" style="background:#F8FAFC; border-color:#E5E7EB;">
        <div class="max-w-7xl mx-auto px-4">
            <x-breadcrumb :items="[
                ['name' => __('messages.nav.blog'), 'url' => route($locale === 'vi' ? 'blog.index' : \"{$locale}.blog.index\")],
                ['name' => $post->getTranslatedTitle(), 'url' => '']
            ]" />
        </div>
    </div>

    <!-- Article Content -->
    <section class="py-12 bg-white">
        <div class="section-container max-w-4xl">
            
            <!-- Article Header -->
            <header class="mb-8">
                <span class="section-badge">
                    {{ $post->category ?? 'Cẩm nang du lịch' }}
                </span>
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold leading-tight mt-4" style="color:#0F172A; font-family:'Fustat','Schibsted Grotesk',sans-serif;">
                    {{ $post->getTranslatedTitle() }}
                </h1>
                
                <div class="flex items-center gap-4 text-xs font-bold uppercase mt-4 py-3 border-y" style="border-color:#E5E7EB; color:#64748B;">
                    <span>📅 {{ $post->published_at ? $post->published_at->format('d/m/Y') : '' }}</span>
                    <span>•</span>
                    <span>✍️ {{ $post->author ?? 'HueCarTour Editor' }}</span>
                    <span>•</span>
                    <span>👁️ {{ __('messages.blog_page.views', ['count' => $post->view_count]) }}</span>
                </div>
            </header>

            <!-- Cover Image -->
            <div class="aspect-[21/9] rounded-2xl overflow-hidden border bg-gray-50 mb-10" style="border-color:#E5E7EB;">
                <img src="{{ $post->getCoverImageUrl() }}" 
                     alt="{{ $post->getTranslatedTitle() }}" 
                     class="w-full h-full object-cover">
            </div>

            <!-- Content Slot -->
            <article class="prose max-w-none text-sm sm:text-base leading-relaxed mb-16" style="color:#374151;">
                {!! $post->getTranslatedContent() !!}
            </article>

            <!-- Social Share icons -->
            <div class="border-t pt-8 mb-16 flex flex-wrap items-center justify-between gap-4" style="border-color:#E5E7EB;">
                <span class="text-xs font-bold uppercase" style="color:#64748B;">Chia sẻ bài viết / Share:</span>
                <div class="flex gap-2">
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" 
                       target="_blank"
                       class="px-4 py-2 rounded-xl bg-gray-50 border hover:bg-blue-600 hover:text-white text-xs font-bold transition-all" style="border-color:#E5E7EB; color:#475569;">
                        Facebook
                    </a>
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}" 
                       target="_blank"
                       class="px-4 py-2 rounded-xl bg-gray-50 border hover:bg-slate-900 hover:text-white text-xs font-bold transition-all" style="border-color:#E5E7EB; color:#475569;">
                        Twitter
                    </a>
                </div>
            </div>

        </div>
    </section>

    <!-- Related Articles -->
    @if($related->count() > 0)
        <section class="py-16 border-t bg-gray-50" style="border-color:#E5E7EB;">
            <div class="section-container">
                <h2 class="text-xl sm:text-2xl font-bold mb-8" style="color:#0F172A;">
                    {{ __('messages.blog_page.related') }}
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    @foreach($related as $relPost)
                        @php
                            $relShowRoute = route($locale === 'vi' ? 'blog.show' : "{$locale}.blog.show", ['post' => $relPost->slug]);
                        @endphp
                        <article class="card flex flex-col h-full bg-white border border-gray-200 rounded-2xl overflow-hidden hover:border-[#0B5ED7] transition-all duration-300 group shadow-md">
                            <!-- Cover -->
                            <div class="aspect-[16/10] overflow-hidden bg-gray-100">
                                <img src="{{ $relPost->getCoverImageUrl() }}" class="w-full h-full object-cover group-hover:scale-105 transition-all duration-300">
                            </div>
                            <!-- Body -->
                            <div class="p-5 flex flex-col flex-1 gap-3">
                                <h3 class="text-sm sm:text-base font-bold group-hover:text-[#0B5ED7] transition-colors line-clamp-2" style="color:#0F172A;">
                                    <a href="{{ $relShowRoute }}">{{ $relPost->getTranslatedTitle() }}</a>
                                </h3>
                                <p class="text-xs text-gray-600 line-clamp-2 leading-relaxed">
                                    {{ $relPost->getTranslatedExcerpt() }}
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-app-layout>
