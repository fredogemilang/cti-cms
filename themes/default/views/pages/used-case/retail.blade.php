@extends('default::layouts.app')

@section('title', app()->getLocale() === 'id' ? 'Kasir di Industri Ritel - Helios Mobility Suite' : 'Cashiers in Retail - Helios Mobility Suite')
@section('meta_description', app()->getLocale() === 'id' ? 'Kasir dan Point of Sale Ritel: Solusi Kiosk Mode dan pengamanan perangkat POS dari Helios Mobility Suite.' : 'Cashiers in Retail: Discover how Helios Mobility Suite addresses field challenges across Retail.')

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
          <a href="{{ localized_url('/used-case/retail') }}" data-industry="retail" class="industry-tab-btn px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all whitespace-nowrap bg-brand-blue text-white shadow-sm">
      {{ app()->getLocale() === 'id' ? 'Ritel' : 'Retail' }}
    </a>
          <a href="{{ localized_url('/used-case/education') }}" data-industry="education" class="industry-tab-btn px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all whitespace-nowrap bg-white text-gray-700 hover:bg-gray-100 border border-gray-200">
      {{ app()->getLocale() === 'id' ? 'Pendidikan' : 'Education' }}
    </a>
        </div>
        
      </div>
    </section>

    <!-- ==================== HERO OVERVIEW WITH AUTHENTIC BANNER ==================== -->
    <section class="relative bg-cover bg-center bg-no-repeat py-16 lg:py-24" style="background-image: url('{{ asset('wp-content/uploads/2024/09/Group-1884-1-1-4.webp') }}');">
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
              {{ app()->getLocale() === 'id' ? 'Kasir di Industri Ritel' : 'Cashiers in Retail' }}
            </h1>

            <div id="pagination-container">
              
            <div class="flex items-center gap-2 pt-4">
              <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold bg-white/20 text-white backdrop-blur-sm border border-white/30">
                1 / 1
              </span>
            </div>
    
            </div>

            <p class="text-sm text-white/80 pt-2 max-w-md">
              {{ app()->getLocale() === 'id' ? 'Pelajari bagaimana Helios Mobility Suite menjawab berbagai tantangan operasional dan lapangan di industri Ritel.' : 'Explore how Helios Mobility Suite solves specialized field and operational challenges across Retail.' }}
            </p>
          </div>

          <!-- Right: Job Roles & Challenge Cards -->
          <div class="lg:col-span-7 space-y-6">
            
            <!-- Job Roles Card -->
            <div class="bg-gradient-to-r from-[#5D94FF] to-[#2670FF] rounded-2xl p-6 sm:p-8 text-white shadow-2xl border border-white/20">
              <span class="text-xs uppercase font-extrabold tracking-wider text-blue-100">{{ app()->getLocale() === 'id' ? 'Peran / Divisi' : 'Role / Department' }}</span>
              <h3 id="used-case-role" class="text-xl sm:text-2xl font-bold mt-2">
                {{ app()->getLocale() === 'id' ? 'Divisi Operasional Kasir' : 'Cashier Operations' }}
              </h3>
            </div>

            <!-- Challenge Card -->
            <div class="bg-gradient-to-r from-[#5D94FF] to-[#2670FF] rounded-2xl p-6 sm:p-8 text-white shadow-2xl border border-white/20">
              <span class="text-xs uppercase font-extrabold tracking-wider text-blue-100">{{ app()->getLocale() === 'id' ? 'Tantangan' : 'Challenge' }}</span>
              <div id="used-case-challenge">
                @if(app()->getLocale() === 'id')
                  <p class="text-sm sm:text-base text-white/95 mt-3 leading-relaxed">Perangkat kasir berperan penting dalam menjaga transaksi tetap cepat, akurat, dan konsisten di setiap lokasi ritel. Pengelolaan menjadi lebih sulit ketika konfigurasi perangkat berbeda, aplikasi tanpa izin terpasang, atau karyawan dapat mengubah pengaturan.</p>
                  <p class="text-sm sm:text-base text-white/95 mt-3 leading-relaxed">Perusahaan ritel membutuhkan perangkat yang aman, terstandar, dan mencerminkan identitas perusahaan sekaligus tetap fokus pada aplikasi transaksi penting. Kontrol terpusat membantu melindungi informasi sensitif, mengurangi gangguan, dan menjaga operasional kasir tetap lancar.</p>
                @else
                  <p class="text-sm sm:text-base text-white/95 mt-3 leading-relaxed">Cashier devices play an important role in keeping transactions fast, accurate, and consistent across retail locations. Managing multiple devices becomes more difficult when settings vary, unauthorized applications are installed, or employees can make unapproved changes.</p>
                  <p class="text-sm sm:text-base text-white/95 mt-3 leading-relaxed">Retailers need secure, standardized devices that reflect the company’s brand and remain focused on essential checkout applications. Centralized controls help protect sensitive information, reduce distractions, and keep cashier operations running smoothly.</p>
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
          
              <!-- Endpoint Management -->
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
                      <h4 class="font-bold text-gray-900 text-base mb-1">{{ app()->getLocale() === 'id' ? 'Jaga Konsistensi Identitas Perusahaan' : 'Maintain a Consistent Brand' }}</h4>
                      <p class="text-sm sm:text-base text-gray-600 leading-relaxed">{{ app()->getLocale() === 'id' ? 'Terapkan wallpaper perusahaan agar setiap perangkat kasir menampilkan identitas yang sama dan profesional.' : 'Apply custom company wallpapers so every cashier device reflects the same professional identity.' }}</p>
                    </div>
                  </div>
                </div>
              </details>
  
              <!-- GPS Tracking -->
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
                      <h4 class="font-bold text-gray-900 text-base mb-1">{{ app()->getLocale() === 'id' ? 'Lindungi Perangkat Perusahaan' : 'Protect Company Devices' }}</h4>
                      <p class="text-sm sm:text-base text-gray-600 leading-relaxed">{{ app()->getLocale() === 'id' ? 'Lacak lokasi perangkat untuk mencegah kehilangan dan mempercepat pencarian saat perangkat hilang atau dicuri.' : 'Track device locations to prevent loss and support faster recovery when devices are lost or stolen.' }}</p>
                    </div>
                  </div>
                </div>
              </details>
  
              <!-- Security & Control -->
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
                      <h4 class="font-bold text-gray-900 text-base mb-1">{{ app()->getLocale() === 'id' ? 'Kunci Pengaturan Perangkat' : 'Lock Down Device Settings' }}</h4>
                      <p class="text-sm sm:text-base text-gray-600 leading-relaxed">{{ app()->getLocale() === 'id' ? 'Batasi akses ke pengaturan sistem dan cegah perubahan konfigurasi tanpa izin.' : 'Restrict access to system settings and prevent unauthorized configuration changes.' }}</p>
                    </div>
                  </div>
                </div>
              </details>
  
              <!-- Apps & Content Management -->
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
                      <h4 class="font-bold text-gray-900 text-base mb-1">{{ app()->getLocale() === 'id' ? 'Batasi pada Aplikasi yang Disetujui' : 'Limit Devices to Approved Apps' }}</h4>
                      <p class="text-sm sm:text-base text-gray-600 leading-relaxed">{{ app()->getLocale() === 'id' ? 'Pastikan perangkat hanya digunakan untuk kebutuhan kerja dengan memblokir aplikasi tanpa izin.' : 'Keep cashier devices focused on work by blocking unauthorized applications.' }}</p>
                    </div>
                  </div>
                </div>
              </details>
  
              <!-- Messaging -->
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
                      <h4 class="font-bold text-gray-900 text-base mb-1">{{ app()->getLocale() === 'id' ? 'Tim Kasir Tetap Terinformasi' : 'Keep Cashier Teams Informed' }}</h4>
                      <p class="text-sm sm:text-base text-gray-600 leading-relaxed">{{ app()->getLocale() === 'id' ? 'Kirim pengumuman dan informasi operasional secara langsung ke seluruh lokasi ritel.' : 'Send announcements and operational updates instantly across retail locations.' }}</p>
                    </div>
                  </div>
                </div>
              </details>
  
              <!-- Kiosk Mode -->
              <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm transition-all" >
                <summary class="flex items-center justify-between cursor-pointer list-none font-bold text-gray-900 text-base">
                  <h3 class="accordion-title font-bold text-gray-900 text-base inline m-0">Kiosk Mode</h3>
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
                      <h4 class="font-bold text-gray-900 text-base mb-1">{{ app()->getLocale() === 'id' ? 'Fokus pada Proses Transaksi' : 'Keep Checkout Focused' }}</h4>
                      <p class="text-sm sm:text-base text-gray-600 leading-relaxed">{{ app()->getLocale() === 'id' ? 'Kunci perangkat pada aplikasi ritel penting untuk mengurangi gangguan dan kesalahan operasional.' : 'Lock devices to essential retail applications to reduce distractions and operational errors.' }}</p>
                    </div>
                  </div>
                </div>
              </details>
  
        </div>

        <!-- Device Mockup Column -->
        <div class="lg:col-span-5 flex justify-center">
          <div class="relative max-w-xs sm:max-w-sm">
            <div class="absolute -inset-4 bg-gradient-to-tr from-brand-blue/20 to-indigo-500/10 rounded-full blur-2xl"></div>
            <img id="used-case-image" src="{{ asset('wp-content/uploads/2024/09/Group-1904-14-582x1024.webp') }}" alt="Cashiers in Retail Device Screen Preview" class="relative w-full h-auto drop-shadow-2xl rounded-3xl" />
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
              <p class="text-sm sm:text-base text-gray-600 leading-relaxed font-normal">{{ app()->getLocale() === 'id' ? 'Jaga konsistensi identitas perusahaan dan tampilan profesional pada seluruh perangkat kasir.' : 'Maintain consistent branding and a professional appearance across cashier devices at every location.' }}</p>
            </div>
          </div>
    

          <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-100 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-6 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-5 w-full md:w-5/12 md:border-r border-gray-200 md:pr-8">
              <img src="{{ asset('wp-content/uploads/2024/09/Group-1811.png') }}" alt="GPS Tracking Icon" class="w-8 h-8 sm:w-10 sm:h-10 object-contain flex-shrink-0" loading="lazy" />
              <h3 class="text-base font-bold text-brand-blue tracking-tight">GPS Tracking</h3>
            </div>
            <div class="w-full md:w-7/12 md:pl-4">
              <p class="text-sm sm:text-base text-gray-600 leading-relaxed font-normal">{{ app()->getLocale() === 'id' ? 'Pantau lokasi perangkat, kurangi risiko kehilangan, dan dukung proses pencarian yang lebih cepat.' : 'Monitor device locations, reduce the risk of loss, and support faster recovery.' }}</p>
            </div>
          </div>
    

          <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-100 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-6 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-5 w-full md:w-5/12 md:border-r border-gray-200 md:pr-8">
              <img src="{{ asset('wp-content/uploads/2024/09/Group-1806-png.webp') }}" alt="Security &amp; Control Icon" class="w-8 h-8 sm:w-10 sm:h-10 object-contain flex-shrink-0" loading="lazy" />
              <h3 class="text-base font-bold text-brand-blue tracking-tight">Security &amp; Control</h3>
            </div>
            <div class="w-full md:w-7/12 md:pl-4">
              <p class="text-sm sm:text-base text-gray-600 leading-relaxed font-normal">{{ app()->getLocale() === 'id' ? 'Cegah perubahan tanpa izin dan lindungi informasi pelanggan melalui kebijakan keamanan terpusat.' : 'Prevent unauthorized changes and protect sensitive customer information through centralized policies.' }}</p>
            </div>
          </div>
    

          <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-100 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-6 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-5 w-full md:w-5/12 md:border-r border-gray-200 md:pr-8">
              <img src="{{ asset('wp-content/uploads/2026/09/Apps-Content-Management.webp') }}" alt="Apps &amp; Content Management Icon" class="w-8 h-8 sm:w-10 sm:h-10 object-contain flex-shrink-0" loading="lazy" />
              <h3 class="text-base font-bold text-brand-blue tracking-tight">Apps &amp; Content Management</h3>
            </div>
            <div class="w-full md:w-7/12 md:pl-4">
              <p class="text-sm sm:text-base text-gray-600 leading-relaxed font-normal">{{ app()->getLocale() === 'id' ? 'Kurangi gangguan dan tingkatkan produktivitas dengan membatasi perangkat pada aplikasi bisnis yang disetujui.' : 'Reduce distractions and improve productivity by limiting devices to approved business applications.' }}</p>
            </div>
          </div>
    

          <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-100 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-6 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-5 w-full md:w-5/12 md:border-r border-gray-200 md:pr-8">
              <img src="{{ asset('wp-content/uploads/2026/09/Messaging.webp') }}" alt="Messaging Icon" class="w-8 h-8 sm:w-10 sm:h-10 object-contain flex-shrink-0" loading="lazy" />
              <h3 class="text-base font-bold text-brand-blue tracking-tight">Messaging</h3>
            </div>
            <div class="w-full md:w-7/12 md:pl-4">
              <p class="text-sm sm:text-base text-gray-600 leading-relaxed font-normal">{{ app()->getLocale() === 'id' ? 'Pastikan tim kasir selalu menerima informasi terbaru dan perkuat koordinasi antar lokasi.' : 'Keep cashier teams updated throughout daily operations and improve coordination across locations.' }}</p>
            </div>
          </div>
    

          <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-100 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-6 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-5 w-full md:w-5/12 md:border-r border-gray-200 md:pr-8">
              <img src="{{ asset('wp-content/uploads/2024/09/Group-1802.png') }}" alt="Kiosk Mode Icon" class="w-8 h-8 sm:w-10 sm:h-10 object-contain flex-shrink-0" loading="lazy" />
              <h3 class="text-base font-bold text-brand-blue tracking-tight">Kiosk Mode</h3>
            </div>
            <div class="w-full md:w-7/12 md:pl-4">
              <p class="text-sm sm:text-base text-gray-600 leading-relaxed font-normal">{{ app()->getLocale() === 'id' ? 'Percepat dan jaga konsistensi proses transaksi dengan membatasi perangkat pada aplikasi ritel penting.' : 'Improve checkout speed and consistency by keeping devices locked to essential retail applications.' }}</p>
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
