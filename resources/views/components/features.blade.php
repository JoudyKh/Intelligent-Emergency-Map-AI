<!-- ======= Features Section Redesigned ======= -->
<section id="services" class="relative py-24 bg-gradient-to-b from-gray-50 to-white">
    <div class=" w-full  px-6 mx-auto ">
        <!-- العنوان -->
        <div class="text-center mb-16" data-aos="zoom-out">
            <h2 class="text-3xl md:text-4xl font-extrabold text-red-600">
                {{ __('home.features.title') }}
            </h2>
            <p class="text-lg text-gray-600 mt-3 max-w-2xl mx-auto">
                {{ __('home.features.subtitle') }}
            </p>
        </div>

        <div class="w-full flex flex-col lg:flex-row gap-14 items-center justify-center">

        <!-- الصور الجانبية -->
        <div class="relative flex flex-col lg:flex-row gap-4 lg:space-x-10 w-full lg:w-1/2 items-center justify-center" data-aos="fade-left">
            <!-- الصورة الأولى -->
            <img src="{{ Vite::asset('resources/assets/images/map1.png') }}"
                alt="Mobile App"
                class="max-w-xs lg:w-[200px] xl:w-[200px] 2xl:w-full rounded-xl shadow-2xl transform
                        {{ app()->getLocale() === 'ar' ? 'lg:rotate-2' : 'lg:-rotate-2' }}
                        hover:rotate-0 hover:scale-110 transition-all duration-500 ease-out 
                        hover:shadow-[0_0_25px_rgba(255,0,0,0.4)] cursor-pointer" />

            <!-- الصورة الثانية -->
            <img src="{{ Vite::asset('resources/assets/images/map2.png') }}"
                alt="Emergency Map"
                class="max-w-xs lg:w-[200px] xl:w-[200px] 2xl:w-full rounded-xl shadow-2xl transform
                        {{ app()->getLocale() === 'ar' ? 'lg:-rotate-2' : 'lg:rotate-2' }}
                        hover:rotate-0 hover:scale-110 transition-all duration-500 ease-out 
                        hover:shadow-[0_0_25px_rgba(0,120,255,0.4)] cursor-pointer" />
        </div>


            <!-- البطاقات -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                @php
                    $features = [
                        ['key' => 'ai', 'icon' => 'ai-chip'],
                        ['key' => 'location', 'icon' => 'gps-location'],
                        ['key' => 'communication', 'icon' => 'chat-messages'],
                        ['key' => 'language', 'icon' => 'translate'],
                    ];
                @endphp

                @foreach ($features as $index => $feature)
                    <div
                        class="group flex flex-col items-start text-left p-5 transition duration-300 cursor-pointer rounded-2xl hover:bg-gray-50"
                        data-aos="fade-up"
                        data-aos-delay="{{ $index * 150 }}"
                    >
                        <!-- الأيقونة -->
                        <div class="flex items-center justify-center mb-5">
                            <div class="w-16 h-16 bg-gradient-to-br from-red-100 to-blue-100 rounded-2xl flex items-center justify-center shadow-md transition duration-500 group-hover:shadow-xl group-hover:shadow-red-400">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     fill="none"
                                     viewBox="0 0 64 64"
                                     class="w-10 h-10 transition duration-500 group-hover:scale-110 group-hover:drop-shadow-[0_0_10px_rgba(255,0,100,0.6)]">
                                    <use href="#icon-{{ $feature['icon'] }}" />
                                </svg>
                            </div>
                        </div>

                        <!-- العنوان -->
                        <h5 class="text-lg font-bold text-gray-900 mb-3 relative w-fit">
                            {{ __("home.features.items.{$feature['key']}.title") }}

                            <!-- الخط المتدرج -->
                            <span class="absolute left-0 -bottom-1 h-[3px] bg-gradient-to-r from-red-500 to-blue-500 w-0 transition-all duration-500 ease-out group-hover:w-full"></span>
                        </h5>

                        <!-- الوصف -->
                    <p class="text-gray-600 text-sm leading-relaxed">
                            {{ __("home.features.items.{$feature['key']}.description") }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- أيقونات SVG جديدة -->
    <svg class="hidden">
        <!-- AI Chip -->
        <symbol id="icon-ai-chip" viewBox="0 0 64 64">
            <rect x="8" y="8" width="48" height="48" rx="10" fill="url(#grad-ai)"/>
            <path d="M24 32h16M32 24v16" stroke="#fff" stroke-width="8" stroke-linecap="round"/>
            <defs>
                <linearGradient id="grad-ai" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0%" stop-color="#FF3E3E"/>
                    <stop offset="100%" stop-color="#007BFF"/>
                </linearGradient>
            </defs>
        </symbol>

        <!-- GPS Location -->
        <symbol id="icon-gps-location" viewBox="0 0 64 64">
            <circle cx="32" cy="32" r="12" fill="#FF4B5C"/>
            <circle cx="32" cy="32" r="28" stroke="#007BFF" stroke-width="4" fill="none"/>
            <circle cx="32" cy="32" r="6" fill="#fff"/>
        </symbol>

        <!-- Chat Messages -->
        <symbol id="icon-chat-messages" viewBox="0 0 64 64">
            <rect x="8" y="16" width="48" height="28" rx="6" fill="#007BFF"/>
            <path d="M16 28h16M16 36h24" stroke="#fff" stroke-width="3" stroke-linecap="round"/>
            <circle cx="52" cy="44" r="8" fill="#FF3E3E" />
        </symbol>

        <!-- Translate -->
        <symbol id="icon-translate" viewBox="0 0 64 64">
            <rect x="8" y="8" width="48" height="48" rx="8" fill="#FFD93D"/>
            <path d="M20 24h24M20 32h16M20 40h20" stroke="#000" stroke-width="3" stroke-linecap="round"/>
        </symbol>
    </svg>

        <!-- الإضاءة الحمراء -->
        <div class="absolute 
        @if(app()->getLocale() === 'ar') bottom-4 right-2 md:bottom-6 md:right-6 @else bottom-4 -left-2 md:bottom-6 md:-left-6 @endif
        w-28 h-28 md:w-44 md:h-44 rounded-full bg-red-500 blur-3xl opacity-60 z-10 animate-pulse-alert">
        </div>
    
        <!-- الإضاءة الصفراء 1 -->
        <div class="absolute 
        @if(app()->getLocale() === 'ar') bottom-4 right-32 md:bottom-2 md:right-64 @else bottom-4 -left-2 md:bottom-2 md:left-64 @endif
        w-28 h-28 md:w-20 md:h-20 rounded-full bg-blue-500 blur-2xl opacity-90 z-10 animate-pulse-alert">
        </div>
</section>
<!-- End Features Section -->
