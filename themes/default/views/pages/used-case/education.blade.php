@extends('default::layouts.app')

@section('title', app()->getLocale() === 'id' ? 'Monitoring Penjemputan Siswa - Helios Mobility Suite' : 'Student Pickup Monitoring - Helios Mobility Suite')
@section('meta_description', app()->getLocale() === 'id' ? 'Monitoring Penjemputan Siswa: Keamanan dan validasi penjemputan siswa di sekolah dengan solusi terintegrasi HMS.' : 'Student Pickup Monitoring: Discover how Helios Mobility Suite addresses field challenges across Education.')

@section('content')


    <!-- ==================== INDUSTRY SWITCHER PILLS ==================== -->
    <section class="bg-gray-50/90 border-b border-gray-200/80 py-4 sticky top-20 z-30 backdrop-blur-md">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-start lg:justify-center gap-2 overflow-x-auto no-scrollbar pb-1" id="industry-tabs">
          <a href="{{ localized_url('/used-case/manufacture') }}" data-industry="manufacture" class="industry-tab-btn px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all whitespace-nowrap bg-white text-gray-700 hover:bg-gray-100 border border-gray-200">
      {{ app()->getLocale() === 'id' ? 'Manufaktur' : 'Manufacture' }}
    </a>
          <a href="{{ localized_url('/used-case/multifinance') }}" data-industry="multifinance" class="industry-tab-btn px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all whitespace-nowrap bg-white text-gray-700 hover:bg-gray-100 border border-gray-200">
      {{ app()->getLocale() === 'id' ? 'Pembiayaan' : 'Multifinance' }}
    </a>
          <a href="{{ localized_url('/used-case/distribution') }}" data-industry="distribution" class="industry-tab-btn px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all whitespace-nowrap bg-white text-gray-700 hover:bg-gray-100 border border-gray-200">
      {{ app()->getLocale() === 'id' ? 'Distribusi' : 'Distribution' }}
    </a>
          <a href="{{ localized_url('/used-case/mining') }}" data-industry="mining" class="industry-tab-btn px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all whitespace-nowrap bg-white text-gray-700 hover:bg-gray-100 border border-gray-200">
      {{ app()->getLocale() === 'id' ? 'Pertambangan' : 'Mining' }}
    </a>
          <a href="{{ localized_url('/used-case/plantation') }}" data-industry="plantation" class="industry-tab-btn px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all whitespace-nowrap bg-white text-gray-700 hover:bg-gray-100 border border-gray-200">
      {{ app()->getLocale() === 'id' ? 'Perkebunan' : 'Plantation' }}
    </a>
          <a href="{{ localized_url('/used-case/fmcg') }}" data-industry="fmcg" class="industry-tab-btn px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all whitespace-nowrap bg-white text-gray-700 hover:bg-gray-100 border border-gray-200">
      FMCG
    </a>
          <a href="{{ localized_url('/used-case/retail') }}" data-industry="retail" class="industry-tab-btn px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all whitespace-nowrap bg-white text-gray-700 hover:bg-gray-100 border border-gray-200">
      {{ app()->getLocale() === 'id' ? 'Ritel' : 'Retail' }}
    </a>
          <a href="{{ localized_url('/used-case/education') }}" data-industry="education" class="industry-tab-btn px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all whitespace-nowrap bg-brand-blue text-white shadow-sm">
      {{ app()->getLocale() === 'id' ? 'Pendidikan' : 'Education' }}
    </a>
        </div>
        
      </div>
    </section>

    <!-- ==================== HERO OVERVIEW WITH AUTHENTIC BANNER ==================== -->
    <section class="relative bg-cover bg-center bg-no-repeat py-16 lg:py-24" style="background-image: url('{{ asset('wp-content/uploads/2026/09/Group-1884-1-1-3.webp') }}');">
      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
          
          <!-- Left: Title, Badge & Sub-Case Pagination -->
          <div class="lg:col-span-5 space-y-4">
            <div class="inline-block">
              <span class="inline-block px-5 py-1.5 rounded bg-white/30 text-white text-xs sm:text-sm font-bold tracking-wide backdrop-blur-md shadow-sm">
                Used Case
              </span>
            </div>
            
            <h1 id="used-case-title" class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight leading-tight drop-shadow-md">
              {{ app()->getLocale() === 'id' ? 'Pemantauan Antar-Jemput Siswa' : 'Student Pickup Monitoring' }}
            </h1>

            <div id="pagination-container">
              
            <div class="flex items-center gap-2 pt-4">
              <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold bg-white/20 text-white backdrop-blur-sm border border-white/30">
                1 / 1
              </span>
            </div>
    
            </div>

            <p class="text-sm text-white/80 pt-2 max-w-md">
              {{ app()->getLocale() === 'id' ? 'Pelajari bagaimana Helios Mobility Suite menjawab berbagai tantangan operasional dan lapangan di industri Pendidikan.' : 'Explore how Helios Mobility Suite solves specialized field and operational challenges across Education.' }}
            </p>
          </div>

          <!-- Right: Job Roles & Challenge Cards -->
          <div class="lg:col-span-7 space-y-6">
            
            <!-- Job Roles Card -->
            <div class="bg-gradient-to-r from-[#5D94FF] to-[#2670FF] rounded-2xl p-6 sm:p-8 text-white shadow-2xl border border-white/20">
              <span class="text-xs uppercase font-extrabold tracking-wider text-blue-100">{{ app()->getLocale() === 'id' ? 'Peran / Divisi' : 'Role / Department' }}</span>
              <h3 id="used-case-role" class="text-xl sm:text-2xl font-bold mt-2">
                {{ app()->getLocale() === 'id' ? 'Divisi Transportasi dan Operasional Sekolah' : 'School Transportation and Operations' }}
              </h3>
            </div>

            <!-- Challenge Card -->
            <div class="bg-gradient-to-r from-[#5D94FF] to-[#2670FF] rounded-2xl p-6 sm:p-8 text-white shadow-2xl border border-white/20">
              <span class="text-xs uppercase font-extrabold tracking-wider text-blue-100">{{ app()->getLocale() === 'id' ? 'Tantangan' : 'Challenge' }}</span>
              <div id="used-case-challenge">
                @if(app()->getLocale() === 'id')
                  <p class="text-sm sm:text-base text-white/95 mt-3 leading-relaxed">Sekolah membutuhkan visibilitas langsung terhadap lokasi kendaraan agar kegiatan antar-jemput siswa berjalan aman dan teratur. Tanpa pelacakan yang akurat, pihak sekolah akan kesulitan memantau perjalanan atau merespons dengan cepat ketika terjadi keterlambatan.</p>
                  <p class="text-sm sm:text-base text-white/95 mt-3 leading-relaxed">Keterbatasan informasi kendaraan juga dapat menimbulkan kekhawatiran bagi orang tua. Pemantauan lokasi dan kecepatan kendaraan membantu sekolah memperkuat kontrol, menjaga keselamatan siswa, dan meningkatkan kepercayaan orang tua.</p>
                @else
                  <p class="text-sm sm:text-base text-white/95 mt-3 leading-relaxed">Schools need a clear, real-time view of their vehicles throughout daily pickups and drop-offs. Without reliable location data, transportation teams may struggle to stay on schedule, manage delays, or respond quickly when plans change.</p>
                  <p class="text-sm sm:text-base text-white/95 mt-3 leading-relaxed">When updates are limited, parents are left wondering when their children will arrive. Real-time location and speed tracking give schools better control over transportation operations while helping keep students safe and parents informed.</p>
                @endif
              </div>
            </div>

          </div>

        </div>

      </div>
    </section>

    <!-- ==================== SOLUTIONS ACCORDIONS + DEVICE MOCKUP ==================== -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
      <div class="mb-10">
        <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-dark tracking-tight">{{ app()->getLocale() === 'id' ? 'Solusi' : 'Solutions' }}</h2>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        
        <!-- Accordions Column -->
        <div class="lg:col-span-7 space-y-4 hms-accordion-group" id="solutions-accordion-list">
          
              <!-- GPS Tracking -->
              <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm transition-all" open>
                <summary class="flex items-center justify-between cursor-pointer list-none font-bold text-gray-900 text-base">
                  <h3 class="accordion-title font-bold text-gray-900 text-base inline m-0">GPS Tracking</h3>
                  <span class="w-7 h-7 rounded-full bg-blue-50 text-brand-blue flex items-center justify-center group-open:rotate-180 transition-transform">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                  </span>
                </summary>
                <div class="mt-4 pt-4 border-t border-gray-100">
                  <div class="flex items-start gap-3">
                    <span class="w-5 h-5 rounded-full bg-blue-100 text-brand-blue flex items-center justify-center flex-shrink-0 mt-0.5">
                      <svg class="w-3 h-3 fill-current" viewBox="0 0 512 512"><path d="M173.898 439.404l-166.4-166.4c-9.997-9.997-9.997-26.206 0-36.204l36.203-36.204c9.997-9.998 26.207-9.998 36.204 0L192 312.69 432.095 72.596c9.997-9.997 26.207-9.997 36.204 0l36.203 36.204c9.997 9.997 9.997 26.206 0 36.204l-294.4 294.401c-9.998 9.997-26.207 9.997-36.204-.001z"></path></svg>
                    </span>
                    <div>
                      <h4 class="font-bold text-gray-900 text-base mb-1">{{ app()->getLocale() === 'id' ? 'Pantau Kendaraan Sekolah Secara Langsung' : 'Track School Vehicles in Real Time' }}</h4>
                      <p class="text-sm sm:text-base text-gray-600 leading-relaxed">{{ app()->getLocale() === 'id' ? 'Lacak lokasi kendaraan selama kegiatan antar-jemput siswa.' : 'Monitor vehicle locations throughout pickup and drop-off operations.' }}</p>
                    </div>
                  </div>
                </div>
              </details>
  
              <!-- Speed Tracker -->
              <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm transition-all" >
                <summary class="flex items-center justify-between cursor-pointer list-none font-bold text-gray-900 text-base">
                  <h3 class="accordion-title font-bold text-gray-900 text-base inline m-0">Speed Tracker</h3>
                  <span class="w-7 h-7 rounded-full bg-blue-50 text-brand-blue flex items-center justify-center group-open:rotate-180 transition-transform">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                  </span>
                </summary>
                <div class="mt-4 pt-4 border-t border-gray-100">
                  <div class="flex items-start gap-3">
                    <span class="w-5 h-5 rounded-full bg-blue-100 text-brand-blue flex items-center justify-center flex-shrink-0 mt-0.5">
                      <svg class="w-3 h-3 fill-current" viewBox="0 0 512 512"><path d="M173.898 439.404l-166.4-166.4c-9.997-9.997-9.997-26.206 0-36.204l36.203-36.204c9.997-9.998 26.207-9.998 36.204 0L192 312.69 432.095 72.596c9.997-9.997 26.207-9.997 36.204 0l36.203 36.204c9.997 9.997 9.997 26.206 0 36.204l-294.4 294.401c-9.998 9.997-26.207 9.997-36.204-.001z"></path></svg>
                    </span>
                    <div>
                      <h4 class="font-bold text-gray-900 text-base mb-1">{{ app()->getLocale() === 'id' ? 'Dorong Perjalanan yang Aman' : 'Encourage Safer Driving' }}</h4>
                      <p class="text-sm sm:text-base text-gray-600 leading-relaxed">{{ app()->getLocale() === 'id' ? 'Pantau kecepatan kendaraan untuk mendorong perilaku berkendara yang bertanggung jawab dan mengurangi risiko kecelakaan.' : 'Monitor vehicle speeds to promote responsible driving and reduce the risk of accidents.' }}</p>
                    </div>
                  </div>
                </div>
              </details>
  
        </div>

        <!-- Device Mockup Column -->
        <div class="lg:col-span-5 flex justify-center items-center">
          <div class="relative w-full max-w-xs sm:max-w-sm edu-mockup-wrapper">
            <div class="absolute -inset-4 bg-gradient-to-tr from-brand-blue/20 to-indigo-500/10 rounded-full blur-2xl"></div>
            <img id="used-case-image" src="{{ asset('wp-content/uploads/2026/09/Group-1904-13-582x1024.webp') }}" alt="Student Pickup Monitoring Device Screen Preview" class="relative w-full h-auto drop-shadow-2xl rounded-3xl mx-auto edu-mockup-img" />
          </div>
        </div>

        <style>
          @media (min-width: 1024px) {
            .edu-mockup-wrapper {
              max-width: 275px !important;
            }
            .edu-mockup-img {
              max-height: 485px !important;
              object-fit: contain;
            }
          }
        </style>

      </div>
    </section>

    <!-- ==================== HOW THE SOLUTIONS HELP SECTION ==================== -->
    <section class="bg-gray-50/70 border-t border-b border-gray-200/80 py-16 lg:py-20">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10 text-center sm:text-left">
          <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-dark tracking-tight">{{ app()->getLocale() === 'id' ? 'Manfaat Solusi' : 'How the Solutions Help' }}</h2>
        </div>

        <div class="space-y-6">
          
          <!-- GPS Tracking -->
          <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-100 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-6 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-5 w-full md:w-5/12 md:border-r border-gray-200 md:pr-8">
              <img src="{{ asset('wp-content/uploads/2024/09/Group-1811.png') }}" alt="GPS Tracking Icon" class="w-8 h-8 sm:w-10 sm:h-10 object-contain flex-shrink-0" loading="lazy" />
              <h3 class="text-base font-bold text-brand-blue tracking-tight">GPS Tracking</h3>
            </div>
            <div class="w-full md:w-7/12 md:pl-4">
              <p class="text-sm sm:text-base text-gray-600 leading-relaxed font-normal">{{ app()->getLocale() === 'id' ? 'Berikan pihak sekolah visibilitas akurat terhadap lokasi kendaraan dan bantu pemantauan kegiatan antar-jemput secara lebih efektif.' : 'Give administrators accurate visibility into vehicle locations and help them monitor pickup and drop-off activity more effectively.' }}</p>
            </div>
          </div>
    
          <!-- Speed Tracker -->
          <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-100 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-6 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-5 w-full md:w-5/12 md:border-r border-gray-200 md:pr-8">
              <img src="{{ asset('wp-content/uploads/2024/09/Group-1815.png') }}" alt="Speed Tracker Icon" class="w-8 h-8 sm:w-10 sm:h-10 object-contain flex-shrink-0" loading="lazy" />
              <h3 class="text-base font-bold text-brand-blue tracking-tight">Speed Tracker</h3>
            </div>
            <div class="w-full md:w-7/12 md:pl-4">
              <p class="text-sm sm:text-base text-gray-600 leading-relaxed font-normal">{{ app()->getLocale() === 'id' ? 'Identifikasi pelanggaran kecepatan, dorong perilaku berkendara yang aman, dan tingkatkan kepercayaan orang tua terhadap transportasi sekolah.' : 'Identify speeding incidents, encourage safer driving, and give parents greater confidence in school transportation.' }}</p>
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
              {{ app()->getLocale() === 'id' ? 'Kelola dan kendalikan seluruh perangkat mobile perusahaan Anda dengan solusi enterprise yang disesuaikan dengan kebutuhan bisnis.' : "Take control of your organization's mobile fleet with tailored enterprise solutions." }}
            </p>
          </div>
          <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-center lg:justify-end gap-3 sm:gap-4 flex-shrink-0 w-full sm:w-auto">
            <a href="{{ localized_url('/free-trial') }}" class="btn-white w-full sm:w-auto inline-flex items-center justify-center px-7 sm:px-8 py-3.5 sm:py-4 text-sm font-bold shadow-lg hover:shadow-2xl hover:scale-105 transition-all duration-200">
              {{ app()->getLocale() === 'id' ? 'Uji Coba Gratis' : 'Start Free Trial' }}
            </a>
            <a href="{{ localized_url('/packages') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-6 sm:px-7 py-3.5 sm:py-4 rounded-full border-2 border-white/80 bg-white/10 backdrop-blur-md text-white font-bold text-sm hover:bg-white hover:text-brand-dark hover:scale-105 transition-all duration-200 shadow-md text-center">
              {{ app()->getLocale() === 'id' ? 'Lihat Paket' : 'View Packages' }}
            </a>
          </div>
        </div>
      </div>
    </section>

  
@endsection
