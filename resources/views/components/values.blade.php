<!-- ======= Values Section ======= -->
<section id="values" class="py-20 bg-red-100 relative overflow-hidden">
    <div class="container mx-auto px-6 lg:px-12">
        <!-- العنوان -->
        <div class="text-center mb-16" data-aos="zoom-in">
            <h2 class="text-3xl md:text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-red-600 to-pink-500">
                {{ __('home.values.title') }}
            </h2>
            <p class="text-lg text-gray-700 mt-3">
                {{ __('home.values.subtitle') }}
            </p>
        </div>

        <!-- المحتوى الرئيسي -->
        <div class="relative flex items-center justify-center py-28">
            <!-- الصورة في المنتصف -->
            <div class="relative z-10">
                <img src="{{ Vite::asset('resources/assets/images/help.jpg') }}"
                     alt="Community Help"
                     class="w-56 h-56 md:w-64 md:h-64 object-cover drop-shadow-xl rounded-full bg-white p-3 border-4 border-pink-200 shadow-lg">
            </div>

            <!-- العناصر حول الصورة -->
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="relative w-[420px] h-[420px] md:w-[500px] md:h-[500px]">

                    <!-- العنصر 1 (أعلى) -->
                    <div class="absolute -top-2 left-1/2 transform -translate-x-1/2 group" data-aos="fade-down">
                        <div class="bg-gradient-to-br from-pink-400 to-red-400 shadow-lg rounded-2xl p-5 w-36 h-36 flex flex-col items-center justify-center text-center border border-gray-200 hover:scale-110 transition-all duration-300">
                            <h5 class="text-lg font-bold text-white mb-1">{{ __('home.values.items.community.title') }}</h5>
                            <p class="text-xs text-white/90">{{ __('home.values.items.community.description') }}</p>
                        </div>
                    </div>

                    <!-- العنصر 2 (يمين) -->
                    <div class="absolute top-1/2 -right-2 transform -translate-y-1/2 group" data-aos="fade-left">
                        <div class="bg-gradient-to-br from-red-400 to-pink-400 shadow-lg rounded-2xl p-5 w-36 h-36 flex flex-col items-center justify-center text-center border border-gray-200 hover:scale-110 transition-all duration-300">
                            <h5 class="text-lg font-bold text-white mb-1">{{ __('home.values.items.innovation.title') }}</h5>
                            <p class="text-xs text-white/90">{{ __('home.values.items.innovation.description') }}</p>
                        </div>
                    </div>

                    <!-- العنصر 3 (أسفل) -->
                    <div class="absolute -bottom-2 left-1/2 transform -translate-x-1/2 group" data-aos="fade-up">
                        <div class="bg-gradient-to-br from-pink-400 to-red-400 shadow-lg rounded-2xl p-5 w-36 h-36 flex flex-col items-center justify-center text-center border border-gray-200 hover:scale-110 transition-all duration-300">
                            <h5 class="text-lg font-bold text-white mb-1">{{ __('home.values.items.accessibility.title') }}</h5>
                            <p class="text-xs text-white/90">{{ __('home.values.items.accessibility.description') }}</p>
                        </div>
                    </div>

                    <!-- العنصر 4 (يسار) -->
                    <div class="absolute top-1/2 -left-2 transform -translate-y-1/2 group" data-aos="fade-right">
                        <div class="bg-gradient-to-br from-red-400 to-pink-400 shadow-lg rounded-2xl p-5 w-36 h-36 flex flex-col items-center justify-center text-center border border-gray-200 hover:scale-110 transition-all duration-300">
                            <h5 class="text-lg font-bold text-white mb-1">{{ __('home.values.items.transparency.title') }}</h5>
                            <p class="text-xs text-white/90">{{ __('home.values.items.transparency.description') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- خلفية ديكورية -->
    <div class="absolute top-0 left-0 w-72 h-72 bg-pink-300 rounded-full blur-3xl opacity-30 -z-10"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-red-400 rounded-full blur-3xl opacity-20 -z-10"></div>
</section>
<!-- End Values Section -->
