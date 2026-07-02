@props(['meta'])

<title>{{ $meta['title'] }}</title>
<meta name="description" content="{{ $meta['description'] }}">
<meta name="keywords" content="{{ $meta['keywords'] }}">

<!-- Open Graph / Facebook -->
<meta property="og:type" content="website">
<meta property="og:title" content="{{ $meta['og_title'] }}">
<meta property="og:description" content="{{ $meta['og_description'] }}">
<meta property="og:image" content="{{ $meta['og_image'] }}">
<meta property="og:url" content="{{ $meta['canonical'] }}">
<meta property="og:site_name" content="{{ $meta['site_name'] }}">

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $meta['og_title'] }}">
<meta name="twitter:description" content="{{ $meta['og_description'] }}">
<meta name="twitter:image" content="{{ $meta['og_image'] }}">

<link rel="canonical" href="{{ $meta['canonical'] }}">

@php
    $segment = request()->segment(1);
    $supportedLocales = ['vi', 'en', 'ko', 'ja', 'zh-cn', 'zh-tw'];
    
    // Extract clean path without language prefix
    if (in_array($segment, $supportedLocales)) {
        $segments = request()->segments();
        array_shift($segments);
        $cleanPath = implode('/', $segments);
    } else {
        $cleanPath = request()->path();
    }
    $cleanPath = ltrim($cleanPath, '/');
@endphp

<!-- Alternate Languages -->
<link rel="alternate" hreflang="vi" href="{{ url($cleanPath) }}">
@foreach($supportedLocales as $loc)
    @if($loc !== 'vi')
        <link rel="alternate" hreflang="{{ $loc }}" href="{{ url($loc . '/' . $cleanPath) }}">
    @endif
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ url($cleanPath) }}">

@if(!empty($meta['schema']))
    <script type="application/ld+json">
        {!! is_array($meta['schema']) ? json_encode($meta['schema'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : $meta['schema'] !!}
    </script>
@endif
