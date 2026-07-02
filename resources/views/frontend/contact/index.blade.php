@php
    $locale = app()->getLocale();
    $phone  = \App\Models\Setting::get('phone', env('COMPANY_PHONE', '+84 364 483 597'));
    $phone2 = \App\Models\Setting::get('phone2', env('COMPANY_PHONE2', '+84 566 075 075'));
    $zalo   = env('COMPANY_ZALO', '84364483597');
    $address = \App\Models\Setting::get('address', env('COMPANY_ADDRESS', '147 Phùng Quán, phường Thanh Thủy, TP Huế'));
    $email   = \App\Models\Setting::get('email', env('COMPANY_EMAIL', 'contact@huecartour.vn'));
@endphp

<x-app-layout :meta="$meta">
    <!-- Header Hero -->
    <section class="relative py-16 border-b overflow-hidden" style="background:linear-gradient(135deg,#EAF4FF,#F8FAFC); border-color:#E5E7EB;">
        <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
            <div class="absolute -top-32 -right-32 w-80 h-80 rounded-full opacity-10" style="background:#0B5ED7;"></div>
            <div class="absolute -bottom-24 -left-24 w-64 h-64 rounded-full opacity-10" style="background:#FDBA12;"></div>
        </div>

        <div class="section-container relative z-10 text-center flex flex-col items-center">
            <span class="section-badge mb-3">{{ __('messages.nav.contact') }}</span>
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-[#0F172A]" style="font-family:'Fustat','Schibsted Grotesk',sans-serif;">
                {{ __('messages.contact_page.title') }}
            </h1>
            <p class="text-sm sm:text-base text-gray-600 mt-3 max-w-xl leading-relaxed">
                {{ __('messages.contact_page.subtitle') }}
            </p>
        </div>
    </section>

    <!-- Main Grid -->
    <section class="py-16 bg-white">
        <div class="section-container">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                
                <!-- Left: Contact Details and Info -->
                <div class="lg:col-span-5 flex flex-col gap-8">
                    
                    <!-- Direct details -->
                    <div class="flex flex-col gap-5">
                        <h2 class="text-xl sm:text-2xl font-bold" style="color:#0F172A;">Thông tin liên hệ</h2>
                        
                        <div class="flex flex-col gap-3">
                            <!-- Phone -->
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}"
                               class="flex items-center gap-4 p-4 rounded-2xl border bg-white hover:shadow-md transition-all group" style="border-color:#E5E7EB;">
                                <img class="w-8 h-8 object-contain flex-shrink-0" src="{{ asset('assets/icons/icon_call.png') }}?v=3" alt="Call">
                                <div>
                                    <span class="block text-[11px] text-gray-400 font-semibold uppercase tracking-wide">Hotline 24/7</span>
                                    <span class="font-bold text-[#0B5ED7] text-base group-hover:underline">{{ $phone }}</span>
                                </div>
                            </a>

                            <!-- Zalo -->
                            <a href="https://zalo.me/{{ preg_replace('/[^0-9]/', '', $zalo) }}" target="_blank" rel="noopener"
                               class="flex items-center gap-4 p-4 rounded-2xl border bg-white hover:shadow-md transition-all group" style="border-color:#E5E7EB;">
                                <img class="w-8 h-8 object-contain flex-shrink-0" src="{{ asset('assets/icons/iconzalo.png') }}?v=3" alt="Zalo">
                                <div>
                                    <span class="block text-[11px] text-gray-400 font-semibold uppercase tracking-wide">Zalo chat</span>
                                    <span class="font-bold text-[#0B5ED7] text-base group-hover:underline">Chat hỗ trợ nhanh</span>
                                </div>
                            </a>

                            <!-- Email -->
                            <a href="mailto:{{ $email }}"
                               class="flex items-center gap-4 p-4 rounded-2xl border bg-white hover:shadow-md transition-all group" style="border-color:#E5E7EB;">
                                <span class="w-8 h-8 rounded-xl flex items-center justify-center flex-shrink-0 text-xl bg-[#FEF3C7]">
                                    ✉️
                                </span>
                                <div>
                                    <span class="block text-[11px] text-gray-400 font-semibold uppercase tracking-wide">Email</span>
                                    <span class="font-bold text-[#0B5ED7] text-sm group-hover:underline">{{ $email }}</span>
                                </div>
                            </a>

                            <!-- Address -->
                            <div class="flex items-center gap-4 p-4 rounded-2xl border bg-white" style="border-color:#E5E7EB;">
                                <img class="w-8 h-8 object-contain flex-shrink-0" src="{{ asset('assets/icons/icon_map.png') }}?v=3" alt="Map">
                                <div>
                                    <span class="block text-[11px] text-gray-400 font-semibold uppercase tracking-wide">Địa chỉ</span>
                                    <span class="font-semibold text-gray-800 text-sm leading-relaxed">{{ $address }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Chat platforms -->
                    <div class="p-5 rounded-2xl border bg-[#F8FAFC] flex flex-col gap-4" style="border-color:#E5E7EB;">
                        <h4 class="font-bold text-gray-700 text-sm">Nền tảng chat khác</h4>
                        <div class="flex gap-3">
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $phone) }}" target="_blank" rel="noopener"
                               class="flex items-center gap-2 px-4 py-2.5 rounded-xl font-bold text-white text-xs transition-all hover:scale-105 active:scale-95"
                               style="background:#25D366;">
                                <img class="w-5 h-5 object-contain" src="{{ asset('assets/icons/icon_whatapps.png') }}?v=3" alt="WhatsApp">
                                <span>WhatsApp</span>
                            </a>
                            <a href="https://zalo.me/{{ preg_replace('/[^0-9]/', '', $zalo) }}" target="_blank" rel="noopener"
                               class="flex items-center gap-2 px-4 py-2.5 rounded-xl font-bold text-white text-xs transition-all hover:scale-105 active:scale-95"
                               style="background:#0068FF;">
                                <img class="w-5 h-5 object-contain" src="{{ asset('assets/icons/iconzalo.png') }}?v=3" alt="Zalo">
                                <span>Zalo</span>
                            </a>
                            <a href="https://m.me/HueCarTour" target="_blank" rel="noopener"
                               class="flex items-center gap-2 px-4 py-2.5 rounded-xl font-bold text-white text-xs transition-all hover:scale-105 active:scale-95"
                               style="background:linear-gradient(135deg,#0084FF,#A44CC4);">
                                <img class="w-5 h-5 object-contain" src="{{ asset('assets/icons/icon_messenger.png') }}?v=3" alt="Messenger">
                                <span>Messenger</span>
                            </a>
                        </div>
                    </div>

                </div>

                <!-- Right: Booking Form -->
                <div class="lg:col-span-7">
                    <div class="card p-8 bg-white border border-gray-200 rounded-3xl relative shadow-md">
                        <h2 class="text-xl sm:text-2xl font-bold mb-6" style="color:#0F172A;">
                            {{ __('messages.contact_page.form_title') }}
                        </h2>

                        <!-- Banners -->
                        @if(session('success'))
                            <div class="p-4 mb-6 rounded-xl bg-green-50 border border-green-200 text-green-700 text-xs sm:text-sm font-semibold flex items-center gap-2">
                                <span>✅</span>
                                <span>{{ session('success') }}</span>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="p-4 mb-6 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs sm:text-sm font-semibold flex items-center gap-2">
                                <span>❌</span>
                                <span>{{ session('error') }}</span>
                            </div>
                        @endif

                        <!-- Form -->
                        <form action="{{ route($locale === 'vi' ? 'contact.store' : "{$locale}.contact.store") }}" 
                              method="POST" 
                              class="flex flex-col gap-5">
                             @csrf

                            <!-- Name -->
                            <div>
                                <label for="name" class="form-label">{{ __('messages.contact_page.name') }} <span class="text-red-500">*</span></label>
                                <input type="text" 
                                       name="name" 
                                       id="name" 
                                       value="{{ old('name') }}" 
                                       class="form-input @error('name') border-red-500 @enderror" 
                                       required 
                                       placeholder="Nguyen Van A">
                                @error('name')
                                    <span class="text-xs text-red-500 font-semibold mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Phone -->
                            <div>
                                <label for="phone" class="form-label">{{ __('messages.contact_page.phone') }} <span class="text-red-500">*</span></label>
                                <input type="text" 
                                       name="phone" 
                                       id="phone" 
                                       value="{{ old('phone') }}" 
                                       class="form-input @error('phone') border-red-500 @enderror" 
                                       required 
                                       placeholder="0905 123 456">
                                @error('phone')
                                    <span class="text-xs text-red-500 font-semibold mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email" class="form-label">{{ __('messages.contact_page.email') }}</label>
                                <input type="email" 
                                       name="email" 
                                       id="email" 
                                       value="{{ old('email') }}" 
                                       class="form-input @error('email') border-red-500 @enderror" 
                                       placeholder="email@example.com">
                                @error('email')
                                    <span class="text-xs text-red-500 font-semibold mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Message -->
                            <div>
                                <label for="message" class="form-label">{{ __('messages.contact_page.message') }} <span class="text-red-500">*</span></label>
                                <textarea name="message" 
                                          id="message" 
                                          rows="5" 
                                          class="form-input @error('message') border-red-500 @enderror" 
                                          required 
                                          placeholder="Vui lòng cho biết lộ trình, ngày giờ khởi hành, loại xe mong muốn...">{{ old('message') }}</textarea>
                                @error('message')
                                    <span class="text-xs text-red-500 font-semibold mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Submit -->
                            <button type="submit" 
                                    class="btn-gold w-full py-4 text-sm font-bold uppercase tracking-wider mt-2">
                                {{ __('messages.buttons.send_message') }}
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Accordion FAQs for Booking Support -->
    <section class="py-16 bg-gray-50 border-t" style="border-color:#E5E7EB;" x-data="{ activeFaq: null }">
        <div class="section-container max-w-4xl">
            <div class="text-center flex flex-col items-center mb-10">
                <span class="section-badge">Booking FAQ</span>
                <h3 class="text-lg sm:text-xl md:text-2xl font-bold mt-2" style="color:#0F172A;">Hỗ trợ đặt xe & Tư vấn</h3>
            </div>

            <div class="flex flex-col gap-4">
                @foreach($faqs as $faq)
                    <div class="faq-item" :class="activeFaq === {{ $faq->id }} ? 'active' : ''">
                        <button @click="activeFaq === {{ $faq->id }} ? activeFaq = null : activeFaq = {{ $faq->id }}" 
                                class="faq-btn">
                            <span>{{ $faq->getTranslatedQuestion() }}</span>
                            <span x-text="activeFaq === {{ $faq->id }} ? '−' : '+'" class="text-lg font-mono"></span>
                        </button>
                        <div x-show="activeFaq === {{ $faq->id }}" 
                             x-transition 
                             x-cloak 
                             class="faq-answer">
                            {!! $faq->getTranslatedAnswer() !!}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-app-layout>
