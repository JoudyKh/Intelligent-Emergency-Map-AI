<footer class="bg-gray-900 text-white py-10">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">

            <!-- About Section -->
            <div>
                <!-- Logo -->
                <div class="relative w-10 h-10 p-2 bg-white rounded-full ">
                    <img src="{{ Vite::asset('resources/assets/images/logo.png') }}" 
                         alt="Help Map Logo" 
                         class="absolute inset-0 w-full h-full object-contain opacity-80 hover:opacity-100 transition duration-300" />
                </div>

                <h5 class="text-lg font-bold mb-3">{{ __('home.footer.about_title') }}</h5>
                <p class="text-gray-400 leading-relaxed">
                    {{ __('home.footer.about_description') }}
                </p>
            </div>


            <!-- Legal Links -->
            <div>
                <h5 class="text-lg font-bold mb-3">{{ __('home.footer.legal_title') }}</h5>
                <ul class="space-y-2">
                    <li>
                        <a href="#" class="text-gray-400 hover:text-red-500 transition">
                            {{ __('home.footer.privacy_policy') }}
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-gray-400 hover:text-red-500 transition">
                            {{ __('home.footer.terms_service') }}
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Social Media -->
            <div>
                <h5 class="text-lg font-bold mb-3">{{ __('home.footer.social_title') }}</h5>
                <div class="flex space-x-4">
                    <a href="#" class="text-gray-400 hover:text-red-500 transition text-2xl">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-red-500 transition text-2xl">
                        <i class="bi bi-instagram"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-red-500 transition text-2xl">
                        <i class="bi bi-twitter"></i>
                    </a>
                </div>
            </div>

            <!-- Language Selector -->
            <div>
                <h5 class="text-lg font-bold mb-3">{{ __('home.footer.language_title') }}</h5>
                <select
                    class="bg-gray-800 text-white border border-gray-700 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500 transition">
                    <option value="en">English</option>
                    <option value="ar">العربية</option>
                </select>
            </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-gray-700 my-6"></div>

        <!-- Copyright -->
        <div class="text-center text-gray-400">
            <p>&copy; {{ date('Y') }} Help Map. {{ __('home.footer.rights') }}</p>
        </div>
    </div>
</footer>
