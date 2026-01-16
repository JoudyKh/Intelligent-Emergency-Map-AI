<!-- ======= Safety Section (with right→left line animation on view) ======= -->
<section 
  id="safety"
  x-data="{ visible: false }"
  x-ref="safety"
  x-init="(() => {
    const el = $refs.safety;
    const obs = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          visible = true;
          obs.disconnect();
        }
      });
    }, { threshold: 0.25 });
    obs.observe(el);
  })()"
  class="relative py-24 bg-gradient-to-b from-gray-50 to-white overflow-hidden"
>
  <div class="container mx-auto px-6 lg:px-12">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

      <!-- النصوص -->
      <div data-aos="fade-left">
        <h2 class="text-3xl md:text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-red-500 to-blue-600 mb-6">
          {{ __('home.safety.title') }}
        </h2>
        <p class="text-lg text-gray-600 mb-10">
          {{ __('home.safety.subtitle') }}
        </p>

        @php
          $safetyFactors = [
            ['key' => 'security'],
            ['key' => 'privacy'],
            ['key' => 'reliability'],
            ['key' => 'certification'],
          ];
        @endphp

        <ul class="space-y-6">
          @foreach ($safetyFactors as $index => $factor)
            <li class="group flex flex-col">
              <span class="text-xl font-semibold text-gray-900 transition-colors duration-300 group-hover:text-red-600">
                {{ __("home.safety.factors.{$factor['key']}.title") }}
              </span>
              <span class="text-gray-600 text-sm mt-1 relative">
                {{ __("home.safety.factors.{$factor['key']}.description") }}
                <span class="absolute left-0 -bottom-1 w-0 h-[2px] bg-gradient-to-r from-red-500 to-blue-500 transition-all duration-500 group-hover:w-full"></span>
              </span>
            </li>
          @endforeach
        </ul>
      </div>

      <!-- صورة -->
      <div class="flex justify-center" data-aos="fade-right">
        <img src="{{ Vite::asset('resources/assets/images/emergency-service.jpg') }}"
             alt="Safety"
             class="transform hover:scale-105 transition-all duration-500 cursor-pointer ">
      </div>
    </div>
  </div>


<!-- ======= Statistics Section ======= -->
<section id="statistics" class="relative py-10">
    <div class="container mx-auto px-6 lg:px-12">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 text-center">
  
        <!-- بطاقة الإحصائية -->
        <div data-aos="fade-up" data-aos-delay="100"
             class="relative bg-white shadow-lg rounded-2xl p-6 hover:shadow-2xl transition duration-500 cursor-pointer border border-gray-100">
          <!-- أيقونة متوهجة -->
          <img src="{{ Vite::asset('resources/assets/images/alret.png') }}"
               alt="icon"
               class="absolute top-0 right-0 w-12 h-12 glowing-icon">
          <div class="text-4xl font-extrabold text-red-600">+15,000</div>
          <p class="text-gray-600 mt-2">بلاغ تم معالجته في الوقت الفعلي</p>
          <span class="block mt-3 w-12 h-[3px] bg-gradient-to-r from-red-500 to-blue-500 mx-auto rounded"></span>
        </div>
  
        <!-- بطاقة الإحصائية -->
        <div data-aos="fade-up" data-aos-delay="200"
             class="relative bg-white shadow-lg rounded-2xl p-6 hover:shadow-2xl transition duration-500 cursor-pointer border border-gray-100">
          <!-- أيقونة متوهجة -->
          <img src="{{ Vite::asset('resources/assets/images/alret.png') }}"
               alt="icon"
               class="absolute top-0 right-0 w-12 h-12 glowing-icon">
          <div class="text-4xl font-extrabold text-blue-600">92%</div>
          <p class="text-gray-600 mt-2">استجابة أسرع مقارنة بالمجموعات العشوائية</p>
          <span class="block mt-3 w-12 h-[3px] bg-gradient-to-r from-blue-500 to-red-500 mx-auto rounded"></span>
        </div>
  
        <!-- بطاقة الإحصائية -->
        <div data-aos="fade-up" data-aos-delay="300"
             class="relative bg-white shadow-lg rounded-2xl p-6 hover:shadow-2xl transition duration-500 cursor-pointer border border-gray-100">
          <!-- أيقونة متوهجة -->
          <img src="{{ Vite::asset('resources/assets/images/alret.png') }}"
               alt="icon"
               class="absolute top-0 right-0 w-12 h-12 glowing-icon">
          <div class="text-4xl font-extrabold text-purple-800">+1,200</div>
          <p class="text-gray-600 mt-2">متطوع نشط عبر المنصة</p>
          <span class="block mt-3 w-12 h-[3px] bg-gradient-to-r from-purple-500 to-blue-500 mx-auto rounded"></span>
        </div>
  
        <!-- بطاقة الإحصائية -->
        <div data-aos="fade-up" data-aos-delay="400"
             class="relative bg-white shadow-lg rounded-2xl p-6 hover:shadow-2xl transition duration-500 cursor-pointer border border-gray-100">
          <!-- أيقونة متوهجة -->
          <img src="{{ Vite::asset('resources/assets/images/alret.png') }}"
               alt="icon"
               class="absolute top-0 right-0 w-12 h-12 glowing-icon">
          <div class="text-4xl font-extrabold text-yellow-500">24/7</div>
          <p class="text-gray-600 mt-2">دعم وتشغيل على مدار الساعة</p>
          <span class="block mt-3 w-12 h-[3px] bg-gradient-to-r from-yellow-400 to-red-500 mx-auto rounded"></span>
        </div>
  
      </div>
    </div>
  </section>

  
  <!-- bottom gradient line + icon -->
  <div class="absolute bottom-0 left-0 w-full flex items-center justify-center overflow-hidden">
    <div class="relative w-full h-[4px] bg-gray-200">
      <!-- moving gradient bar: initial state translate-x-full (off to right), becomes animate-slide-left when visible -->
      <div
        x-ref="line"
        :class="visible ? 'animate-slide-left opacity-100' : 'translate-x-full opacity-0'"
        class="absolute top-0 right-0 h-[4px] w-full bg-gradient-to-r from-red-500 to-blue-600 will-change-transform"
      >
        <!-- icon rides with the moving bar (placed near its right edge) -->
        <span :class="visible ? 'opacity-100' : 'opacity-0'" class="absolute -top-6 right-4 text-red-600 text-2xl">
          <!-- use your preferred icon markup; here example with Bootstrap icon class -->
          <i class="bi bi-exclamation-triangle-fill"></i>
        </span>
      </div>
    </div>
  </div>
</section>



  


