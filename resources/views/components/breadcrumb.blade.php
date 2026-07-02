@props(['items' => []])

@php
    $locale = app()->getLocale();
    $homeUrl = route($locale === 'vi' ? 'home' : "{$locale}.home");
@endphp

<nav class="flex px-4 py-3 text-xs sm:text-sm text-slate-400 max-w-7xl mx-auto w-full select-none" aria-label="Breadcrumb">
    <ol class="inline-flex items-center space-x-1 md:space-x-2" itemscope itemtype="https://schema.org/BreadcrumbList">
        
        <!-- Home item -->
        <li class="inline-flex items-center" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
            <a href="{{ $homeUrl }}" 
               class="inline-flex items-center text-slate-400 hover:text-white transition-colors duration-200"
               itemprop="item">
                <span class="mr-1.5 text-xs">🏠</span>
                <span itemprop="name">{{ __('messages.nav.home') }}</span>
            </a>
            <meta itemprop="position" content="1" />
        </li>

        <!-- Custom items -->
        @foreach($items as $index => $item)
            @php
                $position = $index + 2;
                $isLast = $loop->last;
            @endphp
            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                <div class="flex items-center">
                    <span class="mx-1 text-slate-600 font-bold select-none">/</span>
                    @if($isLast || empty($item['url']))
                        <span class="text-slate-200 font-semibold line-clamp-1" itemprop="name">
                            {{ $item['name'] }}
                        </span>
                        <!-- Hidden meta to keep schema validator happy -->
                        @if(!empty($item['url']))
                            <meta itemprop="item" content="{{ $item['url'] }}" />
                        @endif
                    @else
                        <a href="{{ $item['url'] }}" 
                           class="text-slate-400 hover:text-white transition-colors duration-200 line-clamp-1"
                           itemprop="item">
                            <span itemprop="name">{{ $item['name'] }}</span>
                        </a>
                    @endif
                    <meta itemprop="position" content="{{ $position }}" />
                </div>
            </li>
        @endforeach

    </ol>
</nav>
