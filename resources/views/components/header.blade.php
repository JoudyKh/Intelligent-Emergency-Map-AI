<header x-data="{ open: false }"  id="header" class="fixed top-0 left-0 w-full z-50 bg-gray-900/80 backdrop-blur-lg shadow-md">
    <nav class="container mx-auto flex items-center justify-between p-4">
        <!-- Logo -->
        <a href="{{ url('/') }}" class="flex items-center space-x-3">
            <!-- Logo -->
            <div class="relative w-10 h-10 bg-white rounded-full ">
                <img src="{{ Vite::asset('resources/assets/images/logo.png') }}" 
                     alt="Help Map Logo" 
                     class="absolute inset-0 w-full h-full object-contain opacity-80 hover:opacity-100 transition duration-300" />
            </div>
        
            <!-- Title -->
            <h2 class="text-white font-bold text-2xl tracking-wide hover:text-red-500 transition">
                Help Map
            </h2>
        </a>
        

        <!-- Mobile Menu Button -->
        <button @click="open = !open" class="lg:hidden text-white focus:outline-none" id="mobileMenuButton">
            <svg xmlns="http://www.w3.org/2000/svg" 
                 class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                 stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <!-- Navigation Links -->
        <ul class="w-[70%] hidden no-underline lg:flex items-center justify-between px-10 font-bold text-white ">
            <li ><a href="#hero" class="text-white no-underline hover:text-red-400 transition">{{ __('home.header.hero') }}</a></li>
            <li><a href="#about" class="hover:text-red-400 transition">{{ __('home.header.how_it_works') }}</a></li>
            <li><a href="#services" class="hover:text-red-400 transition">{{ __('home.header.features') }}</a></li>
            <li><a href="#safety" class="hover:text-red-400 transition">{{ __('home.header.safety') }}</a></li>
            <li><a href="#download" class="hover:text-red-400 transition">{{ __('home.header.download') }}</a></li>
        </ul>

        <!-- Language Switcher -->
        <div x-data="{ open: false }" class="hidden lg:block relative">
            <button @click="open = !open"
                class="bg-gray-800 text-white px-3 py-1 rounded-md border border-gray-600 focus:outline-none">
                {{ session('language', app()->getLocale()) === 'ar' ? 'عربية' : 'EN' }}
            </button>

            <!-- Dropdown Menu -->
            <ul x-show="open"
                @click.outside="langOpen = false"
                x-transition
                class="absolute right-0 mt-2 w-28 bg-gray-900 border border-gray-700 rounded-md shadow-lg z-50">
                <li>
                    <a href="{{ route('language.switch', ['language' => 'ar']) }}"
                        class="block px-4 py-2 text-white hover:bg-gray-700">
                        عربية
                    </a>
                </li>
                <li>
                    <a href="{{ route('language.switch', ['language' => 'en']) }}"
                        class="block px-4 py-2 text-white hover:bg-gray-700">
                        EN
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div id="mobileMenu"
        x-show="open"
        x-transition
        class="lg:hidden z-50 flex-col bg-gray-900/95 backdrop-blur-lg shadow-md absolute top-full left-0 w-full p-4 space-y-4">
        <a href="#" class="block text-white hover:text-red-400">{{ __('home.header.hero') }}</a>
        <a href="#about" class="block text-white hover:text-red-400">{{ __('home.header.how_it_works') }}</a>
        <a href="#services" class="block text-white hover:text-red-400">{{ __('home.header.features') }}</a>
        <a href="#safety" class="block text-white hover:text-red-400">{{ __('home.header.safety') }}</a>
        <a href="#download" class="block text-white hover:text-red-400">{{ __('home.header.download') }}</a>
    </div>
</header>
