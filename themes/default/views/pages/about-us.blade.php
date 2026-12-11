@extends('default::layouts.app')

@section('title', app()->getLocale() === 'id' ? 'Tentang Kami - Helios Mobility Suite' : 'About Us - Helios Mobility Suite')
@section('meta_description', app()->getLocale() === 'id' ? 'Helios Mobility Suite (HMS) hadir dengan misi mentransformasi pengelolaan perangkat mobile perusahaan (MDM) dan solusi mobilitas operasional.' : 'Helios Mobility Suite (HMS) was created with a clear mission: to transform how enterprises approach Mobile Device Management (MDM) and mobility solutions.')

@section('content')


    <!-- ==================== HERO SECTION ==================== -->
    <section class="relative overflow-hidden bg-cover bg-center bg-no-repeat pt-14 pb-12 lg:pt-20 lg:pb-16 text-center" style="background-image: url('{{ asset('wp-content/uploads/2024/09/Group-1896-1-jpg.webp') }}');">
      <div class="max-w-4xl mx-auto px-4 sm:px-6">
        <h1 class="text-4xl sm:text-5xl font-extrabold text-white tracking-tight mb-4">
          {{ app()->getLocale() === 'id' ? 'Tentang Kami' : 'About Us' }}
        </h1>
        <p class="text-base sm:text-lg text-blue-100 max-w-xl mx-auto">
          {{ app()->getLocale() === 'id' ? 'Memahami dan Mengatasi Berbagai Tantangan Manajemen Perangkat Mobile Anda' : 'Understanding and Solving Your Mobile Device Management Challenges' }}
        </p>
      </div>
    </section>

    <!-- ==================== ABOUT HMS CONTENT & VIDEO ==================== -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
        
        <!-- Left Text -->
        <div class="lg:col-span-7 space-y-6">
          <div class="inline-block">
            <span class="hms-badge">{{ app()->getLocale() === 'id' ? 'Mengenal HMS' : 'Discover HMS' }}</span>
          </div>

          <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-dark leading-snug">
            {{ app()->getLocale() === 'id' ? 'Tentang Helios Mobility Suite' : 'About Helios Mobility Suite' }}
          </h2>

          <div class="space-y-4 text-sm sm:text-base text-gray-600 leading-relaxed font-normal">
            @if(app()->getLocale() === 'id')
              <p>
                Helios Mobility Suite (HMS) membantu perusahaan mengelola perangkat mobile dan melindungi data perusahaan dengan lebih mudah. Melalui satu platform terpusat, HMS menyatukan pengelolaan perangkat, aplikasi, dan kebijakan keamanan untuk membantu tim IT bekerja lebih efisien serta mendukung karyawan yang bekerja di lapangan.
              </p>
              <p>
                HMS mencakup seluruh proses pengelolaan perangkat, mulai dari pengaturan awal dan pengelolaan sehari-hari hingga penerapan kebijakan keamanan. HMS juga terintegrasi dengan aplikasi mobile yang sudah digunakan perusahaan, sehingga keamanan tetap terjaga tanpa mengurangi fleksibilitas dan produktivitas operasional.
              </p>
            @else
              <p>
                Helios Mobility Suite (HMS) gives businesses a simpler way to manage mobile devices and protect company data. Its centralized platform brings device management, application control, and security policies together, helping IT teams work more efficiently and support employees in the field.
              </p>
              <p>
                HMS covers the entire device lifecycle, from initial setup and daily management to security enforcement. It also integrates with existing mobile applications, allowing businesses to maintain security while keeping operations flexible and productive.
              </p>
            @endif
          </div>
        </div>

        <!-- Right Video Thumbnail with Lightbox Trigger -->
        <div class="lg:col-span-5">
          <div class="relative group rounded-3xl overflow-hidden shadow-2xl border-4 border-white bg-gray-100 aspect-video lg:aspect-[4/3] cursor-pointer" data-video-url="https://www.youtube.com/embed/SnAk4u7LkGM?autoplay=1">
            <img src="{{ asset('wp-content/uploads/2024/09/Group-1843-jpg.webp') }}" alt="About HMS Video Preview" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
            <div class="absolute inset-0 bg-black/20 group-hover:bg-black/30 transition-colors flex items-center justify-center">
              <div class="w-16 h-16 rounded-full bg-brand-blue text-white flex items-center justify-center shadow-xl group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6 fill-current ml-1" viewBox="0 0 448 512"><path d="M424.4 214.7L72.4 6.6C43.8-10.3 0 6.1 0 47.9V464c0 37.5 40.7 60.1 72.4 41.3l352-208c31.4-18.5 31.5-64.1 0-82.6z"/></svg>
              </div>
            </div>
          </div>
        </div>

      </div>
    </section>

    <!-- ==================== BOTTOM CTA BANNER ==================== -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
      <div class="relative overflow-hidden rounded-3xl bg-cover bg-center bg-no-repeat shadow-2xl transition-all duration-300" style="background-image: url('{{ asset('wp-content/uploads/2024/09/home_wanita_bg-jpg.webp') }}');">
        <!-- High-contrast gradient overlay to guarantee razor-sharp text and elegant photo blend -->
        <div class="absolute inset-0 bg-gradient-to-r from-[#1748a6]/30 via-transparent to-transparent pointer-events-none"></div>

        <div class="relative z-10 p-6 sm:p-10 lg:p-16 flex flex-col lg:flex-row items-center justify-between gap-6 sm:gap-8">
          <div class="space-y-3 text-center lg:text-left max-w-2xl">
            <span class="hms-badge-white inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider">
              Helios Mobility Suite
            </span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white tracking-tight leading-tight">
              {{ app()->getLocale() === 'id' ? 'Rasakan Kemudahan Helios Mobility Suite Sekarang!' : 'Experience Helios Mobility Suite Today' }}
            </h2>
            <p class="text-sm sm:text-base text-blue-100/90 font-normal leading-relaxed max-w-xl">
              {{ app()->getLocale() === 'id' ? 'Kelola dan kendalikan seluruh perangkat mobile perusahaan Anda dengan solusi enterprise yang disesuaikan dengan kebutuhan bisnis.' : 'Take control of your organization\'s mobile fleet with tailored enterprise solutions.' }}
            </p>
          </div>
          <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-center lg:justify-end gap-3 sm:gap-4 flex-shrink-0 w-full sm:w-auto">
            <a href="{{ localized_url('/free-trial') }}" class="btn-white w-full sm:w-auto inline-flex items-center justify-center px-7 sm:px-8 py-3.5 sm:py-4 text-sm font-bold shadow-lg hover:shadow-2xl hover:scale-105 transition-all duration-200">
              {{ app()->getLocale() === 'id' ? 'Uji Coba Gratis' : 'Start Free Trial' }}
            </a>
            <a href="{{ localized_url('/packages') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-6 sm:px-7 py-3.5 sm:py-4 rounded-full border-2 border-white/80 bg-white/10 backdrop-blur-md text-white font-bold text-sm hover:bg-white hover:text-brand-dark hover:scale-105 transition-all duration-200 shadow-md text-center">
              {{ app()->getLocale() === 'id' ? 'Lihat Pilihan Paket' : 'View Packages' }}
            </a>
          </div>
        </div>
      </div>
    </section>

  
@endsection
