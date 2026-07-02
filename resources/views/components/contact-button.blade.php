@props([
    'type',
    'href',
    'label' => null,
])

@php
    $isExternal = in_array($type, ['zalo', 'messenger', 'whatsapp', 'map']);
    
    $bgStyles = match($type) {
        'phone' => 'background-color: #22C55E; color: #FFFFFF;',
        'zalo' => 'background-color: #0068FF; color: #FFFFFF;',
        'messenger' => 'background: linear-gradient(135deg, #0084FF, #A44CC4); color: #FFFFFF;',
        'whatsapp' => 'background-color: #25D366; color: #FFFFFF;',
        'map' => 'background-color: #EF4444; color: #FFFFFF;',
        default => 'background-color: #64748B; color: #FFFFFF;'
    };
@endphp

<a href="{{ $href }}"
   @if($isExternal) target="_blank" rel="noopener" @endif
   {{ $attributes->merge(['class' => 'inline-flex items-center justify-center gap-2 rounded-xl transition duration-200 active:scale-95']) }}
   style="{{ $bgStyles }}">
   
    @if($type === 'phone')
        <img class="w-5 h-5 flex-shrink-0 object-contain rounded bg-white p-0.5 shadow-sm" src="{{ asset('assets/icons/icon_call.png') }}" alt="Phone">
    @elseif($type === 'zalo')
        <img class="w-5 h-5 flex-shrink-0 object-contain rounded bg-white p-0.5 shadow-sm" src="{{ asset('assets/icons/iconzalo.png') }}" alt="Zalo">
    @elseif($type === 'messenger')
        <img class="w-5 h-5 flex-shrink-0 object-contain rounded bg-white p-0.5 shadow-sm" src="{{ asset('assets/icons/icon_messenger.png') }}" alt="Messenger">
    @elseif($type === 'whatsapp')
        <img class="w-5 h-5 flex-shrink-0 object-contain rounded bg-white p-0.5 shadow-sm" src="{{ asset('assets/icons/icon_whatapps.png') }}" alt="WhatsApp">
    @elseif($type === 'map')
        <img class="w-5 h-5 flex-shrink-0 object-contain rounded bg-white p-0.5 shadow-sm" src="{{ asset('assets/icons/icon_map.png') }}" alt="Map">
    @endif
    
    @if($label)
        <span>{{ $label }}</span>
    @endif
</a>
