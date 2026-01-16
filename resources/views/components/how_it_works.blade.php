<!-- ======= How It Works Section ======= -->
<section id="about" class="py-20 relative ">
    <div class="container mx-auto px-6 lg:px-12">
        <!-- Title -->
        <div class="text-center mb-14" data-aos="zoom-out">
            <h2 class="text-3xl md:text-4xl font-extrabold text-red-600">
                {{ __('home.how_it_works.title') }}
            </h2>
            <p class="text-lg text-gray-600 mt-3 max-w-2xl mx-auto">
                {{ __('home.how_it_works.subtitle') }}
            </p>
        </div>

        @php
            $steps = [
                [ 'key' => 'emergency', 'icon' => 'warning', 'color' => 'bg-red-100 text-red-600' ],
                [ 'key' => 'ai', 'icon' => 'cpu', 'color' => 'bg-blue-100 text-blue-600' ],
                [ 'key' => 'help', 'icon' => 'hand', 'color' => 'bg-purple-100 text-purple-800' ],
                [ 'key' => 'alert', 'icon' => 'bell', 'color' => 'bg-yellow-100 text-yellow-600' ],
            ];
        @endphp

        <!-- Layout: Cards Left + Image Middle + Cards Right -->
        <div class="flex flex-col lg:flex-row items-center justify-center gap-10 relative">

            <!-- Left Cards -->
            <div class="flex flex-col gap-8 w-full lg:w-1/4">
                @foreach ($steps as $index => $step)
                    @if ($index < 2)
                        <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl p-6 flex flex-col items-center text-center transform transition duration-300 hover:-translate-y-2 hover:scale-105"
                             data-aos="fade-up"
                             data-aos-delay="{{ $index * 150 }}">
                            <!-- Icon -->
                            <div class="w-20 h-20 {{ $step['color'] }} rounded-full flex items-center justify-center shadow-md mb-4">
                                @switch($step['icon'])
                                    @case('warning')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M12 9v2m0 4h.01M4.93 4.93l14.14 14.14M12 2a10 10 0 100 20 10 10 0 000-20z"/>
                                        </svg>
                                        @break
                                    @case('cpu')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M9 3v2M15 3v2M9 19v2M15 19v2M4 9h2M4 15h2M18 9h2M18 15h2M7 7h10v10H7V7z"/>
                                        </svg>
                                        @break
                                @endswitch
                            </div>
                            <!-- Title -->
                            <h5 class="text-lg font-bold text-gray-900 mb-2">
                                {{ __("home.how_it_works.steps.{$step['key']}.title") }}
                            </h5>
                            <!-- Description -->
                            <p class="text-gray-600 text-sm leading-relaxed">
                                {{ __("home.how_it_works.steps.{$step['key']}.description") }}
                            </p>
                        </div>
                    @endif
                @endforeach
            </div>

            <!-- Center Image -->
            <div class="relative flex justify-center items-center w-full lg:w-1/2" data-aos="zoom-in">
                <img src="{{ Vite::asset('resources/assets/images/how-it-works.webp') }}"
                     alt="How It Works"
                     class="rounded-3xl shadow-2xl w-full max-w-lg transform hover:scale-105 transition duration-500" />
                <!-- Red Glow -->
                <div class="absolute w-40 h-40 rounded-full bg-yellow-300 blur-xl opacity-30 animate-pulse"></div>
            </div>

            <!-- Right Cards -->
            <div class="flex flex-col gap-8 w-full lg:w-1/4">
                @foreach ($steps as $index => $step)
                    @if ($index >= 2)
                        <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl p-6 flex flex-col items-center text-center transform transition duration-300 hover:-translate-y-2 hover:scale-105"
                             data-aos="fade-up"
                             data-aos-delay="{{ $index * 150 }}">
                            <!-- Icon -->
                            <div class="w-20 h-20 {{ $step['color'] }} rounded-full flex items-center justify-center shadow-md mb-4">
                                @switch($step['icon'])
                                    @case('hand')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M3 14s1-1 3-1 4 2 6 2 4-2 6-2 3 1 3 1v4H3v-4z"/>
                                        </svg>
                                        @break
                                    @case('bell')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11c0-3.314-2.686-6-6-6S6 7.686 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                        </svg>
                                        @break
                                @endswitch
                            </div>
                            <!-- Title -->
                            <h5 class="text-lg font-bold text-gray-900 mb-2">
                                {{ __("home.how_it_works.steps.{$step['key']}.title") }}
                            </h5>
                            <!-- Description -->
                            <p class="text-gray-600 text-sm leading-relaxed">
                                {{ __("home.how_it_works.steps.{$step['key']}.description") }}
                            </p>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</section>
