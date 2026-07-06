<x-app-layout :meta="$meta">
    <!-- Header Hero -->
    <section class="relative py-16 border-b overflow-hidden" style="background:linear-gradient(135deg,#EAF4FF,#F8FAFC); border-color:#E5E7EB;">
        <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
            <div class="absolute -top-32 -right-32 w-80 h-80 rounded-full opacity-10" style="background:#0B5ED7;"></div>
            <div class="absolute -bottom-24 -left-24 w-64 h-64 rounded-full opacity-10" style="background:#FDBA12;"></div>
        </div>

        <div class="section-container relative z-10 text-center flex flex-col items-center">
            <span class="section-badge mb-3">{{ __('messages.nav.tours') }}</span>
            <h1 class="section-title">
                {{ __('messages.tour.title') }}
            </h1>
            <p class="text-sm sm:text-base text-gray-600 mt-3 max-w-xl leading-relaxed">
                {{ __('messages.tour.subtitle') }}
            </p>
        </div>
    </section>

    <!-- Tours Grid -->
    <section class="py-16 bg-gray-50">
        <div class="section-container">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($tours as $tour)
                    <div data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                        <x-tour-card :tour="$tour" />
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($tours->hasPages())
                <div class="mt-12 flex justify-center">
                    {{ $tours->links() }}
                </div>
            @endif

            {{-- Price disclaimer --}}
            <p class="text-center text-xs sm:text-sm mt-8 font-semibold" style="color:#94A3B8;">
                💡 Giá có thể thay đổi theo lịch trình và thời điểm liên hệ.
            </p>
        </div>
    </section>

    <!-- Global CTA -->
    <x-contact-cta />
</x-app-layout>
