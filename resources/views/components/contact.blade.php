<!-- ======= Contact Section ======= -->
<section id="contact" class="relative py-20 bg-cover bg-center bg-no-repeat"
    style="background-image: url('{{ Vite::asset('resources/assets/images/emergency.jpg') }}');">
    <!-- Overlay بنفسجي وأسود -->
    <div class="absolute inset-0 bg-gradient-to-br from-purple-900/80 via-black/70 to-black/80"></div>

    <div class="relative container mx-auto px-4 max-w-6xl">
        <!-- العنوان -->
        <div class="text-center mb-16" data-aos="zoom-in">
            <h2 class="text-4xl md:text-5xl font-extrabold text-white drop-shadow-lg">
                {{ __('home.contact.title') }}
            </h2>
            <p class="mt-3 text-lg md:text-xl text-gray-200 max-w-2xl mx-auto">
                {{ __('home.contact.subtitle') }}
            </p>
        </div>

        <!-- المحتوى -->
        <div class="grid grid-cols-1 lg:grid-cols-2 rounded-2xl overflow-hidden shadow-2xl border border-gray-800">
            <!-- معلومات التواصل (اليسار) -->
            <div class="bg-gradient-to-r from-red-600 to-red-800 backdrop-blur-lg p-10 flex flex-col justify-center space-y-8 text-white"
                data-aos="fade-right">
                <h3 class="text-3xl font-bold">📞 {{ __('home.contact.title') }}</h3>
                <p class="text-lg text-red-100">{{ __('home.contact.subtitle') }}</p>

                <!-- الطوارئ -->
                <div class="flex items-center gap-5">
                    <div
                        class="bg-white text-red-600 w-14 h-14 flex items-center justify-center rounded-full shadow-md">
                        <i class="bi bi-telephone text-2xl"></i>
                    </div>
                    <div>
                        <h5 class="text-xl font-semibold">{{ __('home.contact.emergency_title') }}</h5>
                        <p class="text-red-100 text-lg">{{ __('home.contact.emergency_number') }}</p>
                    </div>
                </div>

                <!-- البريد الإلكتروني -->
                <div class="flex items-center gap-5">
                    <div
                        class="bg-white text-red-600 w-14 h-14 flex items-center justify-center rounded-full shadow-md">
                        <i class="bi bi-envelope text-2xl"></i>
                    </div>
                    <div>
                        <h5 class="text-xl font-semibold">{{ __('home.contact.email_title') }}</h5>
                        <p class="text-red-100 text-lg">{{ __('home.contact.email') }}</p>
                    </div>
                </div>

                <!-- أيقونات السوشيال -->
                <div class="flex gap-5 mt-6">
                    <a href="#"
                        class="bg-white text-red-600 hover:bg-black hover:text-white transition duration-300 w-12 h-12 flex items-center justify-center rounded-full shadow-md">
                        <i class="bi bi-facebook text-xl"></i>
                    </a>
                    <a href="#"
                        class="bg-white text-red-600 hover:bg-black hover:text-white transition duration-300 w-12 h-12 flex items-center justify-center rounded-full shadow-md">
                        <i class="bi bi-twitter text-xl"></i>
                    </a>
                    <a href="#"
                        class="bg-white text-red-600 hover:bg-black hover:text-white transition duration-300 w-12 h-12 flex items-center justify-center rounded-full shadow-md">
                        <i class="bi bi-instagram text-xl"></i>
                    </a>
                </div>
            </div>

            <!-- نموذج التواصل (اليمين) -->
            <div class="bg-white/95 backdrop-blur-lg p-10" data-aos="fade-left">
                <form class="space-y-6">
                    <!-- الاسم -->
                    <div>
                        <input type="text" placeholder="{{ __('home.contact.form.name') }}"
                            class="w-full px-5 py-3 text-gray-800 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-600 focus:border-red-600 transition duration-300 shadow-sm" />
                    </div>

                    <!-- البريد -->
                    <div>
                        <input type="email" placeholder="{{ __('home.contact.form.email') }}"
                            class="w-full px-5 py-3 text-gray-800 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-600 focus:border-red-600 transition duration-300 shadow-sm" />
                    </div>

                    <!-- الرسالة -->
                    <div>
                        <textarea rows="4" placeholder="{{ __('home.contact.form.message') }}"
                            class="w-full px-5 py-3 text-gray-800 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-600 focus:border-red-600 transition duration-300 shadow-sm"></textarea>
                    </div>

                    <!-- زر الإرسال -->
                    <button type="submit"
                        class="w-full bg-red-600 hover:bg-black text-white py-3 rounded-xl text-lg font-semibold shadow-md hover:shadow-xl transition duration-300 ease-in-out">
                        {{ __('home.contact.form.submit') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
