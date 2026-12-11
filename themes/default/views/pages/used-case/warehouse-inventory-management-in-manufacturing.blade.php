@extends('default::layouts.app')

@section('title', app()->getLocale() === 'id' ? 'Manajemen Inventaris Gudang Manufaktur - Helios Mobility Suite' : 'Warehouse Inventory Management in Manufacturing - Helios Mobility Suite')
@section('meta_description', app()->getLocale() === 'id' ? 'Inventaris Gudang Manufaktur: Kontrol pergerakan stok komponen dan finished goods secara akurat dan real-time.' : 'Warehouse Inventory Management in Manufacturing: Discover how Helios Mobility Suite addresses field challenges across Manufacture.')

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
        <a href="{{ localized_url('/used-case/manufacture') }}" data-slug="manufacture" class="subcase-chip text-xs px-3 py-1 rounded-lg transition-all whitespace-nowrap bg-gray-100 text-gray-700 hover:bg-gray-200 font-medium">
            {{ app()->getLocale() === 'id' ? 'Quality Control' : 'Quality Control' }}
          </a>
        <a href="{{ localized_url('/used-case/production-planning-in-manufacturing') }}" data-slug="production-planning-in-manufacturing" class="subcase-chip text-xs px-3 py-1 rounded-lg transition-all whitespace-nowrap bg-gray-100 text-gray-700 hover:bg-gray-200 font-medium">
            {{ app()->getLocale() === 'id' ? 'Perencanaan Produksi' : 'Production Planning' }}
          </a>
        <a href="{{ localized_url('/used-case/warehouse-inventory-management-in-manufacturing') }}" data-slug="warehouse-inventory-management-in-manufacturing" class="subcase-chip text-xs px-3 py-1 rounded-lg transition-all whitespace-nowrap bg-brand-blue text-white font-bold">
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
              {{ app()->getLocale() === 'id' ? 'Pengelolaan Inventaris Gudang di Industri Manufaktur' : 'Warehouse Inventory Management in Manufacturing' }}
            </h1>

            <div id="pagination-container">
              
            <div class="flex items-center gap-3 pt-4">
              <a href="{{ localized_url('/used-case/production-planning-in-manufacturing') }}" id="case-prev-btn" class="w-10 h-10 rounded-full border border-white/40 bg-white/20 hover:bg-white text-white hover:text-brand-dark flex items-center justify-center transition-all shadow-sm backdrop-blur-sm" aria-label="Previous used case">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 320 512"><path d="M34.52 239.03L228.87 44.69c9.37-9.37 24.57-9.37 33.94 0l22.67 22.67c9.36 9.36 9.37 24.52.04 33.9L131.49 256l154.02 154.75c9.34 9.38 9.32 24.54-.04 33.9l-22.67 22.67c-9.37 9.37-24.57 9.37-33.94 0L34.52 272.97c-9.37-9.37-9.37-24.57 0-33.94z"></path></svg>
              </a>
              <div class="flex items-baseline font-extrabold text-white px-2">
                <span id="case-curr-num" class="text-2xl text-white font-extrabold">3</span>
                <span class="text-white/60 text-lg mx-1">/</span>
                <span id="case-total-num" class="text-white/80 text-lg">6</span>
              </div>
              <a href="{{ localized_url('/used-case/production-monitoring-in-manufacturing') }}" id="case-next-btn" class="w-10 h-10 rounded-full border border-white/40 bg-white/20 hover:bg-white text-white hover:text-brand-dark flex items-center justify-center transition-all shadow-sm backdrop-blur-sm" aria-label="Next used case">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 320 512"><path d="M285.476 272.971L91.132 467.314c-9.373 9.373-24.569 9.373-33.941 0l-22.667-22.667c-9.357-9.357-9.375-24.522-.04-33.901L188.505 256 34.484 101.255c-9.335-9.379-9.317-24.544.04-33.901l22.667-22.667c9.373-9.373 24.569-9.373 33.941 0L285.475 239.03c9.373 9.372 9.373 24.568.001 33.941z"></path></svg>
              </a>
              <span id="case-counter-label" class="text-xs text-white/80 font-medium ml-2">({{ app()->getLocale() === 'id' ? 'Manufaktur 3 dari 6' : 'Manufacture 3 of 6' }})</span>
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
                {{ app()->getLocale() === 'id' ? 'Divisi Gudang' : 'Warehouse Operations' }}
              </h3>
            </div>

            <!-- Challenge Card -->
            <div class="bg-gradient-to-r from-[#5D94FF] to-[#2670FF] rounded-2xl p-6 sm:p-8 text-white shadow-2xl border border-white/20">
              <span class="text-xs uppercase font-extrabold tracking-wider text-blue-100">{{ app()->getLocale() === 'id' ? 'Tantangan' : 'Challenge' }}</span>
              <div id="used-case-challenge">
                @if(app()->getLocale() === 'id')
                  <p class="text-sm sm:text-base text-white/95 mt-3 leading-relaxed">Tim gudang mencatat pergerakan stok, memantau persediaan, dan memastikan material siap mendukung produksi. Sistem berbasis PC sering mengharuskan petugas meninggalkan area operasional untuk memperbarui data, sehingga pengecekan stok menjadi lebih lambat dan berisiko menghasilkan informasi yang terlambat atau tidak akurat.</p>
                  <p class="text-sm sm:text-base text-white/95 mt-3 leading-relaxed">Penggunaan perangkat yang tidak terstandar juga menyulitkan pengawasan aktivitas serta perlindungan data gudang. Perangkat seluler yang dikelola secara terpusat memungkinkan tim mencatat inventaris langsung dari area kerja tanpa mengurangi keamanan dan kontrol operasional.</p>
                @else
                  <p class="text-sm sm:text-base text-white/95 mt-3 leading-relaxed">Warehouse teams record stock movements, monitor inventory levels, and make sure materials are ready for production. PC-based systems often require employees to leave the warehouse floor before updating records, slowing down stock checks and increasing the risk of outdated or inaccurate information.</p>
                  <p class="text-sm sm:text-base text-white/95 mt-3 leading-relaxed">Unstandardized devices can also make warehouse activity harder to monitor and operational data more difficult to secure. Centrally managed mobile devices allow teams to record inventory wherever the work happens while maintaining security and control.</p>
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
                      <h4 class="font-bold text-gray-900 text-base mb-1">{{ app()->getLocale() === 'id' ? 'Perangkat Gudang Terstandar' : 'Standardize Warehouse Devices' }}</h4>
                      <p class="text-sm sm:text-base text-gray-600 leading-relaxed">{{ app()->getLocale() === 'id' ? 'Kelola perangkat gudang dari satu tempat untuk menjaga konsistensi konfigurasi, keamanan akses, dan kemudahan administrasi.' : 'Manage warehouse devices from one place to maintain consistent configurations, secure access, and simpler administration.' }}</p>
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
                      <h4 class="font-bold text-gray-900 text-base mb-1">{{ app()->getLocale() === 'id' ? 'Pencatatan Inventaris Secara Mobile' : 'Record Inventory on the Go' }}</h4>
                      <p class="text-sm sm:text-base text-gray-600 leading-relaxed">{{ app()->getLocale() === 'id' ? 'Distribusikan aplikasi gudang, formulir inventaris, dan dokumen operasional secara aman untuk memperbarui stok secara langsung.' : 'Securely deploy warehouse applications, inventory forms, and operational documents for real-time stock updates.' }}</p>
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
                      <h4 class="font-bold text-gray-900 text-base mb-1">{{ app()->getLocale() === 'id' ? 'Akses Operasional yang Aman' : 'Secure Operational Access' }}</h4>
                      <p class="text-sm sm:text-base text-gray-600 leading-relaxed">{{ app()->getLocale() === 'id' ? 'Lindungi perangkat melalui kebijakan keamanan terpusat, pembatasan aplikasi, dan penerapan password.' : 'Protect warehouse devices with centralized security policies, application restrictions, and password enforcement.' }}</p>
                    </div>
                  </div>
                </div>
              </details>
  

              <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm transition-all" >
                <summary class="flex items-center justify-between cursor-pointer list-none font-bold text-gray-900 text-base">
                  <h3 class="accordion-title font-bold text-gray-900 text-base inline m-0">Geofencing</h3>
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
                      <h4 class="font-bold text-gray-900 text-base mb-1">{{ app()->getLocale() === 'id' ? 'Perangkat Tetap di Area Kerja' : 'Keep Devices Within Approved Areas' }}</h4>
                      <p class="text-sm sm:text-base text-gray-600 leading-relaxed">{{ app()->getLocale() === 'id' ? 'Tentukan batas operasional dan terima peringatan saat perangkat keluar dari area gudang yang diizinkan.' : 'Set operating boundaries and receive alerts when devices leave designated warehouse areas.' }}</p>
                    </div>
                  </div>
                </div>
              </details>
  
        </div>

        <!-- Device Mockup Column -->
        <div class="lg:col-span-5 flex justify-center">
          <div class="relative max-w-xs sm:max-w-sm">
            <div class="absolute -inset-4 bg-gradient-to-tr from-brand-blue/20 to-indigo-500/10 rounded-full blur-2xl"></div>
            <img id="used-case-image" src="{{ asset('wp-content/uploads/2024/09/Group-1904-4-582x1024.webp') }}" alt="Warehouse Inventory Management in Manufacturing Device Screen Preview" class="relative w-full h-auto drop-shadow-2xl rounded-3xl" />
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
              <img src="{{ asset('wp-content/uploads/2024/09/Endpoint-management-features.png') }}" alt="Endpoint Management Icon" class="w-8 h-8 sm:w-10 sm:h-10 object-contain flex-shrink-0" loading="lazy" />
              <h3 class="text-base font-bold text-brand-blue tracking-tight">Endpoint Management</h3>
            </div>
            <div class="w-full md:w-7/12 md:pl-4">
              <p class="text-sm sm:text-base text-gray-600 leading-relaxed font-normal">{{ app()->getLocale() === 'id' ? 'Bantu tim IT mengatur, memantau, dan memelihara perangkat gudang dari satu tempat sesuai standar perusahaan.' : 'Help IT configure, monitor, and maintain warehouse devices from one place while enforcing company standards.' }}</p>
            </div>
          </div>
    

          <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-100 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-6 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-5 w-full md:w-5/12 md:border-r border-gray-200 md:pr-8">
              <img src="{{ asset('wp-content/uploads/2026/09/Apps-Content-Management.webp') }}" alt="Apps &amp; Content Management Icon" class="w-8 h-8 sm:w-10 sm:h-10 object-contain flex-shrink-0" loading="lazy" />
              <h3 class="text-base font-bold text-brand-blue tracking-tight">Apps &amp; Content Management</h3>
            </div>
            <div class="w-full md:w-7/12 md:pl-4">
              <p class="text-sm sm:text-base text-gray-600 leading-relaxed font-normal">{{ app()->getLocale() === 'id' ? 'Catat pergerakan inventaris dan lakukan pengecekan stok langsung dari perangkat seluler tanpa bergantung pada PC.' : 'Let warehouse teams record inventory movements and check stock directly from mobile devices without relying on PCs.' }}</p>
            </div>
          </div>
    

          <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-100 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-6 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-5 w-full md:w-5/12 md:border-r border-gray-200 md:pr-8">
              <img src="{{ asset('wp-content/uploads/2024/09/Group-1806-png.webp') }}" alt="Security &amp; Control Icon" class="w-8 h-8 sm:w-10 sm:h-10 object-contain flex-shrink-0" loading="lazy" />
              <h3 class="text-base font-bold text-brand-blue tracking-tight">Security &amp; Control</h3>
            </div>
            <div class="w-full md:w-7/12 md:pl-4">
              <p class="text-sm sm:text-base text-gray-600 leading-relaxed font-normal">{{ app()->getLocale() === 'id' ? 'Lindungi data inventaris dan cegah penggunaan perangkat oleh pihak yang tidak berwenang.' : 'Protect inventory data and prevent unauthorized device use through centrally enforced security policies.' }}</p>
            </div>
          </div>
    

          <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-100 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-6 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-5 w-full md:w-5/12 md:border-r border-gray-200 md:pr-8">
              <img src="{{ asset('wp-content/uploads/2024/09/Endpoint-management-features.png') }}" alt="Geofencing Icon" class="w-8 h-8 sm:w-10 sm:h-10 object-contain flex-shrink-0" loading="lazy" />
              <h3 class="text-base font-bold text-brand-blue tracking-tight">Geofencing</h3>
            </div>
            <div class="w-full md:w-7/12 md:pl-4">
              <p class="text-sm sm:text-base text-gray-600 leading-relaxed font-normal">{{ app()->getLocale() === 'id' ? 'Pastikan perangkat tetap berada di area kerja yang diizinkan untuk memperkuat pengawasan aset perusahaan.' : 'Keep devices within approved work areas and strengthen oversight of company assets.' }}</p>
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
