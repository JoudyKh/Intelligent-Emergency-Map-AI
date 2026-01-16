<section id="download" class="py-10 bg-gradient-to-r from-red-600 to-red-800">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 items-center gap-10">
            <!-- Left: App Preview Image -->
            <div class="flex justify-center" data-aos="fade-right">
                <img src="{{ Vite::asset('resources/assets/images/app.png') }}"
                     alt="App Preview"
                     class=":max-w-sm  rounded-2xl transform transition duration-300 hover:scale-105">
            </div>

            <!-- Right: Text + Buttons -->
            <div class="text-center md:text-start text-white" data-aos="fade-left">
                <!-- Title -->
                <h2 class="text-3xl md:text-4xl font-extrabold mb-4">
                    {{ __('home.download.title') }}
                </h2>

                <!-- Subtitle -->
                <p class="text-lg md:text-xl mb-8 text-red-100">
                    {{ __('home.download.subtitle') }}
                </p>

                <!-- Buttons -->
                <div class="flex flex-wrap justify-center md:justify-start gap-4" data-aos="zoom-in">
                    <!-- App Store Button -->
                    <a href="#"
                       class="flex items-center gap-2 bg-white text-red-600 hover:bg-red-50 px-6 py-3 rounded-xl shadow-md transition duration-300 ease-in-out">
                        <i class="bi bi-apple text-2xl"></i>
                        <span class="font-medium">{{ __('home.download.app_store') }}</span>
                    </a>

                    <!-- Google Play Button -->
                    <a href="#"
                       class="flex items-center gap-2 border border-white hover:bg-white hover:text-red-600 text-white px-6 py-3 rounded-xl shadow-md transition duration-300 ease-in-out">
                        <i class="bi bi-google-play text-2xl"></i>
                        <span class="font-medium">{{ __('home.download.google_play') }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
