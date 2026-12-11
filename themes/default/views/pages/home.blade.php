@extends('default::layouts.app')

@section('title', app()->getLocale() === 'id' ? 'Helios Mobility Suite | Solusi Manajemen Perangkat Mobile Perusahaan' : 'Helios Mobility Suite | Enterprise Mobile Device Management Tools')
@section('meta_description', app()->getLocale() === 'id' ? 'Helios Mobility Suite (HMS) adalah platform mobilitas perusahaan yang dirancang untuk mengatasi berbagai tantangan nyata dalam pengelolaan perangkat mobile dan adopsi mobilitas enterprise.' : 'Helios Mobility Suite (HMS) is an enterprise mobility platform designed to address the real-world challenges businesses face in mobile device management and enterprise mobility adoption.')

@section('content')

    
    <!-- ==================== HERO SECTION ==================== -->
    <section id="top" class="relative overflow-hidden bg-cover bg-center bg-no-repeat pt-12 pb-16 lg:pt-20 lg:pb-24" style="background-image: url('{{ asset('wp-content/uploads/2024/09/Landing-page-design-bg-jpg.webp') }}');">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
          
          <!-- Hero Text -->
          <div class="lg:col-span-7 space-y-6">
            @if(app()->getLocale() === 'id')
              <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-[1.15]">
                Satu Platform <br>untuk Seluruh <br />
                <span class="text-white">Perangkat Mobile</span> Anda
              </h1>
              <p class="text-lg sm:text-xl text-white max-w-xl font-normal leading-relaxed">
                Kelola perangkat, lindungi data, dan dukung produktivitas tim dengan Helios Mobility Suite.
              </p>
            @else
              <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-[1.15]">
                Your Mobile Fleet, <br />
                <span class="text-white">All in One</span> Place
              </h1>
              <p class="text-lg sm:text-xl text-white max-w-xl font-normal leading-relaxed">
                Manage devices, protect data, and keep teams productive with Helios Mobility Suite.
              </p>
            @endif

            <div class="flex flex-wrap items-center gap-4 pt-4">
              <!-- Play video button -->
              <button data-video-url="https://www.youtube.com/embed/SnAk4u7LkGM?autoplay=1" class="inline-flex items-center gap-3 px-6 py-3.5 rounded-full bg-brand-blue text-white font-semibold text-sm hover:bg-brand-darkBlue transition-all shadow-md hover:shadow-lg group">
                <span class="w-7 h-7 rounded-full bg-white/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                  <svg class="w-4 h-4 text-white fill-current translate-x-0.5" viewBox="0 0 24 24">
                    <path d="M8 5v14l11-7z"/>
                  </svg>
                </span>
                <span>{{ app()->getLocale() === 'id' ? 'Tonton Video' : 'Watch Video' }}</span>
              </button>

              <!-- Get Started button -->
              <a href="#oursolutions" class="btn-secondary px-8 py-3.5 text-sm font-semibold">
                {{ app()->getLocale() === 'id' ? 'Mulai Sekarang' : 'Get Started' }}
              </a>
            </div>
          </div>

          <!-- Hero Image Graphic -->
          <div class="lg:col-span-5 flex justify-center lg:justify-end">
            <div class="relative w-full max-w-md lg:max-w-none">
              <img fetchpriority="high" src="{{ asset('wp-content/uploads/2024/09/bannerdesktop.webp') }}" alt="Helios Mobility Suite Devices Banner" class="w-full h-auto object-contain drop-shadow-2xl" />
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- ==================== WHAT IS HMS? SECTION ==================== -->
    <section class="py-16 lg:py-24 bg-white border-t border-gray-100">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
          
          <div class="lg:col-span-5 flex justify-center">
            <img src="{{ asset('wp-content/uploads/2025/12/Group-1843.webp') }}" alt="What is HMS" class="w-full max-w-md rounded-2xl shadow-xl transition-transform hover:scale-[1.02] duration-300" />
          </div>

          <div class="lg:col-span-7 space-y-6">
            @if(app()->getLocale() === 'id')
              <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-dark">Apa Itu HMS?</h2>
              
              <div class="space-y-4 text-brand-gray text-base leading-relaxed">
                <p>
                  Helios Mobility Suite (HMS) adalah platform mobilitas bisnis dari Helios Informatika Nusantara yang dirancang untuk mengatasi tantangan pengelolaan perangkat mobile, mulai dari celah keamanan hingga proses administrasi yang kompleks.
                </p>
                <p>
                  Dengan kemampuan Mobile Device Management (MDM), HMS memudahkan konfigurasi, pengelolaan, dan pengamanan perangkat dalam satu platform yang terintegrasi dengan aplikasi serta sistem bisnis yang sudah digunakan.
                </p>
                <p>
                  Dari operasional lapangan hingga tim penjualan, HMS membantu tim bekerja lebih produktif sekaligus menjaga standar keamanan perusahaan.
                </p>
              </div>
            @else
              <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-dark">What Is HMS?</h2>
              
              <div class="space-y-4 text-brand-gray text-base leading-relaxed">
                <p>
                  Helios Mobility Suite (HMS) is an enterprise mobility platform that simplifies mobile device management and security. Built by Helios Informatika Nusantara, it helps businesses close security gaps and streamline complex device management workflows.
                </p>
                <p>
                  With comprehensive Mobile Device Management (MDM) capabilities, HMS brings device configuration, management, and security together in one platform that integrates with existing apps and systems.
                </p>
                <p>
                  From field operations to sales teams, HMS helps employees stay productive while keeping device security aligned with business requirements.
                </p>
              </div>
            @endif
          </div>

        </div>
      </div>
    </section>

    <!-- ==================== OUR CUSTOMER LOGO TICKER ==================== -->
    <section class="py-12 bg-slate-50 border-y border-slate-100 overflow-hidden">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center mb-8">
        <span class="hms-badge">{{ app()->getLocale() === 'id' ? 'Klien Kami' : 'Our Customer' }}</span>
      </div>

      <!-- Infinite Logo Marquee -->
      <div class="relative w-full overflow-hidden">
        <div class="animate-marquee flex items-center space-x-12">
          
          <!-- Logos Repeat 1 -->
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-30.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-1-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-2-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-3-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-5-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-6-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-7-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-8-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-9-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-10-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-11-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-12-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-13-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-14-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-15-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-16-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-17-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-18-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-19-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-20-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-21-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-22-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-24-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-25-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-26-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-27-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-28-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />

          <!-- Duplicated for seamless loop -->
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-30.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-1-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-2-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-3-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-5-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-6-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-7-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-8-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-9-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-10-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-11-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-12-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-13-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-14-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-15-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-16-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-17-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-18-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-19-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-20-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-21-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-22-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-24-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-25-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-26-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-27-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />
          <img src="{{ asset('wp-content/uploads/2025/12/Logo-customer-28-1.webp') }}" alt="Client Logo" class="h-10 w-auto object-contain hover:scale-105 transition-transform duration-200" />

        </div>
      </div>
    </section>

    <!-- ==================== OUR SOLUTIONS SECTION ==================== -->
    <section id="oursolutions" class="py-16 lg:py-24 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-10">
          <span class="hms-badge">{{ app()->getLocale() === 'id' ? 'Solusi Kami' : 'Our Solutions' }}</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
          
          <!-- Solutions Interactive Carousel/Content -->
          <div class="lg:col-span-6 space-y-6">
            <div id="solution-slides-container">
              
              <!-- Slide 1: Endpoint Management -->
              <div class="solution-slide" data-index="1">
                <h3 class="text-3xl sm:text-4xl font-extrabold text-brand-dark mb-4 leading-tight">
                  {{ app()->getLocale() === 'id' ? 'Pengelolaan Perangkat' : 'Endpoint Management' }}
                </h3>
                <p class="text-brand-gray text-base sm:text-lg mb-6 leading-relaxed">
                  {{ app()->getLocale() === 'id' ? 'Kelola perangkat secara terpusat untuk menerapkan kebijakan dan menjaga keamanan secara konsisten.' : 'Manage devices centrally and apply consistent security policies across your fleet.' }}
                </p>
                <a href="{{ url('/our-solutions') }}?tab=endpoint" class="inline-flex items-center gap-2 btn-primary px-6 py-2.5 text-sm font-semibold">
                  <span>{{ app()->getLocale() === 'id' ? 'Pelajari Lebih Lanjut' : 'Learn More' }}</span>
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
              </div>

              <!-- Slide 2: Application & Content -->
              <div class="solution-slide hidden" data-index="2">
                <h3 class="text-3xl sm:text-4xl font-extrabold text-brand-dark mb-4 leading-tight">
                  {{ app()->getLocale() === 'id' ? 'Pengelolaan Aplikasi & Konten' : 'App & Content Management' }}
                </h3>
                <p class="text-brand-gray text-base sm:text-lg mb-6 leading-relaxed">
                  {{ app()->getLocale() === 'id' ? 'Distribusikan dan kelola aplikasi serta konten sesuai kebutuhan operasional tim.' : 'Deploy and manage the apps and content teams need for daily operations.' }}
                </p>
                <a href="{{ url('/our-solutions') }}?tab=application" class="inline-flex items-center gap-2 btn-primary px-6 py-2.5 text-sm font-semibold">
                  <span>{{ app()->getLocale() === 'id' ? 'Pelajari Lebih Lanjut' : 'Learn More' }}</span>
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
              </div>

              <!-- Slide 3: GPS Tracking -->
              <div class="solution-slide hidden" data-index="3">
                <h3 class="text-3xl sm:text-4xl font-extrabold text-brand-dark mb-4 leading-tight">
                  {{ app()->getLocale() === 'id' ? 'Pelacakan GPS' : 'GPS Tracking' }}
                </h3>
                <p class="text-brand-gray text-base sm:text-lg mb-6 leading-relaxed">
                  {{ app()->getLocale() === 'id' ? 'Pantau lokasi perangkat secara real time untuk mendukung efisiensi operasional dan keamanan.' : 'Track device locations in real time to improve visibility, efficiency, and security.' }}
                </p>
                <a href="{{ url('/our-solutions') }}?tab=gps" class="inline-flex items-center gap-2 btn-primary px-6 py-2.5 text-sm font-semibold">
                  <span>{{ app()->getLocale() === 'id' ? 'Pelajari Lebih Lanjut' : 'Learn More' }}</span>
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
              </div>

              <!-- Slide 4: Kiosk Mode -->
              <div class="solution-slide hidden" data-index="4">
                <h3 class="text-3xl sm:text-4xl font-extrabold text-brand-dark mb-4 leading-tight">
                  {{ app()->getLocale() === 'id' ? 'Mode Kiosk' : 'Kiosk Mode' }}
                </h3>
                <p class="text-brand-gray text-base sm:text-lg mb-6 leading-relaxed">
                  {{ app()->getLocale() === 'id' ? 'Batasi penggunaan perangkat hanya pada aplikasi tertentu untuk meminimalkan gangguan dan meningkatkan produktivitas.' : 'Lock devices to selected apps to reduce distractions and improve productivity.' }}
                </p>
                <a href="{{ url('/our-solutions') }}?tab=kiosk" class="inline-flex items-center gap-2 btn-primary px-6 py-2.5 text-sm font-semibold">
                  <span>{{ app()->getLocale() === 'id' ? 'Pelajari Lebih Lanjut' : 'Learn More' }}</span>
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
              </div>

              <!-- Slide 5: Messaging -->
              <div class="solution-slide hidden" data-index="5">
                <h3 class="text-3xl sm:text-4xl font-extrabold text-brand-dark mb-4 leading-tight">
                  {{ app()->getLocale() === 'id' ? 'Komunikasi Terpusat' : 'Messaging' }}
                </h3>
                <p class="text-brand-gray text-base sm:text-lg mb-6 leading-relaxed">
                  {{ app()->getLocale() === 'id' ? 'Bagikan berkas, kirim pesan ke seluruh tim, dan sampaikan pemberitahuan secara real time melalui satu platform' : 'Share files, broadcast messages, and send real-time alerts from one place.' }}
                </p>
                <a href="{{ url('/our-solutions') }}?tab=messaging" class="inline-flex items-center gap-2 btn-primary px-6 py-2.5 text-sm font-semibold">
                  <span>{{ app()->getLocale() === 'id' ? 'Pelajari Lebih Lanjut' : 'Learn More' }}</span>
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
              </div>

              <!-- Slide 6: Security & Control -->
              <div class="solution-slide hidden" data-index="6">
                <h3 class="text-3xl sm:text-4xl font-extrabold text-brand-dark mb-4 leading-tight">
                  {{ app()->getLocale() === 'id' ? 'Keamanan & Kontrol Akses' : 'Security & Control' }}
                </h3>
                <p class="text-brand-gray text-base sm:text-lg mb-6 leading-relaxed">
                  {{ app()->getLocale() === 'id' ? 'Lindungi data sensitif dan cegah akses tanpa izin melalui fitur keamanan perangkat.' : 'Protect sensitive data and help prevent unauthorized access with built-in security controls.' }}
                </p>
                <a href="{{ url('/our-solutions') }}?tab=security" class="inline-flex items-center gap-2 btn-primary px-6 py-2.5 text-sm font-semibold">
                  <span>{{ app()->getLocale() === 'id' ? 'Pelajari Lebih Lanjut' : 'Learn More' }}</span>
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
              </div>

              <!-- Slide 7: Speed Tracker -->
              <div class="solution-slide hidden" data-index="7">
                <h3 class="text-3xl sm:text-4xl font-extrabold text-brand-dark mb-4 leading-tight">
                  Speed Tracker
                </h3>
                <p class="text-brand-gray text-base sm:text-lg mb-6 leading-relaxed">
                  {{ app()->getLocale() === 'id' ? 'Pantau kecepatan kendaraan secara real-time untuk mendorong kebiasaan berkendara yang lebih aman, mengurangi risiko operasional, dan menjaga armada tetap berjalan secara efisien.' : 'Monitor vehicle speed in real time to encourage safer driving, reduce operational risks, and keep your fleet running efficiently.' }}
                </p>
                <a href="{{ url('/our-solutions') }}?tab=speedtracker" class="inline-flex items-center gap-2 btn-primary px-6 py-2.5 text-sm font-semibold">
                  <span>{{ app()->getLocale() === 'id' ? 'Pelajari Lebih Lanjut' : 'Learn More' }}</span>
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
              </div>

            </div>

            <!-- Slide Nav Buttons & Fraction Indicator -->
            <div class="flex items-center gap-4 pt-6">
              <button id="sol-prev" class="w-10 h-10 rounded-full border border-gray-200 flex items-center justify-center hover:bg-brand-blue hover:text-white hover:border-brand-blue transition-colors" aria-label="Previous solution">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
              </button>
              <button id="sol-next" class="w-10 h-10 rounded-full border border-gray-200 flex items-center justify-center hover:bg-brand-blue hover:text-white hover:border-brand-blue transition-colors" aria-label="Next solution">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
              </button>
              <span id="sol-indicator" class="text-sm font-semibold text-gray-500 tracking-wider">1 / 7</span>
            </div>
          </div>

          <!-- Solutions Illustration Graphic -->
          <div class="lg:col-span-6 flex justify-center">
            <img src="{{ asset('wp-content/uploads/2025/12/Group-1935.webp') }}" alt="Solutions illustration" class="w-full max-w-lg object-contain drop-shadow-xl" />
          </div>

        </div>

      </div>
    </section>

    <!-- ==================== ABOUT US BANNER SECTION ==================== -->
    <section class="py-12 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-3xl bg-cover bg-center bg-no-repeat p-8 sm:p-12 lg:p-16 text-white shadow-2xl" style="background-image: url('{{ asset('wp-content/uploads/2024/09/home_wanita_bg-jpg.webp') }}');">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
            
            <div class="lg:col-span-7 space-y-6">
              <span class="hms-badge-white">{{ app()->getLocale() === 'id' ? 'Tentang Kami' : 'About Us' }}</span>
              <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight">
                @if(app()->getLocale() === 'id')
                  Cari tahu bagaimana Helios Mobility Suite dapat mengoptimalkan strategi mobile perusahaan.
                @else
                  Discover how Helios Mobility Suite can transform your mobile strategy.
                @endif
              </h2>
              <div class="pt-2">
                <a href="{{ url('/about-us') }}" class="btn-white inline-block px-8 py-3.5 text-sm font-bold shadow-lg">
                  {{ app()->getLocale() === 'id' ? 'Selengkapnya' : 'Learn More' }}
                </a>
              </div>
            </div>

            <div class="lg:col-span-5 flex justify-center lg:justify-end">
              <img src="{{ asset('wp-content/uploads/2024/09/Group-1936-3.webp') }}" alt="Transform Mobile Strategy" class="w-full max-w-md object-contain drop-shadow-2xl" />
            </div>

          </div>
        </div>
      </div>
    </section>

    <!-- ==================== USED CASE CAROUSEL SECTION ==================== -->
    <section class="py-16 lg:py-24 bg-slate-50 border-t border-slate-100">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-6">
          <span class="hms-badge">{{ app()->getLocale() === 'id' ? 'Studi Kasus' : 'Used Case' }}</span>
        </div>
        
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
          <div class="space-y-3">
            <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-dark">
              @if(app()->getLocale() === 'id')
                Bagaimana HMS Mendukung Berbagai Industri?
              @else
                How HMS Supports Every Industry?
              @endif
            </h2>
            @if(app()->getLocale() === 'id')
              <p class="text-brand-gray text-base max-w-2xl">
                Temukan bagaimana HMS membantu organisasi mengelola perangkat mobile, mendukung tim lapangan, dan menjaga operasional bisnis tetap berjalan lancar.
              </p>
            @else
              <p class="text-brand-gray text-base max-w-2xl">
                Discover how HMS helps organizations manage mobile devices, support frontline teams, and keep business operations running smoothly.
              </p>
            @endif
          </div>
          <!-- Carousel Arrows -->
          <div class="flex items-center gap-3">
            <button id="case-prev" class="w-12 h-12 rounded-full bg-white border border-gray-200 flex items-center justify-center hover:bg-brand-blue hover:border-brand-blue shadow-sm transition-all group" aria-label="Previous case">
              <img src="{{ asset('wp-content/uploads/2024/09/arrows.png') }}" alt="Previous" class="w-6 h-6 object-contain group-hover:brightness-0 group-hover:invert transition-all" />
            </button>
            <button id="case-next" class="w-12 h-12 rounded-full bg-white border border-gray-200 flex items-center justify-center hover:bg-brand-blue hover:border-brand-blue shadow-sm transition-all group" aria-label="Next case">
              <img src="{{ asset('wp-content/uploads/2024/09/arrows.png') }}" alt="Next" class="w-6 h-6 object-contain scale-x-[-1] group-hover:brightness-0 group-hover:invert transition-all" />
            </button>
          </div>
        </div>

        <!-- Used Case Cards Slider Container -->
        <div id="used-cases-slider" class="flex gap-6 overflow-x-auto scroll-smooth snap-x snap-mandatory pb-6 no-scrollbar">
          
          <!-- Card 1: Manufacture -->
          <div class="flex-shrink-0 w-[88vw] sm:w-[calc(50%-12px)] lg:w-[calc(33.333%-16px)] snap-start bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-md hover:shadow-xl transition-all duration-300 flex flex-col justify-between p-5">
            <div>
              <div class="rounded-xl overflow-hidden mb-4 bg-slate-50 flex items-center justify-center p-2 border border-slate-100/80 aspect-[4/3]">
                <img src="{{ asset('wp-content/uploads/2024/09/Frame-35226.webp') }}" alt="Manufacturing Operations" class="w-full h-full object-contain transition-transform duration-300 hover:scale-105" />
              </div>
              <h4 class="text-base sm:text-lg font-bold text-brand-dark mb-2">{{ app()->getLocale() === 'id' ? 'Operasional Manufaktur' : 'Manufacturing Operations' }}</h4>
              <p class="text-brand-gray text-xs sm:text-sm leading-relaxed mb-4 line-clamp-3">
                {{ app()->getLocale() === 'id' ? 'Optimalkan produksi, quality control, pergudangan, dan distribusi dengan perangkat mobile yang dikelola secara terpusat. Kelola seluruh perangkat dari satu platform sekaligus memberikan akses yang aman ke aplikasi yang digunakan di area produksi.' : 'Keep production moving with mobile devices that are ready for everyday operations. Manage devices from one place while giving workers secure access to the applications they rely on across the production floor.' }}
              </p>
            </div>
            <div>
              <hr class="border-gray-100 my-3" />
              <div class="flex items-center justify-between gap-3">
                <a href="{{ url('/used-case/manufacture') }}" class="text-brand-blue text-xs sm:text-sm font-semibold hover:underline flex items-center gap-1 group">
                  <span>{{ app()->getLocale() === 'id' ? 'Lihat Use Case Manufaktur' : 'Read Manufacturing Use Cases' }}</span>
                  <span class="group-hover:translate-x-1 transition-transform">→</span>
                </a>
              </div>
            </div>
          </div>

          <!-- Card 2: Multifinance -->
          <div class="flex-shrink-0 w-[88vw] sm:w-[calc(50%-12px)] lg:w-[calc(33.333%-16px)] snap-start bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-md hover:shadow-xl transition-all duration-300 flex flex-col justify-between p-5">
            <div>
              <div class="rounded-xl overflow-hidden mb-4 bg-slate-50 flex items-center justify-center p-2 border border-slate-100/80 aspect-[4/3]">
                <img src="{{ asset('wp-content/uploads/2024/09/Frame-35226-1.webp') }}" alt="Multifinance Operations" class="w-full h-full object-contain transition-transform duration-300 hover:scale-105" />
              </div>
              <h4 class="text-base sm:text-lg font-bold text-brand-dark mb-2">{{ app()->getLocale() === 'id' ? 'Operasional Pembiayaan' : 'Multifinance Operations' }}</h4>
              <p class="text-brand-gray text-xs sm:text-sm leading-relaxed mb-4 line-clamp-3">
                {{ app()->getLocale() === 'id' ? 'Bantu surveyor, tim sales, dan auditor tetap produktif di mana pun mereka bekerja. Kelola perangkat bisnis secara terpusat sekaligus melindungi informasi pelanggan dalam setiap proses kerja.' : 'Support surveyors, sales teams, and auditors stay productive wherever they work. Manage business devices centrally while protecting customer information throughout every interaction.' }}
              </p>
            </div>
            <div>
              <hr class="border-gray-100 my-3" />
              <div class="flex items-center justify-between gap-3">
                <a href="{{ url('/used-case/multifinance') }}" class="text-brand-blue text-xs sm:text-sm font-semibold hover:underline flex items-center gap-1 group">
                  <span>{{ app()->getLocale() === 'id' ? 'Lihat Use Case Pembiayaan' : 'Read Multifinance Use Cases' }}</span>
                  <span class="group-hover:translate-x-1 transition-transform">→</span>
                </a>
              </div>
            </div>
          </div>

          <!-- Card 3: Distribution -->
          <div class="flex-shrink-0 w-[88vw] sm:w-[calc(50%-12px)] lg:w-[calc(33.333%-16px)] snap-start bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-md hover:shadow-xl transition-all duration-300 flex flex-col justify-between p-5">
            <div>
              <div class="rounded-xl overflow-hidden mb-4 bg-slate-50 flex items-center justify-center p-2 border border-slate-100/80 aspect-[4/3]">
                <img src="{{ asset('wp-content/uploads/2024/09/Group-1878-1.webp') }}" alt="Distribution Operations" class="w-full h-full object-contain transition-transform duration-300 hover:scale-105" />
              </div>
              <h4 class="text-base sm:text-lg font-bold text-brand-dark mb-2">{{ app()->getLocale() === 'id' ? 'Operasional Distribusi' : 'Distribution Operations' }}</h4>
              <p class="text-brand-gray text-xs sm:text-sm leading-relaxed mb-4 line-clamp-3">
                {{ app()->getLocale() === 'id' ? 'Jaga pengemudi dan tim distribusi tetap terhubung selama proses pengiriman. Lacak perangkat, pantau lokasi, dan kelola operasional dari satu platform untuk meningkatkan visibilitas di seluruh jaringan distribusi.' : 'Keep drivers and delivery teams connected throughout every delivery. Track devices, monitor locations, and manage operations from a single platform to improve visibility across your distribution network.' }}
              </p>
            </div>
            <div>
              <hr class="border-gray-100 my-3" />
              <div class="flex items-center justify-between gap-3">
                <a href="{{ url('/used-case/distribution') }}" class="text-brand-blue text-xs sm:text-sm font-semibold hover:underline flex items-center gap-1 group">
                  <span>{{ app()->getLocale() === 'id' ? 'Lihat Use Case Distribusi' : 'Read Distribution Use Cases' }}</span>
                  <span class="group-hover:translate-x-1 transition-transform">→</span>
                </a>
              </div>
            </div>
          </div>

          <!-- Card 4: Agriculture -->
          <div class="hidden flex-shrink-0 w-full md:w-[calc(50%-12px)] lg:w-[calc(33.333%-16px)] snap-start bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-md hover:shadow-xl transition-all duration-300 flex flex-col justify-between p-5">
            <div>
              <div class="rounded-xl overflow-hidden mb-4 bg-slate-50 flex items-center justify-center p-2 border border-slate-100/80 aspect-[4/3]">
                <img src="{{ asset('wp-content/uploads/2024/09/Group-1960.webp') }}" alt="Agriculture Operations" class="w-full h-full object-contain transition-transform duration-300 hover:scale-105" />
              </div>
              <h4 class="text-base sm:text-lg font-bold text-brand-dark mb-2">{{ app()->getLocale() === 'id' ? 'Operasional Pertanian' : 'Agriculture Operations' }}</h4>
              <p class="text-brand-gray text-xs sm:text-sm leading-relaxed mb-4 line-clamp-3">
                {{ app()->getLocale() === 'id' ? 'Dukung tim lapangan yang bekerja di area pertanian dengan perangkat mobile yang andal, pelacakan lokasi, dan akses aman ke aplikasi operasional. Tetap terhubung di mana pun pekerjaan dilakukan.' : 'In agriculture, farmers face challenges in maintaining reliable connectivity and device efficiency across vast, remote areas. Keeping devices charged, preventing loss in large fields, and ensuring timely communication are crucial to productivity. These demands underscore the need for durable technology solutions that keep farmers connected and efficient, even in the most challenging environments.' }}
              </p>
            </div>
            <div>
              <hr class="border-gray-100 my-3" />
              <div class="flex items-center justify-between gap-3">
                <a href="{{ url('/used-case/agriculture') }}" class="text-brand-blue text-xs sm:text-sm font-semibold hover:underline flex items-center gap-1 group">
                  <span>{{ app()->getLocale() === 'id' ? 'Lihat Use Case Pertanian' : 'Read Agriculture Use Cases' }}</span>
                  <span class="group-hover:translate-x-1 transition-transform">→</span>
                </a>
              </div>
            </div>
          </div>

          <!-- Card 5: Retail -->
          <div class="flex-shrink-0 w-[88vw] sm:w-[calc(50%-12px)] lg:w-[calc(33.333%-16px)] snap-start bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-md hover:shadow-xl transition-all duration-300 flex flex-col justify-between p-5">
            <div>
              <div class="rounded-xl overflow-hidden mb-4 bg-slate-50 flex items-center justify-center p-2 border border-slate-100/80 aspect-[4/3]">
                <img src="{{ asset('wp-content/uploads/2024/09/Group-1907.webp') }}" alt="Retail Operations" class="w-full h-full object-contain transition-transform duration-300 hover:scale-105" />
              </div>
              <h4 class="text-base sm:text-lg font-bold text-brand-dark mb-2">{{ app()->getLocale() === 'id' ? 'Operasional Retail' : 'Retail Operations' }}</h4>
              <p class="text-brand-gray text-xs sm:text-sm leading-relaxed mb-4 line-clamp-3">
                {{ app()->getLocale() === 'id' ? 'Mulai dari perangkat point-of-sale hingga self-service kiosk, pastikan setiap perangkat siap mendukung operasional harian. Kelola pembaruan, pengaturan, dan keamanan dari satu platform untuk menghadirkan pengalaman pelanggan yang konsisten.' : 'From point-of-sale devices to self-service kiosks, keep every device ready for daily operations. Manage updates, settings, and security from one place while delivering a consistent customer experience.' }}
              </p>
            </div>
            <div>
              <hr class="border-gray-100 my-3" />
              <div class="flex items-center justify-between gap-3">
                <a href="{{ url('/used-case/retail') }}" class="text-brand-blue text-xs sm:text-sm font-semibold hover:underline flex items-center gap-1 group">
                  <span>{{ app()->getLocale() === 'id' ? 'Lihat Use Case Retail' : 'Read Retail Use Cases' }}</span>
                  <span class="group-hover:translate-x-1 transition-transform">→</span>
                </a>
              </div>
            </div>
          </div>

          <!-- Card 6: Mining -->
          <div class="flex-shrink-0 w-[88vw] sm:w-[calc(50%-12px)] lg:w-[calc(33.333%-16px)] snap-start bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-md hover:shadow-xl transition-all duration-300 flex flex-col justify-between p-5">
            <div>
              <div class="rounded-xl overflow-hidden mb-4 bg-slate-50 flex items-center justify-center p-2 border border-slate-100/80 aspect-[4/3]">
                <img src="{{ asset('wp-content/uploads/2024/09/Group-1888.webp') }}" alt="Mining Operations" class="w-full h-full object-contain transition-transform duration-300 hover:scale-105" />
              </div>
              <h4 class="text-base sm:text-lg font-bold text-brand-dark mb-2">{{ app()->getLocale() === 'id' ? 'Operasional Pertambangan' : 'Mining Operations' }}</h4>
              <p class="text-brand-gray text-xs sm:text-sm leading-relaxed mb-4 line-clamp-3">
                {{ app()->getLocale() === 'id' ? 'Dukung tim yang bekerja di berbagai lokasi tambang dengan perangkat mobile yang dikelola secara terpusat dan komunikasi yang andal. Tingkatkan visibilitas operasional sekaligus membantu pekerja tetap terhubung dan produktif.' : 'Support teams working across remote mining sites with centrally managed mobile devices and reliable communication. Maintain visibility across field operations while helping employees stay connected and productive.' }}
              </p>
            </div>
            <div>
              <hr class="border-gray-100 my-3" />
              <div class="flex items-center justify-between gap-3">
                <a href="{{ url('/used-case/mining') }}" class="text-brand-blue text-xs sm:text-sm font-semibold hover:underline flex items-center gap-1 group">
                  <span>{{ app()->getLocale() === 'id' ? 'Lihat Use Case Pertambangan' : 'Read Mining Use Cases' }}</span>
                  <span class="group-hover:translate-x-1 transition-transform">→</span>
                </a>
              </div>
            </div>
          </div>

          <!-- Card 7: Plantation -->
          <div class="flex-shrink-0 w-[88vw] sm:w-[calc(50%-12px)] lg:w-[calc(33.333%-16px)] snap-start bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-md hover:shadow-xl transition-all duration-300 flex flex-col justify-between p-5">
            <div>
              <div class="rounded-xl overflow-hidden mb-4 bg-slate-50 flex items-center justify-center p-2 border border-slate-100/80 aspect-[4/3]">
                <img src="{{ asset('wp-content/uploads/2024/09/Group-1876.webp') }}" alt="Plantation Operations" class="w-full h-full object-contain transition-transform duration-300 hover:scale-105" />
              </div>
              <h4 class="text-base sm:text-lg font-bold text-brand-dark mb-2">{{ app()->getLocale() === 'id' ? 'Operasional Perkebunan' : 'Plantation Operations' }}</h4>
              <p class="text-brand-gray text-xs sm:text-sm leading-relaxed mb-4 line-clamp-3">
                {{ app()->getLocale() === 'id' ? 'Digitalisasi pencatatan hasil panen dan tingkatkan komunikasi antara pekerja lapangan dan kantor pusat. Kelola perangkat mobile secara terpusat sekaligus menjaga informasi operasional tetap akurat dan selalu diperbarui.' : 'Digitize harvest reporting and improve communication between field workers and headquarters. Manage mobile devices centrally while keeping operational information accurate and up to date.' }}
              </p>
            </div>
            <div>
              <hr class="border-gray-100 my-3" />
              <div class="flex items-center justify-between gap-3">
                <a href="{{ url('/used-case/plantation') }}" class="text-brand-blue text-xs sm:text-sm font-semibold hover:underline flex items-center gap-1 group">
                  <span>{{ app()->getLocale() === 'id' ? 'Lihat Use Case Perkebunan' : 'Read Plantation Use Cases' }}</span>
                  <span class="group-hover:translate-x-1 transition-transform">→</span>
                </a>
              </div>
            </div>
          </div>

          <!-- Card 8: Education -->
          <div class="flex-shrink-0 w-[88vw] sm:w-[calc(50%-12px)] lg:w-[calc(33.333%-16px)] snap-start bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-md hover:shadow-xl transition-all duration-300 flex flex-col justify-between p-5">
            <div>
              <div class="rounded-xl overflow-hidden mb-4 bg-slate-50 flex items-center justify-center p-2 border border-slate-100/80 aspect-[4/3]">
                <img src="{{ asset('wp-content/uploads/2024/09/Group-1876-1.webp') }}" alt="Education Operations" class="w-full h-full object-contain transition-transform duration-300 hover:scale-105" />
              </div>
              <h4 class="text-base sm:text-lg font-bold text-brand-dark mb-2">{{ app()->getLocale() === 'id' ? 'Operasional Pendidikan' : 'Education Operations' }}</h4>
              <p class="text-brand-gray text-xs sm:text-sm leading-relaxed mb-4 line-clamp-3">
                {{ app()->getLocale() === 'id' ? 'Permudah pengelolaan perangkat bersama di ruang kelas, perpustakaan, dan area administrasi sekolah. Pastikan perangkat selalu siap digunakan untuk kegiatan belajar sekaligus melindungi data sekolah dan menyederhanakan pengelolaannya.' : 'Make it easier to manage shared devices across classrooms, libraries, and school offices. Keep devices ready for learning while protecting school data and simplifying device administration.' }}
              </p>
            </div>
            <div>
              <hr class="border-gray-100 my-3" />
              <div class="flex items-center justify-between gap-3">
                <a href="{{ url('/used-case/education') }}" class="text-brand-blue text-xs sm:text-sm font-semibold hover:underline flex items-center gap-1 group">
                  <span>{{ app()->getLocale() === 'id' ? 'Lihat Use Case Pendidikan' : 'Read Education Use Cases' }}</span>
                  <span class="group-hover:translate-x-1 transition-transform">→</span>
                </a>
              </div>
            </div>
          </div>

          <!-- Card 9: FMCG -->
          <div class="flex-shrink-0 w-[88vw] sm:w-[calc(50%-12px)] lg:w-[calc(33.333%-16px)] snap-start bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-md hover:shadow-xl transition-all duration-300 flex flex-col justify-between p-5">
            <div>
              <div class="rounded-xl overflow-hidden mb-4 bg-slate-50 flex items-center justify-center p-2 border border-slate-100/80 aspect-[4/3]">
                <img src="{{ asset('wp-content/uploads/2024/09/Group-1876-2.webp') }}" alt="FMCG Operations" class="w-full h-full object-contain transition-transform duration-300 hover:scale-105" />
              </div>
              <h4 class="text-base sm:text-lg font-bold text-brand-dark mb-2">{{ app()->getLocale() === 'id' ? 'Operasional FMCG' : 'FMCG Operations' }}</h4>
              <p class="text-brand-gray text-xs sm:text-sm leading-relaxed mb-4 line-clamp-3">
                {{ app()->getLocale() === 'id' ? 'Bekali tim sales lapangan dan merchandising dengan perangkat yang mendukung produktivitas sepanjang hari. Kelola seluruh perangkat bisnis dari satu platform dan jaga operasional tetap berjalan di gudang, distributor, hingga toko retail.' : 'Give field sales and merchandising teams the tools they need to stay productive throughout the day. Manage business devices from one platform and keep operations moving across warehouses, distributors, and retail stores.' }}
              </p>
            </div>
            <div>
              <hr class="border-gray-100 my-3" />
              <div class="flex items-center justify-between gap-3">
                <a href="{{ url('/used-case/fmcg') }}" class="text-brand-blue text-xs sm:text-sm font-semibold hover:underline flex items-center gap-1 group">
                  <span>{{ app()->getLocale() === 'id' ? 'Lihat Use Case FMCG' : 'Read FMCG Use Cases' }}</span>
                  <span class="group-hover:translate-x-1 transition-transform">→</span>
                </a>
              </div>
            </div>
          </div>

        </div>

      </div>
    </section>

    <!-- ==================== WHY US? SECTION ==================== -->
    <section class="py-16 lg:py-24 bg-gradient-to-r from-[#5D94FF] to-[#2670FF] bg-cover bg-center text-white relative" style="background-image: url('{{ asset('wp-content/uploads/2024/09/bg-whyus-home-jpg.webp') }}');">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
          <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight">{{ app()->getLocale() === 'id' ? 'Mengapa Memilih HMS?' : 'Why Choose HMS?' }}</h2>
          <p class="text-blue-100 text-base sm:text-lg">
            {{ app()->getLocale() === 'id' ? 'Cari tahu bagaimana Helios Mobility Suite dapat menyederhanakan pengelolaan perangkat mobile untuk perusahaan.' : 'Discover How Helios Mobility Suite Can Simplify Mobile Device Management for Businesses' }}
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          
          <!-- Feature 1: Built to Fit & Scale -->
          <div class="bg-white rounded-2xl p-6 border border-gray-100 hover:shadow-lg transition-all">
            <div class="rounded-xl overflow-hidden mb-5">
              <img src="{{ asset('wp-content/uploads/2024/09/hand-holding-cell-phone-with-screen-displaying-lot-numbers-graphs-768x426.webp') }}" alt="Built to Fit & Scale" class="w-full h-44 object-cover" />
            </div>
            <div class="flex items-center gap-3 mb-3">
              <img src="{{ asset('wp-content/uploads/2024/09/Layer2_1.png') }}" alt="Icon" class="w-10 h-10 object-contain" />
              <h3 class="text-lg font-bold text-gray-900">{{ app()->getLocale() === 'id' ? 'Siap Mendukung Bisnis Anda' : 'Built to Fit & Scale' }}</h3>
            </div>
            <p class="text-sm text-gray-600 leading-relaxed">
              {{ app()->getLocale() === 'id' ? 'Sesuaikan HMS dengan kebutuhan perusahaan dan perluas penggunaannya seiring pertumbuhan bisnis.' : 'Adapt HMS to your needs and scale as your business grows.' }}
            </p>
          </div>

          <!-- Feature 2: Unified Device & App Management -->
          <div class="bg-white rounded-2xl p-6 border border-gray-100 hover:shadow-lg transition-all">
            <div class="rounded-xl overflow-hidden mb-5">
              <img src="{{ asset('wp-content/uploads/2024/09/person-is-holding-tablet-with-graph-it-768x426.webp') }}" alt="Unified Device & App Management" class="w-full h-44 object-cover" />
            </div>
            <div class="flex items-center gap-3 mb-3">
              <img src="{{ asset('wp-content/uploads/2024/09/comprehensive.png') }}" alt="Icon" class="w-10 h-10 object-contain" />
              <h3 class="text-lg font-bold text-gray-900">{{ app()->getLocale() === 'id' ? 'Kendali Perangkat & Aplikasi Terpusat' : 'Unified Device & App Management' }}</h3>
            </div>
            <p class="text-sm text-gray-600 leading-relaxed">
              {{ app()->getLocale() === 'id' ? 'Kelola perangkat dan aplikasi dalam satu platform untuk menyederhanakan administrasi.' : 'Manage devices and applications in one platform to reduce administrative complexity.' }}
            </p>
          </div>

          <!-- Feature 3: Security & Compliance Support -->
          <div class="bg-white rounded-2xl p-6 border border-gray-100 hover:shadow-lg transition-all">
            <div class="rounded-xl overflow-hidden mb-5">
              <img src="{{ asset('wp-content/uploads/2024/09/hand-taps-sase-icon-smartphone-representing-secure-network-access-modern-office-768x426.webp') }}" alt="Security & Compliance Support" class="w-full h-44 object-cover" />
            </div>
            <div class="flex items-center gap-3 mb-3">
              <img src="{{ asset('wp-content/uploads/2024/09/Group-1825.png') }}" alt="Icon" class="w-10 h-10 object-contain" />
              <h3 class="text-lg font-bold text-gray-900">{{ app()->getLocale() === 'id' ? 'Dukungan Keamanan & Kepatuhan' : 'Security & Compliance Support' }}</h3>
            </div>
            <p class="text-sm text-gray-600 leading-relaxed">
              {{ app()->getLocale() === 'id' ? 'Lindungi data bisnis dan terapkan kebijakan keamanan untuk mendukung kepatuhan perusahaan.' : 'Protect business data, enforce policies, and support compliance requirements.' }}
            </p>
          </div>

          <!-- Feature 4: Local Expertise -->
          <div class="bg-white rounded-2xl p-6 border border-gray-100 hover:shadow-lg transition-all">
            <div class="rounded-xl overflow-hidden mb-5">
              <img src="{{ asset('wp-content/uploads/2024/09/team-software-developers-collaborating-modern-office-working-jpg.webp') }}" alt="Local Expertise" class="w-full h-44 object-cover" />
            </div>
            <div class="flex items-center gap-3 mb-3">
              <img src="{{ asset('wp-content/uploads/2024/09/Layer_1.png') }}" alt="Icon" class="w-10 h-10 object-contain" />
              <h3 class="text-lg font-bold text-gray-900">{{ app()->getLocale() === 'id' ? 'Dukungan Tim Lokal' : 'Local Expertise' }}</h3>
            </div>
            <p class="text-sm text-gray-600 leading-relaxed">
              {{ app()->getLocale() === 'id' ? 'Dapatkan dukungan tim lokal untuk penerapan solusi dan pengelolaan perangkat.' : 'Access expert guidance and technical support from a local team.' }}
            </p>
          </div>

          <!-- Feature 5: Android Enterprise Partner -->
          <div class="bg-white rounded-2xl p-6 border border-gray-100 hover:shadow-lg transition-all">
            <div class="rounded-xl overflow-hidden mb-5">
              <img src="{{ asset('wp-content/uploads/2024/09/smart-network-technology-ai-data-protection-mixed-devices-768x426.webp') }}" alt="Android Enterprise Partner" class="w-full h-44 object-cover" />
            </div>
            <div class="flex items-center gap-3 mb-3">
              <img src="{{ asset('wp-content/uploads/2024/09/andro.png') }}" alt="Icon" class="w-10 h-10 object-contain" />
              <h3 class="text-lg font-bold text-gray-900">Android Enterprise Partner</h3>
            </div>
            <p class="text-sm text-gray-600 leading-relaxed">
              {{ app()->getLocale() === 'id' ? 'Mendukung pengelolaan perangkat Android untuk kebutuhan bisnis sesuai standar dan praktik terbaik perusahaan' : 'Certified integration supports device management aligned with enterprise standards and best practices.' }}
            </p>
          </div>

        </div>

      </div>
    </section>

    <!-- ==================== SUCCESS STORY (TESTIMONIALS) ==================== -->
    <section class="py-16 lg:py-24 relative overflow-hidden bg-white">

      <!-- Decorative circles -->
      {{-- Pojok kiri atas --}}
      <span class="absolute rounded-full pointer-events-none" style="top:16px;left:20px;width:52px;height:52px;background:#60a5fa;opacity:0.4;"></span>
      <span class="absolute rounded-full pointer-events-none" style="top:60px;left:80px;width:18px;height:18px;background:#22d3ee;opacity:0.55;"></span>
      <span class="absolute rounded-full pointer-events-none" style="top:110px;left:36px;width:10px;height:10px;background:#818cf8;opacity:0.5;"></span>

      {{-- Kiri tengah & bawah --}}
      <span class="absolute rounded-full pointer-events-none" style="top:50%;left:28px;width:36px;height:36px;background:#a78bfa;opacity:0.38;margin-top:-18px;"></span>
      <span class="absolute rounded-full pointer-events-none" style="bottom:40px;left:20px;width:56px;height:56px;background:#6366f1;opacity:0.28;"></span>
      <span class="absolute rounded-full pointer-events-none" style="bottom:80px;left:90px;width:14px;height:14px;background:#38bdf8;opacity:0.55;"></span>

      {{-- Tengah atas & bawah --}}
      <span class="absolute rounded-full pointer-events-none" style="top:20px;left:42%;width:22px;height:22px;background:#c084fc;opacity:0.45;"></span>
      <span class="absolute rounded-full pointer-events-none" style="bottom:24px;left:48%;width:16px;height:16px;background:#06b6d4;opacity:0.5;"></span>
      <span class="absolute rounded-full pointer-events-none" style="top:55%;left:38%;width:10px;height:10px;background:#3b82f6;opacity:0.45;"></span>

      {{-- Pojok kanan atas --}}
      <span class="absolute rounded-full pointer-events-none" style="top:14px;right:24px;width:48px;height:48px;background:#818cf8;opacity:0.35;"></span>
      <span class="absolute rounded-full pointer-events-none" style="top:70px;right:86px;width:20px;height:20px;background:#0ea5e9;opacity:0.5;"></span>
      <span class="absolute rounded-full pointer-events-none" style="top:120px;right:30px;width:12px;height:12px;background:#22d3ee;opacity:0.55;"></span>

      {{-- Kanan tengah & bawah --}}
      <span class="absolute rounded-full pointer-events-none" style="top:50%;right:24px;width:32px;height:32px;background:#60a5fa;opacity:0.4;margin-top:-16px;"></span>
      <span class="absolute rounded-full pointer-events-none" style="bottom:36px;right:18px;width:60px;height:60px;background:#a78bfa;opacity:0.25;"></span>
      <span class="absolute rounded-full pointer-events-none" style="bottom:88px;right:92px;width:14px;height:14px;background:#c084fc;opacity:0.5;"></span>

      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        
        <div class="mb-4">
          <span class="hms-badge">{{ app()->getLocale() === 'id' ? 'Kisah Sukses' : 'Success Story' }}</span>
        </div>
        <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-dark mb-12">
          {{ app()->getLocale() === 'id' ? 'Belajar dari Kesuksesan Pelanggan Kami' : 'Learn from Our Customers Success' }}
        </h2>

        <!-- Testimonial Quote Box -->
        <div class="bg-slate-50 border border-slate-100 rounded-3xl p-8 sm:p-12 relative shadow-sm">
          
          <!-- Testimonial 1 (BAF) -->
          <div id="testi-1" class="space-y-6">
            <p class="text-base sm:text-xl font-medium text-gray-700 leading-relaxed italic">
              @if(app()->getLocale() === 'id')
                <span class="block not-italic font-extrabold text-brand-dark text-lg sm:text-xl mb-3">BAF</span>
                "HMS hadir bagi BAF sebagai solusi untuk mengelola, mengamankan, dan memelihara perangkat kerja. Fitur keamanan data dan pengelolaan perangkat mendukung produktivitas karyawan sekaligus membantu mengurangi risiko kecurangan yang dapat mengganggu operasional."
              @else
                "Helios introduced the Helios Mobile Suite (HMS) to BAF as a mobile device solution that may help companies with their mobility demands, such as data security features and mobile device management, in order to boost employee productivity. Helios HMS also offers complete solutions, starting from managing, securing, and maintaining office mobile devices. As an outcome, companies may avoid all types of fraud risks that are destructive to their operations."
              @endif
            </p>
            <div class="flex justify-center text-brand-blue">
              <svg class="w-8 h-8 opacity-40" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
            </div>
          </div>

          <!-- Testimonial 2 (Haus!) -->
          <div id="testi-2" class="space-y-6 hidden">
            <p class="text-base sm:text-xl font-medium text-gray-700 leading-relaxed italic">
              @if(app()->getLocale() === 'id')
                <span class="block not-italic font-extrabold text-brand-dark text-lg sm:text-xl mb-3">Haus!</span>
                "HMS mendukung kebutuhan Haus! dengan portal admin yang mudah digunakan, harga terjangkau, serta rencana pengembangan yang selaras dengan infrastruktur teknologinya. Mode kiosk, notifikasi push, dan informasi perangkat secara real time turut membantu komunikasi dengan seluruh cabang."
              @else
                "The Helios Mobile Suite (HMS) features required by Haus!, such as a friendly admin portal that is very easy for our colleagues to use, are also affordably priced. Most importantly, the route map aligns to our technological infrastructure. Additional HMS features, such as the fashion kiosk, push notifications, and real-time device information, help us communicate with all branches."
              @endif
            </p>
            <div class="flex justify-center text-brand-blue">
              <svg class="w-8 h-8 opacity-40" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
            </div>
          </div>

          <!-- Customer Switcher Buttons -->
          <div class="flex items-center justify-center gap-6 pt-8 border-t border-gray-200/80 mt-8">
            
            <button id="btn-testi-1" class="flex items-center gap-4 p-3 rounded-2xl border-2 border-brand-blue bg-blue-50/50 transition-all">
              <img src="{{ asset('wp-content/uploads/2024/09/baf.png') }}" alt="BAF" class="h-10 w-auto object-contain" />
              <div class="text-left">
                <div class="font-bold text-sm text-gray-900">Bambang Suprijadi</div>
                <div class="text-xs text-gray-500">Director</div>
              </div>
            </button>

            <button id="btn-testi-2" class="flex items-center gap-4 p-3 rounded-2xl border border-gray-200 hover:border-brand-blue transition-all">
              <img src="{{ asset('wp-content/uploads/2024/09/haus.png') }}" alt="Haus!" class="h-10 w-auto object-contain" />
              <div class="text-left">
                <div class="font-bold text-sm text-gray-900">Hidayat</div>
                <div class="text-xs text-gray-500">CTO</div>
              </div>
            </button>

          </div>

        </div>

      </div>
    </section>

    <!-- ==================== BLOG / INSIGHTS PREVIEW ==================== -->
    <section class="py-16 lg:py-24 bg-slate-50 border-t border-slate-100">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
          <div class="space-y-3">
            <span class="hms-badge">{{ app()->getLocale() === 'id' ? 'Wawasan & Berita' : 'Blog' }}</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-dark">
              @if(app()->getLocale() === 'id')
                Ikuti Perkembangan Enterprise Mobility
              @else
                Stay Up to Speed on Enterprise Mobility
              @endif
            </h2>
            <p class="text-brand-gray text-base max-w-2xl">
              @if(app()->getLocale() === 'id')
                Temukan tips dan wawasan untuk mengelola perangkat mobile, memperkuat keamanan, dan mendukung produktivitas tim.
              @else
                Find tips and insights on managing mobile devices, strengthening security, and supporting productive teams.
              @endif
            </p>
          </div>
          <div>
            <a href="{{ function_exists('localized_url') ? localized_url('/insights') : url('/insights') }}" class="btn-primary inline-block px-7 py-3 text-sm font-semibold shadow-md whitespace-nowrap">
              {{ app()->getLocale() === 'id' ? 'Baca Blog Kami' : 'Explore Our Blog' }}
            </a>
          </div>
        </div>

        @php
          $currentLocale = app()->getLocale();
          $latestPosts = class_exists(\Plugins\Posts\Models\Post::class)
              ? \Plugins\Posts\Models\Post::published()->latest('published_at')->take(3)->get()
              : collect();
        @endphp

        <!-- 3 Blog Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          @forelse($latestPosts as $post)
            @php
              $postTitle = $post->getTranslation('title', $currentLocale) ?: $post->title;
              $postUrl = $post->getUrl($currentLocale);
              $postDate = $post->published_at ? $post->published_at->locale($currentLocale)->translatedFormat('d F Y') : '';
              $readingTime = $post->getReadingTime($currentLocale);
              
              $imgSrc = asset('wp-content/uploads/2026/10/Helios-Mobility-Suite-Mobile-Device-Management-untuk-Operasional-Pertambangan-1024x576.webp');
              if (!empty($post->featured_image)) {
                  if (str_starts_with($post->featured_image, 'http://') || str_starts_with($post->featured_image, 'https://')) {
                      $imgSrc = $post->featured_image;
                  } elseif (str_starts_with($post->featured_image, 'wp-content/') || str_starts_with($post->featured_image, 'themes/') || str_starts_with($post->featured_image, 'storage/')) {
                      $imgSrc = asset($post->featured_image);
                  } else {
                      $imgSrc = asset('storage/' . $post->featured_image);
                  }
              }
            @endphp
            <article class="bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col group">
              <a href="{{ $postUrl }}" class="block overflow-hidden relative">
                <img src="{{ $imgSrc }}" alt="{{ $postTitle }}" class="w-full h-52 object-cover group-hover:scale-105 transition-transform duration-300" />
              </a>
              <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                <div>
                  <div class="flex items-center gap-2 text-xs text-gray-400 mb-2 font-medium">
                    <svg class="w-4 h-4 text-brand-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span>{{ $postDate }}</span>
                    <span>•</span>
                    <span>{{ $readingTime }} min read</span>
                  </div>
                  <h3 class="text-lg font-bold text-brand-dark group-hover:text-brand-blue transition-colors line-clamp-2">
                    <a href="{{ $postUrl }}">{{ $postTitle }}</a>
                  </h3>
                </div>
                <a href="{{ $postUrl }}" class="text-sm font-semibold text-brand-blue inline-flex items-center gap-1 hover:underline">
                  {{ $currentLocale === 'id' ? 'Baca selengkapnya →' : 'Read more →' }}
                </a>
              </div>
            </article>
          @empty
            <div class="col-span-full py-12 text-center text-gray-500">
              <p>{{ $currentLocale === 'id' ? 'Belum ada artikel yang dipublikasikan.' : 'No blog posts published yet.' }}</p>
            </div>
          @endforelse
        </div>

      </div>
    </section>

        <!-- ==================== ENJOY YOUR FREE TRIAL / CONTACT FORM ==================== -->
    <section id="contact" class="py-16 lg:py-24 bg-cover bg-center bg-no-repeat border-t border-gray-100 relative" style="background-image: url('{{ asset('wp-content/uploads/2025/10/Group-1897.webp') }}');">
      <div id="contact-us" class="absolute -top-20"></div>
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-12">
          <span class="hms-badge-white mb-3 inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider">{{ app()->getLocale() === 'id' ? 'Coba Gratis' : 'Free Trial' }}</span>
          <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight">{{ app()->getLocale() === 'id' ? 'Nikmati Uji Coba Gratis Anda' : 'Enjoy Your Free Trial' }}</h2>
        </div>

        <div id="form-general" class="bg-white rounded-3xl p-8 sm:p-12 border border-gray-200/80 shadow-2xl shadow-blue-900/10">
          <div id="home-form-success" class="elementor-message elementor-message-success hidden mb-6 p-5 rounded-2xl bg-green-50 border border-green-200 text-green-800 text-sm font-semibold flex items-center gap-3" role="alert">
            <svg class="w-6 h-6 text-green-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>Terima kasih! Permintaan Anda telah kami terima. Tim spesialis Helios Mobility Suite akan segera menghubungi Anda.</span>
          </div>

          <form id="hms-contact-form" class="elementor-form space-y-6" name="HMS - Free Trial" aria-label="HMS - Free Trial" onsubmit="handleHomeFormSubmit(event)">
            @csrf
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
              <div>
                <label for="form-fullname" class="block text-sm font-semibold text-gray-700 mb-2">{{ app()->getLocale() === 'id' ? 'Nama Lengkap' : 'Full Name' }} <span class="text-red-500">*</span></label>
                <input type="text" name="fullname" id="form-fullname" required placeholder="{{ app()->getLocale() === 'id' ? 'Nama Lengkap' : 'Full Name' }}" class="w-full px-4 py-3.5 rounded-xl bg-[#E7EEF8] border border-[#E7EEF8] focus:border-brand-blue focus:bg-white focus:ring-4 focus:ring-blue-100/60 text-gray-800 placeholder-gray-400 text-sm transition-all outline-none font-medium" />
              </div>
              <div>
                <label for="form-email" class="block text-sm font-semibold text-gray-700 mb-2">{{ app()->getLocale() === 'id' ? 'Email Perusahaan' : 'Working Email' }} <span class="text-red-500">*</span></label>
                <input type="email" name="email" id="form-email" required placeholder="name@company.com" class="w-full px-4 py-3.5 rounded-xl bg-[#E7EEF8] border border-[#E7EEF8] focus:border-brand-blue focus:bg-white focus:ring-4 focus:ring-blue-100/60 text-gray-800 placeholder-gray-400 text-sm transition-all outline-none font-medium" />
              </div>
            </div>

            <!-- WhatsApp Number with Verify -->
            <div>
              <label for="form-whatsapp" class="block text-sm font-semibold text-gray-700 mb-2">{{ app()->getLocale() === 'id' ? 'Nomor WhatsApp' : 'WhatsApp number' }} <span class="text-red-500">*</span></label>
              <div class="flex gap-3">
                <input type="tel" name="whatsapp" id="form-whatsapp" required placeholder="e.g. 08123456789" title="10 to 13 digits number" class="w-full px-4 py-3.5 rounded-xl bg-[#E7EEF8] border border-[#E7EEF8] focus:border-brand-blue focus:bg-white focus:ring-4 focus:ring-blue-100/60 text-gray-800 placeholder-gray-400 text-sm transition-all outline-none font-medium" />
                <button type="button" id="btn-verify-otp" class="btn-primary px-5 sm:px-8 py-3.5 text-xs sm:text-sm font-bold rounded-xl whitespace-nowrap shadow-md hover:shadow-lg transition-all flex items-center justify-center">
                  {{ app()->getLocale() === 'id' ? 'Verifikasi' : 'Verify' }}
                </button>
              </div>
              <!-- Verification badge -->
              <div id="home-wa-verified-badge" class="hidden mt-2 flex items-center gap-2 text-xs font-semibold text-emerald-600 bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-lg w-fit">
                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span>{{ app()->getLocale() === 'id' ? 'Nomor WhatsApp terverifikasi' : 'WhatsApp number verified' }}</span>
              </div>
              <!-- OTP Box -->
              <div id="home-wa-otp-box" class="hidden mt-3 p-4 bg-blue-50/70 border border-blue-100 rounded-xl transition-all">
                <label for="home-otpdigit" class="block text-xs font-semibold text-brand-dark mb-1.5">{{ app()->getLocale() === 'id' ? 'Kode Verifikasi WhatsApp (4 Digit)' : 'WhatsApp Verification Code (4 Digits)' }}</label>
                <div class="flex flex-wrap items-center gap-3">
                  <input type="text" id="home-otpdigit" maxlength="4" pattern="[0-9]{4}" inputmode="numeric" placeholder="1234" class="w-32 px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm text-center font-bold tracking-widest outline-none focus:ring-2 focus:ring-brand-blue" />
                  <button type="button" id="home-btn-confirm-otp" class="px-5 py-2 bg-brand-blue hover:bg-blue-600 text-white text-xs font-bold rounded-lg shadow transition-all">
                    {{ app()->getLocale() === 'id' ? 'Konfirmasi' : 'Confirm' }}
                  </button>
                  <button type="button" id="home-btn-resend-otp" disabled class="text-xs text-gray-500 hover:text-brand-blue font-medium transition-colors disabled:opacity-60 disabled:cursor-not-allowed">
                    {{ app()->getLocale() === 'id' ? 'Kirim Ulang' : 'Resend' }} <span id="home-otp-timer"></span>
                  </button>
                </div>
                <div id="home-otp-msg" class="text-xs mt-2 font-medium hidden"></div>
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
              <div>
                <label for="form-company" class="block text-sm font-semibold text-gray-700 mb-2">{{ app()->getLocale() === 'id' ? 'Nama Perusahaan' : 'Company Name' }} <span class="text-red-500">*</span></label>
                <input type="text" name="company" id="form-company" required placeholder="{{ app()->getLocale() === 'id' ? 'Nama Perusahaan' : 'Company Name' }}" class="w-full px-4 py-3.5 rounded-xl bg-[#E7EEF8] border border-[#E7EEF8] focus:border-brand-blue focus:bg-white focus:ring-4 focus:ring-blue-100/60 text-gray-800 placeholder-gray-400 text-sm transition-all outline-none font-medium" />
              </div>

              <div>
                <label for="form-position" class="block text-sm font-semibold text-gray-700 mb-2">{{ app()->getLocale() === 'id' ? 'Posisi' : 'Position' }} <span class="text-red-500">*</span></label>
                <div class="relative">
                  <select name="position" id="form-position" required class="w-full px-4 py-3.5 rounded-xl bg-[#E7EEF8] border border-[#E7EEF8] focus:border-brand-blue focus:bg-white focus:ring-4 focus:ring-blue-100/60 text-gray-800 text-sm transition-all outline-none appearance-none pr-10 font-medium cursor-pointer">
                    <option value="">{{ app()->getLocale() === 'id' ? 'Pilih Posisi Anda' : 'Choose Your Position' }}</option>
                    <option value="President Director">President Director</option>
                    <option value="C-Level">C-Level</option>
                    <option value="General Manager">General Manager</option>
                    <option value="Manager">Manager</option>
                    <option value="Supervisor/Team Leader">Supervisor/Team Leader</option>
                    <option value="Staff">Staff</option>
                  </select>
                  <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                  </div>
                </div>
              </div>
            </div>

            <div>
              <label for="form-role" class="block text-sm font-semibold text-gray-700 mb-2">{{ app()->getLocale() === 'id' ? 'Peran Kerja' : 'Job Role' }} <span class="text-red-500">*</span></label>
              <div class="relative">
                <select name="role" id="form-role" required class="w-full px-4 py-3.5 rounded-xl bg-[#E7EEF8] border border-[#E7EEF8] focus:border-brand-blue focus:bg-white focus:ring-4 focus:ring-blue-100/60 text-gray-800 text-sm transition-all outline-none appearance-none pr-10 font-medium cursor-pointer">
                  <option value="">{{ app()->getLocale() === 'id' ? 'Pilih Peran Kerja' : 'Choose Job Role' }}</option>
                  <option value="Developer/DBA/System Analysis">Developer/DBA/System Analysis</option>
                  <option value="Finance">Finance</option>
                  <option value="HR">HR</option>
                  <option value="IT/MIS">IT/MIS</option>
                  <option value="Legal">Legal</option>
                  <option value="Logistic/Purchasing">Logistic/Purchasing</option>
                  <option value="Management Operational">Management Operational</option>
                  <option value="Media">Media</option>
                  <option value="Pre-Sales">Pre-Sales</option>
                  <option value="Sales/Frontliner">Sales/Frontliner</option>
                  <option value="System Engineer">System Engineer</option>
                  <option value="User">User</option>
                  <option value="Other">Other</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </div>
              </div>
            </div>

            <div>
              <label for="form-notes" class="block text-sm font-semibold text-gray-700 mb-2">{{ app()->getLocale() === 'id' ? 'Catatan (opsional)' : 'Notes (optional)' }}</label>
              <textarea name="message" id="form-notes" rows="4" placeholder="{{ app()->getLocale() === 'id' ? 'Ceritakan kebutuhan perangkat mobile organisasi Anda...' : 'Tell us about your organization\'s device fleet and requirements...' }}" class="w-full px-4 py-3.5 rounded-xl bg-[#E7EEF8] border border-[#E7EEF8] focus:border-brand-blue focus:bg-white focus:ring-4 focus:ring-blue-100/60 text-gray-800 placeholder-gray-400 text-sm transition-all outline-none font-medium resize-y"></textarea>
            </div>

            <!-- Agreement Checkbox -->
            <div class="pt-1">
              <label class="flex items-start gap-3 cursor-pointer">
                <input type="checkbox" id="form-agree" required class="mt-1 h-4 w-4 rounded border-gray-300 text-brand-blue focus:ring-brand-blue cursor-pointer" />
                <span class="text-xs text-gray-500 leading-relaxed">
                  @if(app()->getLocale() === 'id')
                    Dengan mengirimkan data pribadi Anda pada kolom yang diperlukan di atas, PT Helios Informatika Nusantara dan afiliasinya mengumpulkan dan memproses informasi tersebut. Untuk informasi lebih lanjut tentang praktik privasi kami, silakan merujuk ke PT Helios Informatika Nusantara's
                    <a href="{{ url('/privacy-policy') }}" target="_blank" class="text-brand-blue font-semibold hover:underline">Kebijakan Privasi</a> dan
                    <a href="{{ url('/terms-conditions') }}" target="_blank" class="text-brand-blue font-semibold hover:underline">Syarat &amp; Ketentuan</a>.
                  @else
                    By submitting your personal data in the required fields above, PT Helios Informatika Nusantara and its affiliates collect and proceed with such information. To learn more about our privacy practices, please refer to PT Helios Informatika Nusantara's
                    <a href="{{ url('/privacy-policy') }}" target="_blank" class="text-brand-blue font-semibold hover:underline">Privacy Policy</a> and
                    <a href="{{ url('/terms-conditions') }}" target="_blank" class="text-brand-blue font-semibold hover:underline">Terms of Service</a>.
                  @endif
                </span>
              </label>
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
              <button type="submit" class="btn-primary w-full py-4 text-base font-bold rounded-xl shadow-lg shadow-blue-500/25 hover:shadow-xl hover:scale-[1.01] transition-all duration-200">
                {{ app()->getLocale() === 'id' ? 'Mulai Uji Coba Gratis' : 'Start Your Free Trial' }}
              </button>
            </div>

          </form>
        </div>

      </div>
    </section>

  
@endsection

@push('scripts')
@include('default::partials.whatsapp-otp-script')
<script>
let homeOtpManager = null;
document.addEventListener('DOMContentLoaded', function() {
  homeOtpManager = window.initWhatsAppOtp({
    phoneInputId: 'form-whatsapp',
    nameInputId: 'form-fullname',
    sendBtnId: 'btn-verify-otp',
    otpContainerId: 'home-wa-otp-box',
    otpInputId: 'home-otpdigit',
    confirmBtnId: 'home-btn-confirm-otp',
    resendBtnId: 'home-btn-resend-otp',
    timerSpanId: 'home-otp-timer',
    verifiedBadgeId: 'home-wa-verified-badge',
    msgContainerId: 'home-otp-msg',
    formContext: 'free-trial',
    locale: '{{ app()->getLocale() }}'
  });
});

function handleHomeFormSubmit(e) {
  e.preventDefault();
  const form = e.target;

  if (homeOtpManager && !homeOtpManager.isVerified()) {
    const errorMsg = '{{ app()->getLocale() === "id" ? "Silakan verifikasi nomor WhatsApp Anda terlebih dahulu." : "Please verify your WhatsApp number first." }}';
    homeOtpManager.showMessage(errorMsg, true);
    document.getElementById('form-whatsapp').focus();
    return;
  }

  const formData = new FormData(form);
  const btn = form.querySelector('button[type="submit"]');
  const oldText = btn.innerText;
  btn.innerText = 'Submitting...';
  btn.disabled = true;

  fetch('{{ url("/forms/free-trial/ajax") }}', {
    method: 'POST',
    body: formData,
    headers: {
      'X-Requested-With': 'XMLHttpRequest',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    }
  })
  .then(async res => {
    const data = await res.json();
    return { status: res.status, ok: res.ok, data };
  })
  .then(({ ok, data }) => {
    btn.innerText = oldText;
    btn.disabled = false;
    if (ok && data.success) {
      document.getElementById('home-form-success').classList.remove('hidden');
      form.reset();
      if (homeOtpManager) homeOtpManager.reset();

      // GTM & Google Ads Event Tracking (Parity with Elementor & GTM Container)
      window.dataLayer = window.dataLayer || [];
      window.dataLayer.push({
        'event': 'generate_lead_hms',
        'event_category': 'form',
        'event_label': 'HMS - Free Trial',
        'form_id': 'hms-contact-form',
        'form_name': 'HMS - Free Trial'
      });
      window.dataLayer.push({
        'event': 'generate_lead',
        'form_name': 'HMS - Free Trial'
      });
      window.dataLayer.push({
        'event': 'gtm.formSubmit',
        'form_id': 'hms-contact-form'
      });

      if (typeof gtag === 'function') {
        gtag('event', 'conversion', {
          'send_to': 'AW-824105668/3W6XCOqjtoIcEMS1-4gD'
        });
        gtag('event', 'conversion', {
          'send_to': 'AW-824105668/fX1XCNKY9KEDEMS1-4gD'
        });
      }

      window.dispatchEvent(new CustomEvent('submit_success', { detail: data }));

      window.scrollTo({ top: document.getElementById('home-form-success').offsetTop - 100, behavior: 'smooth' });
    } else {
      const msg = data.errors?.whatsapp || data.message || 'Please verify your information.';
      alert(msg);
      if (homeOtpManager && data.errors?.whatsapp) {
        homeOtpManager.showMessage(data.errors.whatsapp, true);
      }
    }
  })
  .catch(err => {
    btn.innerText = oldText;
    btn.disabled = false;
    alert('Terjadi kesalahan koneksi. Silakan coba beberapa saat lagi.');
  });
}

// Show Floating Referral Banner after 3 seconds (Elementor parity: page_load_delay: 3s)
    setTimeout(() => {
      const referralBanner = document.getElementById('referral-bottom-banner');
      if (referralBanner) {
        referralBanner.classList.remove('translate-y-full');
      }
    }, 3000);

    const closeReferralBtn = document.getElementById('close-referral-banner');
    if (closeReferralBtn) {
      closeReferralBtn.addEventListener('click', () => {
        const referralBanner = document.getElementById('referral-bottom-banner');
        if (referralBanner) {
          referralBanner.classList.add('translate-y-full');
        }
      });
    }
    document.addEventListener('DOMContentLoaded', () => {
      // Solutions Carousel Tab Switcher
      let currentSolIndex = 1;
      const totalSol = 7;
      const solSlides = document.querySelectorAll('.solution-slide');
      const solIndicator = document.getElementById('sol-indicator');
      const solPrevBtn = document.getElementById('sol-prev');
      const solNextBtn = document.getElementById('sol-next');

      function updateSolutionSlide(index) {
        solSlides.forEach(slide => {
          if (parseInt(slide.getAttribute('data-index')) === index) {
            slide.classList.remove('hidden');
          } else {
            slide.classList.add('hidden');
          }
        });
        if (solIndicator) {
          solIndicator.textContent = `${index} / ${totalSol}`;
        }
      }

      if (solPrevBtn && solNextBtn) {
        solPrevBtn.addEventListener('click', () => {
          currentSolIndex = currentSolIndex > 1 ? currentSolIndex - 1 : totalSol;
          updateSolutionSlide(currentSolIndex);
        });
        solNextBtn.addEventListener('click', () => {
          currentSolIndex = currentSolIndex < totalSol ? currentSolIndex + 1 : 1;
          updateSolutionSlide(currentSolIndex);
        });
      }

      // Testimonial Switcher
      const testi1 = document.getElementById('testi-1');
      const testi2 = document.getElementById('testi-2');
      const btnTesti1 = document.getElementById('btn-testi-1');
      const btnTesti2 = document.getElementById('btn-testi-2');

      if (btnTesti1 && btnTesti2) {
        btnTesti1.addEventListener('click', () => {
          testi1.classList.remove('hidden');
          testi2.classList.add('hidden');
          btnTesti1.classList.add('border-2', 'border-brand-blue', 'bg-blue-50/50');
          btnTesti1.classList.remove('border-gray-200');
          btnTesti2.classList.remove('border-2', 'border-brand-blue', 'bg-blue-50/50');
          btnTesti2.classList.add('border-gray-200');
        });

        btnTesti2.addEventListener('click', () => {
          testi2.classList.remove('hidden');
          testi1.classList.add('hidden');
          btnTesti2.classList.add('border-2', 'border-brand-blue', 'bg-blue-50/50');
          btnTesti2.classList.remove('border-gray-200');
          btnTesti1.classList.remove('border-2', 'border-brand-blue', 'bg-blue-50/50');
          btnTesti1.classList.add('border-gray-200');
        });
      }

      // Used Case Carousel Controller
      const caseSlider = document.getElementById('used-cases-slider');
      const casePrevBtn = document.getElementById('case-prev');
      const caseNextBtn = document.getElementById('case-next');
      const cardPrevBtns = document.querySelectorAll('.case-card-prev');
      const cardNextBtns = document.querySelectorAll('.case-card-next');

      function scrollCaseSlider(direction) {
        if (!caseSlider) return;
        const card = caseSlider.querySelector('div');
        const scrollAmount = card ? card.offsetWidth + 24 : 350;
        caseSlider.scrollBy({ left: direction * scrollAmount, behavior: 'smooth' });
      }

      if (casePrevBtn) casePrevBtn.addEventListener('click', () => scrollCaseSlider(-1));
      if (caseNextBtn) caseNextBtn.addEventListener('click', () => scrollCaseSlider(1));
      cardPrevBtns.forEach(btn => btn.addEventListener('click', () => scrollCaseSlider(-1)));
      cardNextBtns.forEach(btn => btn.addEventListener('click', () => scrollCaseSlider(1)));
    });
</script>

@endpush
