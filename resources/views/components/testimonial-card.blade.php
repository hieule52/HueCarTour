@props(['testimonial'])

<div class="review-card flex flex-col h-full">
    {{-- Stars --}}
    <div class="flex gap-0.5 mb-3">
        @for($i = 0; $i < 5; $i++)
        <svg class="w-4 h-4 {{ $i < $testimonial->rating ? 'text-yellow-400' : 'text-gray-200' }}"
             fill="currentColor" viewBox="0 0 20 20">
            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
        </svg>
        @endfor
    </div>

    {{-- Content --}}
    <p class="text-sm leading-relaxed flex-1 mb-4" style="color:#374151;">
        "{{ $testimonial->getTranslatedContent() }}"
    </p>

    {{-- Customer --}}
    <div class="flex items-center gap-3 pt-4 border-t" style="border-color:#F1F5F9;">
        {{-- Avatar initial --}}
        <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-white flex-shrink-0 text-sm"
             style="background:linear-gradient(135deg,#0B5ED7,#60A5FA);">
            {{ mb_substr($testimonial->customer_name, 0, 1) }}
        </div>
        <div class="min-w-0">
            <div class="font-bold text-sm truncate" style="color:#0F172A;">
                {{ $testimonial->customer_name }}
            </div>
            <div class="text-[11px]" style="color:#94A3B8;">
                {{ $testimonial->customer_nationality }}
            </div>
        </div>
        @if($testimonial->service_type)
        <div class="ml-auto flex-shrink-0">
            <span class="text-[10px] px-2 py-1 rounded-full font-bold"
                  style="background:#EAF4FF; color:#0B5ED7;">
                {{ $testimonial->service_type === 'vehicle' ? '🚗 Xe' : '🗺️ Tour' }}
            </span>
        </div>
        @endif
    </div>
</div>
