<section id="hero" class="w-full h-full  bg-white flex items-center overflow-hidden isolate">
    <div class="relative w-full mx-auto px-6 lg:px-16 flex flex-col md:flex-row gap-5 lg:gap-10 items-center ">

        <!-- النصوص على اليسار -->
        <div class="w-full md:w-1/2 space-y-4 lg:space-y-6" data-aos="fade-right" data-aos-delay="100">
            <!-- العنوان الصغير -->
            <div class="hidden lg:inline-block bg-red-600 text-white font-semibold px-4 py-2 rounded-full shadow-md text-sm uppercase">
                {{ __('home.hero.title') }}
            </div>            

            <!-- العنوان الرئيسي -->
            <h1 class="mt-28 lg:mt-0 text-lg text-center lg:text-start lg:text-5xl font-extrabold leading-tight text-gray-900" data-aos="zoom-out-up" data-aos-delay="200">
                {{ __('home.hero.subtitle') }}
            </h1>

            <!-- الوصف -->
            <p class="text-sm text-center lg:text-start lg:text-xl text-gray-700" data-aos="fade-in" data-aos-delay="400">
                {{ __('home.hero.description') }}
            </p>

            {{-- <!-- أزرار التحميل -->
            <div class="flex z-20 flex-row lg:flex-wrap gap-4 pt-4" data-aos="fade-in" data-aos-delay="600">
                <!-- زر App Store -->
                <a href="#"
                   class="flex items-center  z-20 gap-2 bg-red-600 text-white hover:bg-red-700 transition px-5 py-3 rounded-xl shadow-lg text-sm lg:text-lg font-semibold">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M12 1C6.5 1 2 5.5 2 11s4.5 10 10 10 10-4.5 10-10S17.5 1 12 1zM9.5 17.5v-11l7.5 5.5-7.5 5.5z" />
                    </svg>
                    {{ __('home.download.app_store') }}
                </a>

                <!-- زر Google Play -->
                <a href="#"
                   class="flex  items-center z-20 gap-2 border-2 border-red-600 text-red-600 hover:bg-red-600 hover:text-white transition px-5 py-3 rounded-xl shadow-lg text-sm lg:text-lg font-semibold">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M3 3v18l18-9L3 3z" />
                    </svg>
                    {{ __('home.download.google_play') }}
                </a>
            </div> --}}
        </div>

      <div class="relative w-full md:w-1/2 flex justify-center lg:justify-end" data-aos="fade-left" data-aos-delay="400">

        <!-- الصورة  الكبيرة -->
        <div class="z-10 w-full h-full aspect-square rounded-full overflow-hidden shadow-2xl border-4 border-white
        @if(app()->getLocale() === 'ar') -translate-x-28 @else translate-x-28 @endif
        -translate-y-5">
        <img src="{{ Vite::asset('resources/assets/images/emergency.jpg') }}"
             alt="Help Map App"
             class="object-cover w-full h-full transition-transform duration-500 hover:scale-105" />
        </div>
    

         <!--  الدائرة الرمادية  -->
         <div class="absolute w-full h-full aspect-square rounded-full bg-gray-200
         @if(app()->getLocale() === 'ar') -translate-x-20 @else translate-x-20 @endif
         z-0 shadow-inner"></div>
     

            <!-- الصورة الصغيرة   -->
            <div class="absolute z-20 bottom-0 
            @if(app()->getLocale() === 'ar') -right-4 @else -left-4 @endif
            w-40 h-40 lg:w-80 lg:h-80 rounded-full border-4 border-white overflow-hidden shadow-xl hover:scale-110 transition-transform duration-300 bg-white">
            <img src="{{ Vite::asset('resources/assets/images/map.jpg') }}"
                 alt="Help Icon"
                 class="object-cover w-full h-full" />
            </div>
        

            <!-- صورة الروبوت العصرية -->
            <div class="absolute z-20 top-0 md:top-1/3  overflow-visible
            @if(app()->getLocale() === 'ar') -right-6 @else -left-6 @endif
            w-28 h-28 md:w-44 md:h-44 rounded-full  shadow-2xl animate-float">
            <img src="{{ Vite::asset('resources/assets/images/robot.png') }}"
                 alt="AI Emergency Bot"
                 class="object-contain w-full h-full drop-shadow-lg" />
                     <!-- فقاعة الرسالة -->
                <div class="absolute top-8 md:top-14  w-full
                @if(app()->getLocale() === 'ar') right-32 @else left-32 @endif
                bg-white text-red-600 text-sm md:text-lg font-bold px-4 py-2 rounded-full shadow-lg border border-red-200
                ">
                Be Safe ! ❤️
            </div>
           </div>       
        </div>
    </div>

    <!-- الإضاءة الحمراء -->
    <div class="absolute 
    @if(app()->getLocale() === 'ar') bottom-4 right-2 md:bottom-6 md:right-6 @else bottom-4 -left-2 md:bottom-6 md:-left-6 @endif
    w-28 h-28 md:w-44 md:h-44 rounded-full bg-red-500 blur-3xl opacity-60 z-10 animate-pulse-alert">
    </div>

    <!-- الإضاءة الصفراء 1 -->
    <div class="absolute 
    @if(app()->getLocale() === 'ar') bottom-4 right-32 md:bottom-2 md:right-40 @else bottom-4 -left-2 md:bottom-2 md:left-40 @endif
    w-28 h-28 md:w-20 md:h-20 rounded-full bg-yellow-300 blur-2xl opacity-90 z-10 animate-pulse-alert">
    </div>

    <!-- الإضاءة الصفراء 2 -->
    <div class="absolute 
    @if(app()->getLocale() === 'ar') bottom-4 left-2 md:bottom-2 md:left-10 @else bottom-4 right-2 md:bottom-2 md:right-10 @endif
    w-28 h-28 md:w-10 md:h-10 rounded-full bg-yellow-300 blur-xl opacity-90 z-10 animate-pulse-alert">
    </div>
</section>



