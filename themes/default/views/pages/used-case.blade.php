@extends('default::layouts.app')

@section('title', app()->getLocale() === 'id' ? 'Quality Control (QC) di Industri Manufaktur - Helios Mobility Suite' : 'Quality Control (QC) in Manufacturing - Helios Mobility Suite')
@section('meta_description', app()->getLocale() === 'id' ? 'Quality Control (QC) di Industri Manufaktur: Solusi Helios Mobility Suite untuk mengatasi tantangan operasional pabrik.' : 'Quality Control (QC) in Manufacturing: Discover how Helios Mobility Suite addresses field challenges across Manufacture.')

@section('content')


    <!-- ==================== INDUSTRY SWITCHER PILLS ==================== -->
    <section class="bg-gray-50/90 border-b border-gray-200/80 py-4 sticky top-20 z-30 backdrop-blur-md">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-start lg:justify-center gap-2 overflow-x-auto no-scrollbar pb-1" id="industry-tabs">
          <a href="{{ localized_url('/used-case/manufacture') }}" data-industry="manufacture" class="industry-tab-btn px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all whitespace-nowrap bg-brand-blue text-white shadow-sm">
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
          <a href="{{ localized_url('/used-case/education') }}" data-industry="education" class="industry-tab-btn px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all whitespace-nowrap bg-white text-gray-700 hover:bg-gray-100 border border-gray-200">
      {{ app()->getLocale() === 'id' ? 'Pendidikan' : 'Education' }}
    </a>
        </div>
        
      <div class="mt-4 pt-3 border-t border-gray-100 flex items-center gap-2 overflow-x-auto no-scrollbar">
        <span class="text-xs font-semibold text-gray-400 whitespace-nowrap">{{ app()->getLocale() === 'id' ? 'Sub-kasus:' : 'Sub-cases:' }}</span>
        <a href="{{ localized_url('/used-case/manufacture') }}" data-slug="manufacture" class="subcase-chip text-xs px-3 py-1 rounded-lg transition-all whitespace-nowrap bg-brand-blue text-white font-bold">
            {{ app()->getLocale() === 'id' ? 'Quality Control' : 'Quality Control' }}
          </a>
        <a href="{{ localized_url('/used-case/production-planning-in-manufacturing') }}" data-slug="production-planning-in-manufacturing" class="subcase-chip text-xs px-3 py-1 rounded-lg transition-all whitespace-nowrap bg-gray-100 text-gray-700 hover:bg-gray-200 font-medium">
            {{ app()->getLocale() === 'id' ? 'Perencanaan Produksi' : 'Production Planning' }}
          </a>
        <a href="{{ localized_url('/used-case/warehouse-inventory-management-in-manufacturing') }}" data-slug="warehouse-inventory-management-in-manufacturing" class="subcase-chip text-xs px-3 py-1 rounded-lg transition-all whitespace-nowrap bg-gray-100 text-gray-700 hover:bg-gray-200 font-medium">
            {{ app()->getLocale() === 'id' ? 'Manajemen Inventaris Gudang' : 'Warehouse Inventory Management' }}
          </a>
        <a href="{{ localized_url('/used-case/production-monitoring-in-manufacturing') }}" data-slug="production-monitoring-in-manufacturing" class="subcase-chip text-xs px-3 py-1 rounded-lg transition-all whitespace-nowrap bg-gray-100 text-gray-700 hover:bg-gray-200 font-medium">
            {{ app()->getLocale() === 'id' ? 'Pemantauan Produksi' : 'Production Monitoring' }}
          </a>
        <a href="{{ localized_url('/used-case/distribution-and-delivery-management-in-manufacturing') }}" data-slug="distribution-and-delivery-management-in-manufacturing" class="subcase-chip text-xs px-3 py-1 rounded-lg transition-all whitespace-nowrap bg-gray-100 text-gray-700 hover:bg-gray-200 font-medium">
            {{ app()->getLocale() === 'id' ? 'Manajemen Distribusi & Pengiriman' : 'Distribution and Delivery Management' }}
          </a>
        <a href="{{ localized_url('/used-case/inventory-recording-in-manufacturing-storerooms') }}" data-slug="inventory-recording-in-manufacturing-storerooms" class="subcase-chip text-xs px-3 py-1 rounded-lg transition-all whitespace-nowrap bg-gray-100 text-gray-700 hover:bg-gray-200 font-medium">
            {{ app()->getLocale() === 'id' ? 'Pencatatan Inventaris Gudang' : 'Inventory Recording in Manufacturing Storerooms' }}
          </a>
      </div>
    
      </div>
    </section>

    <!-- ==================== HERO OVERVIEW WITH AUTHENTIC BANNER ==================== -->
    <section class="relative bg-cover bg-center bg-no-repeat py-16 lg:py-24" style="background-image: url('{{ asset('wp-content/uploads/2024/09/manufacture-banner-jpg.webp') }}');">
      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
          
          <!-- Left: Title, Badge & Sub-Case Pagination -->
          <div class="lg:col-span-5 space-y-4">
            <div class="inline-block">
              <span class="inline-block px-5 py-1.5 rounded bg-white/30 text-white text-xs sm:text-sm font-bold tracking-wide backdrop-blur-md shadow-sm">
                {{ app()->getLocale() === 'id' ? 'Studi Kasus' : 'Used Case' }}
              </span>
            </div>
            
            <h1 id="used-case-title" class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight leading-tight drop-shadow-md">
              {{ app()->getLocale() === 'id' ? 'Quality Control (QC) di Industri Manufaktur' : 'Quality Control (QC) in Manufacturing' }}
            </h1>

            <div id="pagination-container">
              
            <div class="flex items-center gap-3 pt-4">
              <a href="{{ localized_url('/used-case/inventory-recording-in-manufacturing-storerooms') }}" id="case-prev-btn" class="w-10 h-10 rounded-full border border-white/40 bg-white/20 hover:bg-white text-white hover:text-brand-dark flex items-center justify-center transition-all shadow-sm backdrop-blur-sm" aria-label="Previous used case">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 320 512"><path d="M34.52 239.03L228.87 44.69c9.37-9.37 24.57-9.37 33.94 0l22.67 22.67c9.36 9.36 9.37 24.52.04 33.9L131.49 256l154.02 154.75c9.34 9.38 9.32 24.54-.04 33.9l-22.67 22.67c-9.37 9.37-24.57 9.37-33.94 0L34.52 272.97c-9.37-9.37-9.37-24.57 0-33.94z"></path></svg>
              </a>
              <div class="flex items-baseline font-extrabold text-white px-2">
                <span id="case-curr-num" class="text-2xl text-white font-extrabold">1</span>
                <span class="text-white/60 text-lg mx-1">/</span>
                <span id="case-total-num" class="text-white/80 text-lg">6</span>
              </div>
              <a href="{{ localized_url('/used-case/production-planning-in-manufacturing') }}" id="case-next-btn" class="w-10 h-10 rounded-full border border-white/40 bg-white/20 hover:bg-white text-white hover:text-brand-dark flex items-center justify-center transition-all shadow-sm backdrop-blur-sm" aria-label="Next used case">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 320 512"><path d="M285.476 272.971L91.132 467.314c-9.373 9.373-24.569 9.373-33.941 0l-22.667-22.667c-9.357-9.357-9.375-24.522-.04-33.901L188.505 256 34.484 101.255c-9.335-9.379-9.317-24.544.04-33.901l22.667-22.667c9.373-9.373 24.569-9.373 33.941 0L285.475 239.03c9.373 9.372 9.373 24.568.001 33.941z"></path></svg>
              </a>
              <span id="case-counter-label" class="text-xs text-white/80 font-medium ml-2">(Manufacture 1 of 6)</span>
            </div>
    
            </div>

            <p class="text-sm text-white/80 pt-2 max-w-md">
              {{ app()->getLocale() === 'id' ? 'Temukan bagaimana Helios Mobility Suite menjawab tantangan operasional dan lapangan di sektor Manufaktur.' : 'Explore how Helios Mobility Suite solves specialized field and operational challenges across Manufacture.' }}
            </p>
          </div>

          <!-- Right: Job Roles & Challenge Cards -->
          <div class="lg:col-span-7 space-y-6">
            
            <!-- Job Roles Card -->
            <div class="bg-gradient-to-r from-[#5D94FF] to-[#2670FF] rounded-2xl p-6 sm:p-8 text-white shadow-2xl border border-white/20">
              <span class="text-xs uppercase font-extrabold tracking-wider text-blue-100">{{ app()->getLocale() === 'id' ? 'Peran / Divisi' : 'Role / Department' }}</span>
              <h3 id="used-case-role" class="text-xl sm:text-2xl font-bold mt-2">
                {{ app()->getLocale() === 'id' ? 'Divisi Quality Control (QC)' : 'Quality Control (QC)' }}
              </h3>
            </div>

            <!-- Challenge Card -->
            <div class="bg-gradient-to-r from-[#5D94FF] to-[#2670FF] rounded-2xl p-6 sm:p-8 text-white shadow-2xl border border-white/20">
              <span class="text-xs uppercase font-extrabold tracking-wider text-blue-100">{{ app()->getLocale() === 'id' ? 'Tantangan' : 'Challenge' }}</span>
              <div id="used-case-challenge">
                @if(app()->getLocale() === 'id')
                  <p class="text-sm sm:text-base text-white/95 mt-3 leading-relaxed">Tim QC mengandalkan perangkat operasional untuk menjalankan inspeksi, mencatat hasil pemeriksaan, dan mengoordinasikan tindakan perbaikan di area produksi. Gangguan perangkat meski hanya sesaat dapat menunda inspeksi, memperlambat produksi, dan memengaruhi hasil secara keseluruhan.</p>
                  <p class="text-sm sm:text-base text-white/95 mt-3 leading-relaxed">Tim juga perlu melindungi data kualitas yang sensitif dan menyampaikan informasi penting dengan cepat. Tanpa pengelolaan terpusat, risiko kehilangan perangkat, akses tidak sah, dan keterlambatan komunikasi akan semakin sulit dikendalikan. Karena itu, tim QC membutuhkan perangkat yang aman, andal, dan selalu siap digunakan.</p>
                @else
                  <p class="text-sm sm:text-base text-white/95 mt-3 leading-relaxed">QC teams rely on operational devices to perform inspections, document findings, and coordinate corrective actions across the production floor. Even a brief device outage can delay inspections, slow production, and affect overall output. Teams also need to protect sensitive quality data and share critical updates quickly. Without centralized control, device loss, unauthorized access, and communication delays become harder to manage. QC teams need secure, reliable devices that stay ready for every shift.</p>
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
          
              <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm transition-all" open>
                <summary class="flex items-center justify-between cursor-pointer list-none font-bold text-gray-900 text-base">
                  <h3 class="accordion-title font-bold text-gray-900 text-base inline m-0">Endpoint Management</h3>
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
                      <h4 class="font-bold text-gray-900 text-base mb-1">{{ app()->getLocale() === 'id' ? 'Perangkat Selalu Siap' : 'Keep Devices Up and Running' }}</h4>
                      <p class="text-sm sm:text-base text-gray-600 leading-relaxed">{{ app()->getLocale() === 'id' ? 'Pantau status perangkat dan level baterai untuk meminimalkan downtime dan menjaga perangkat tetap siap digunakan.' : 'Monitor device status and battery levels to reduce downtime and keep devices ready for use.' }}</p>
                    </div>
                  </div>
                </div>
              </details>
  

              <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm transition-all" >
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
                      <h4 class="font-bold text-gray-900 text-base mb-1">{{ app()->getLocale() === 'id' ? 'Lokasi Perangkat Tetap Terpantau' : 'Track and Secure Devices' }}</h4>
                      <p class="text-sm sm:text-base text-gray-600 leading-relaxed">{{ app()->getLocale() === 'id' ? 'Lacak lokasi perangkat untuk mencegah kehilangan, pencurian, dan penyalahgunaan.' : 'Monitor device locations to prevent loss, theft, and misuse.' }}</p>
                    </div>
                  </div>
                </div>
              </details>
  

              <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm transition-all" >
                <summary class="flex items-center justify-between cursor-pointer list-none font-bold text-gray-900 text-base">
                  <h3 class="accordion-title font-bold text-gray-900 text-base inline m-0">Security &amp; Control</h3>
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
                      <h4 class="font-bold text-gray-900 text-base mb-1">{{ app()->getLocale() === 'id' ? 'Kebijakan Password yang Kuat' : 'Enforce Strong Password Policies' }}</h4>
                      <p class="text-sm sm:text-base text-gray-600 leading-relaxed">{{ app()->getLocale() === 'id' ? 'Terapkan kebijakan password untuk mencegah akses tidak sah ke data QC.' : 'Apply secure password policies to prevent unauthorized access to QC data.' }}</p>
                    </div>
                  </div>
                </div>
              </details>
  

              <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm transition-all" >
                <summary class="flex items-center justify-between cursor-pointer list-none font-bold text-gray-900 text-base">
                  <h3 class="accordion-title font-bold text-gray-900 text-base inline m-0">App Access Permissions</h3>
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
                      <h4 class="font-bold text-gray-900 text-base mb-1">{{ app()->getLocale() === 'id' ? 'Akses Kamera dan Mikrofon Terkontrol' : 'Control Camera and Microphone Access' }}</h4>
                      <p class="text-sm sm:text-base text-gray-600 leading-relaxed">{{ app()->getLocale() === 'id' ? 'Atur akses kamera dan mikrofon pada aplikasi komunikasi untuk melindungi informasi sensitif.' : 'Manage camera and microphone permissions in messaging apps to protect sensitive information.' }}</p>
                    </div>
                  </div>
                </div>
              </details>
  

              <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm transition-all" >
                <summary class="flex items-center justify-between cursor-pointer list-none font-bold text-gray-900 text-base">
                  <h3 class="accordion-title font-bold text-gray-900 text-base inline m-0">Apps &amp; Content Management</h3>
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
                      <h4 class="font-bold text-gray-900 text-base mb-1">{{ app()->getLocale() === 'id' ? 'Aplikasi Sesuai Kebutuhan QC' : 'Focus Devices on Essential Apps' }}</h4>
                      <p class="text-sm sm:text-base text-gray-600 leading-relaxed">{{ app()->getLocale() === 'id' ? 'Batasi penggunaan perangkat pada aplikasi yang telah disetujui untuk menjaga performa dan menyederhanakan pemeliharaan.' : 'Allow only approved applications to maintain device performance and simplify maintenance.' }}</p>
                    </div>
                  </div>
                </div>
              </details>
  

              <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm transition-all" >
                <summary class="flex items-center justify-between cursor-pointer list-none font-bold text-gray-900 text-base">
                  <h3 class="accordion-title font-bold text-gray-900 text-base inline m-0">Messaging</h3>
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
                      <h4 class="font-bold text-gray-900 text-base mb-1">{{ app()->getLocale() === 'id' ? 'Informasi Cepat Tersampaikan' : 'Keep QC Teams Informed' }}</h4>
                      <p class="text-sm sm:text-base text-gray-600 leading-relaxed">{{ app()->getLocale() === 'id' ? 'Kirim informasi penting secara cepat kepada seluruh tim QC.' : 'Send critical updates to the entire QC team quickly and effectively.' }}</p>
                    </div>
                  </div>
                </div>
              </details>
  
        </div>

        <!-- Device Mockup Column -->
        <div class="lg:col-span-5 flex justify-center">
          <div class="relative max-w-xs sm:max-w-sm">
            <div class="absolute -inset-4 bg-gradient-to-tr from-brand-blue/20 to-indigo-500/10 rounded-full blur-2xl"></div>
            <img id="used-case-image" src="{{ asset('wp-content/uploads/2024/09/Group-1904-2-582x1024.webp') }}" alt="Quality Control (QC) in Manufacturing Device Screen Preview" class="relative w-full h-auto drop-shadow-2xl rounded-3xl" />
          </div>
        </div>

      </div>
    </section>

    <!-- ==================== HOW THE SOLUTIONS HELP SECTION ==================== -->
    <section class="bg-gray-50/70 border-t border-b border-gray-200/80 py-16 lg:py-20">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10 text-center sm:text-left">
          <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-dark tracking-tight">{{ app()->getLocale() === 'id' ? 'Manfaat Solusi' : 'How the Solutions Help' }}</h2>
        </div>

        <div class="space-y-6">
          
          <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-100 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-6 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-5 w-full md:w-5/12 md:border-r border-gray-200 md:pr-8">
              <img src="{{ asset('wp-content/uploads/2024/09/Endpoint-management-features.png') }}" alt="Endpoint Management Icon" class="w-12 h-12 sm:w-14 sm:h-14 object-contain flex-shrink-0" loading="lazy" />
              <h3 class="text-xl sm:text-2xl font-bold text-brand-blue tracking-tight">Endpoint Management</h3>
            </div>
            <div class="w-full md:w-7/12 md:pl-4">
              <p class="text-base sm:text-lg text-gray-800 leading-relaxed font-normal">{{ app()->getLocale() === 'id' ? 'Jaga perangkat QC tetap siap digunakan melalui pemantauan status dan level baterai secara terpusat.' : 'Keep QC devices ready for use with centralized monitoring of device status and battery levels.' }}</p>
            </div>
          </div>
    

          <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-100 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-6 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-5 w-full md:w-5/12 md:border-r border-gray-200 md:pr-8">
              <img src="{{ asset('wp-content/uploads/2024/09/Group-1811.png') }}" alt="GPS Tracking Icon" class="w-12 h-12 sm:w-14 sm:h-14 object-contain flex-shrink-0" loading="lazy" />
              <h3 class="text-xl sm:text-2xl font-bold text-brand-blue tracking-tight">GPS Tracking</h3>
            </div>
            <div class="w-full md:w-7/12 md:pl-4">
              <p class="text-base sm:text-lg text-gray-800 leading-relaxed font-normal">{{ app()->getLocale() === 'id' ? 'Pantau lokasi perangkat untuk mengurangi risiko kehilangan, pencurian, dan penyalahgunaan.' : 'Track device locations and reduce the risk of loss, theft, and misuse.' }}</p>
            </div>
          </div>
    

          <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-100 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-6 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-5 w-full md:w-5/12 md:border-r border-gray-200 md:pr-8">
              <img src="{{ asset('wp-content/uploads/2024/09/Group-1806-png.webp') }}" alt="Security &amp; Control Icon" class="w-12 h-12 sm:w-14 sm:h-14 object-contain flex-shrink-0" loading="lazy" />
              <h3 class="text-xl sm:text-2xl font-bold text-brand-blue tracking-tight">Security &amp; Control</h3>
            </div>
            <div class="w-full md:w-7/12 md:pl-4">
              <p class="text-base sm:text-lg text-gray-800 leading-relaxed font-normal">{{ app()->getLocale() === 'id' ? 'Lindungi data QC melalui kebijakan keamanan yang diterapkan secara terpusat.' : 'Protect sensitive QC data with centrally enforced security policies.' }}</p>
            </div>
          </div>
    

          <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-100 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-6 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-5 w-full md:w-5/12 md:border-r border-gray-200 md:pr-8">
              <img src="{{ asset('wp-content/uploads/2024/09/Application-content-management.webp') }}" alt="App Access Permissions Icon" class="w-12 h-12 sm:w-14 sm:h-14 object-contain flex-shrink-0" loading="lazy" />
              <h3 class="text-xl sm:text-2xl font-bold text-brand-blue tracking-tight">App Access Permissions</h3>
            </div>
            <div class="w-full md:w-7/12 md:pl-4">
              <p class="text-base sm:text-lg text-gray-800 leading-relaxed font-normal">{{ app()->getLocale() === 'id' ? 'Cegah informasi sensitif terekspos melalui akses kamera atau mikrofon yang tidak diizinkan.' : 'Prevent sensitive information from being exposed through unauthorized camera or microphone access.' }}</p>
            </div>
          </div>
    

          <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-100 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-6 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-5 w-full md:w-5/12 md:border-r border-gray-200 md:pr-8">
              <img src="{{ asset('wp-content/uploads/2026/09/Apps-Content-Management.webp') }}" alt="Apps &amp; Content Management Icon" class="w-12 h-12 sm:w-14 sm:h-14 object-contain flex-shrink-0" loading="lazy" />
              <h3 class="text-xl sm:text-2xl font-bold text-brand-blue tracking-tight">Apps &amp; Content Management</h3>
            </div>
            <div class="w-full md:w-7/12 md:pl-4">
              <p class="text-base sm:text-lg text-gray-800 leading-relaxed font-normal">{{ app()->getLocale() === 'id' ? 'Sederhanakan pengelolaan aplikasi, jaga performa perangkat, dan kurangi kebutuhan pemeliharaan.' : 'Simplify application management, maintain device performance, and reduce maintenance needs.' }}</p>
            </div>
          </div>
    

          <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-100 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-6 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-5 w-full md:w-5/12 md:border-r border-gray-200 md:pr-8">
              <img src="{{ asset('wp-content/uploads/2026/09/Messaging.webp') }}" alt="Messaging Icon" class="w-12 h-12 sm:w-14 sm:h-14 object-contain flex-shrink-0" loading="lazy" />
              <h3 class="text-xl sm:text-2xl font-bold text-brand-blue tracking-tight">Messaging</h3>
            </div>
            <div class="w-full md:w-7/12 md:pl-4">
              <p class="text-base sm:text-lg text-gray-800 leading-relaxed font-normal">{{ app()->getLocale() === 'id' ? 'Pastikan informasi penting segera diterima tim QC untuk mempercepat koordinasi dan mengurangi kesalahan.' : 'Deliver critical updates quickly to improve coordination and reduce errors.' }}</p>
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
            <a href="{{ localized_url('/packages') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-6 sm:px-7 py-3.5 sm:py-4 rounded-full border-2 border-white/80 bg-white/10 backdrop-blur-md text-white font-bold text-sm hover:bg-white hover:text-brand-dark hover:scale-105 transition-all duration-200 shadow-md text-center">{{ app()->getLocale() === 'id' ? 'Lihat Pilihan Paket' : 'View Packages' }}</a>
          </div>
        </div>
      </div>
    </section>

  
@endsection

@push('scripts')

<script>
(function() {
      const params = new URLSearchParams(window.location.search);
      const ind = params.get('industry');
      const cCase = params.get('case');
      if (cCase) {
        window.location.replace('./' + cCase + '/');
      } else if (ind) {
        window.location.replace('./' + ind + '/');
      } else {
        window.location.replace('./manufacture/');
      }
    })();
</script>

@endpush
