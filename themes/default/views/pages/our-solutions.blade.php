@extends('default::layouts.app')

@section('title', app()->getLocale() === 'id' ? 'Solusi Kami - Helios Mobility Suite' : 'Our Solutions - Helios Mobility Suite')
@section('meta_description', app()->getLocale() === 'id' ? 'Temukan solusi lengkap Mobile Device Management (MDM): Endpoint Management, Kontrol Aplikasi & Konten, GPS Tracking, Kiosk Mode, dan optimasi operasional perusahaan.' : 'Discover comprehensive Mobile Device Management solutions. Our platform offers Endpoint Management, Application & Content Management, GPS Tracking, Kiosk mode, and more. Streamline your operations and optimize device performance.')

@section('content')


    <!-- ==================== HERO SECTION WITH DYNAMIC TITLE ==================== -->
    <section class="relative overflow-hidden bg-cover bg-center bg-no-repeat pt-14 pb-12 lg:pt-20 lg:pb-16 text-center" style="background-image: url('{{ asset('wp-content/uploads/2024/09/Group-1896-1-jpg.webp') }}');">
      <div class="max-w-4xl mx-auto px-4 sm:px-6">
        
        <div class="inline-block mb-4">
          <span class="hms-badge-white">{{ app()->getLocale() === 'id' ? 'Solusi Kami' : 'Our Solutions' }}</span>
        </div>

        <!-- Dynamic Title & Subtitle Containers -->
        <div id="sol-header-endpoint" class="sol-header-panel">
          <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight mb-4">Endpoint Management</h1>
          <p class="text-base sm:text-lg text-blue-100 max-w-2xl mx-auto leading-relaxed">{{ app()->getLocale() === 'id' ? 'Kelola semua perangkat perusahaan melalui satu dashboard untuk memudahkan pengelolaan dan menjaga keamanan.' : 'Manage all corporate devices from one central dashboard to simplify device management and maintain consistent security policies.' }}</p>
        </div>

        <div id="sol-header-application" class="sol-header-panel hidden">
          <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight mb-4">Application & Content Management</h2>
          <p class="text-base sm:text-lg text-blue-100 max-w-2xl mx-auto leading-relaxed">{{ app()->getLocale() === 'id' ? 'Kelola dan distribusikan aplikasi serta konten dengan mudah sesuai kebutuhan bisnis.' : 'Easily manage and distribute apps and content to meet your business needs.' }}</p>
        </div>

        <div id="sol-header-gps" class="sol-header-panel hidden">
          <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight mb-4">GPS Tracking</h2>
          <p class="text-base sm:text-lg text-blue-100 max-w-2xl mx-auto leading-relaxed">{{ app()->getLocale() === 'id' ? 'Lacak perangkat mobile secara real-time untuk meningkatkan efisiensi operasional dan keamanan.' : 'Track mobile devices in real time to improve operational efficiency and security.' }}</p>
        </div>

        <div id="sol-header-kiosk" class="sol-header-panel hidden">
          <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight mb-4">Kiosk Mode</h2>
          <p class="text-base sm:text-lg text-blue-100 max-w-2xl mx-auto leading-relaxed">{{ app()->getLocale() === 'id' ? 'Batasi penggunaan perangkat pada aplikasi tertentu untuk meningkatkan fokus dan produktivitas.' : 'Restrict devices to specific apps to improve focus and productivity.' }}</p>
        </div>

        <div id="sol-header-messaging" class="sol-header-panel hidden">
          <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight mb-4">Messaging</h2>
          <p class="text-base sm:text-lg text-blue-100 max-w-2xl mx-auto leading-relaxed">{{ app()->getLocale() === 'id' ? 'Permudah komunikasi melalui berbagi file, pesan siaran, dan notifikasi real-time.' : 'Centralize communication with file sharing, broadcast messages, and real-time alerts.' }}</p>
        </div>

        <div id="sol-header-security" class="sol-header-panel hidden">
          <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight mb-4">Security & Control</h2>
          <p class="text-base sm:text-lg text-blue-100 max-w-2xl mx-auto leading-relaxed">{{ app()->getLocale() === 'id' ? 'Lindungi data sensitif dan cegah akses yang tidak sah melalui fitur keamanan perangkat.' : 'Protect sensitive data and prevent unauthorized access.' }}</p>
        </div>

        <div id="sol-header-speedtracker" class="sol-header-panel hidden">
          <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight mb-4">Speed Tracker</h2>
          <p class="text-base sm:text-lg text-blue-100 max-w-2xl mx-auto leading-relaxed">{{ app()->getLocale() === 'id' ? 'Pantau kecepatan kendaraan secara real-time untuk mendorong kebiasaan berkendara yang lebih aman, mengurangi risiko operasional, dan menjaga armada tetap berjalan secara efisien.' : 'Monitor vehicle speed in real time to encourage safer driving, reduce operational risks, and keep your fleet running efficiently.' }}</p>
        </div>
      </div>
    </section>

    <!-- ==================== SOLUTIONS TABS NAVIGATION ==================== -->
    <section class="sticky top-20 z-30 bg-white/95 backdrop-blur-md border-y border-gray-100 py-3.5 shadow-sm">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-3 py-1 text-center mx-auto">
          <button data-tab="endpoint" class="sol-tab-btn px-4 sm:px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200 bg-brand-blue text-white shadow-sm cursor-pointer">
            Endpoint Management
          </button>
          <button data-tab="application" class="sol-tab-btn px-4 sm:px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200 bg-gray-100 text-gray-700 hover:bg-gray-200 cursor-pointer">
            Application & Content
          </button>
          <button data-tab="gps" class="sol-tab-btn px-4 sm:px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200 bg-gray-100 text-gray-700 hover:bg-gray-200 cursor-pointer">
            GPS Tracking
          </button>
          <button data-tab="kiosk" class="sol-tab-btn px-4 sm:px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200 bg-gray-100 text-gray-700 hover:bg-gray-200 cursor-pointer">
            Kiosk Mode
          </button>
          <button data-tab="messaging" class="sol-tab-btn px-4 sm:px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200 bg-gray-100 text-gray-700 hover:bg-gray-200 cursor-pointer">
            Messaging
          </button>
          <button data-tab="security" class="sol-tab-btn px-4 sm:px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200 bg-gray-100 text-gray-700 hover:bg-gray-200 cursor-pointer">
            Security & Control
          </button>
          <button data-tab="speedtracker" class="sol-tab-btn px-4 sm:px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200 bg-gray-100 text-gray-700 hover:bg-gray-200 cursor-pointer">
            Speed Tracker
          </button>
        </div>
      </div>
    </section>

    <!-- ==================== TABS CONTENT PANELS ==================== -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">

      <!-- ==================== TAB 1: ENDPOINT ==================== -->
      <div id="sol-panel-endpoint" class="sol-content-panel space-y-12">
        <!-- Video Loop Player -->
        <div class="max-w-4xl mx-auto flex items-center justify-center bg-transparent">
          <video class="w-full h-auto max-h-[520px] object-contain rounded-2xl mx-auto bg-transparent" autoplay loop muted playsinline controlsList="nodownload">
            <source src="{{ asset('wp-content/uploads/2024/10/Endpoint-management.mp4') }}" type="video/mp4" />
          </video>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start pt-6">
          <div class="lg:col-span-5 space-y-6">
            <span class="hms-badge">{{ app()->getLocale() === 'id' ? 'Fitur' : 'Features' }}</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-dark leading-snug">{{ app()->getLocale() === 'id' ? 'Pantau Semua Perangkat dari Satu Dasbor' : 'Monitor All Devices from a Single Dashboard' }}</h2>
            <p class="text-sm sm:text-base text-brand-gray leading-relaxed">{{ app()->getLocale() === 'id' ? 'Pantau semua perangkat perusahaan melalui satu dashboard dengan pengelolaan otomatis.' : 'Simplify device management with centralized control and automation, giving IT administrators clear visibility into all managed devices.' }}</p>
            <div class="pt-4">
              <img src="{{ asset('wp-content/uploads/2024/09/endpoint-management-1-1.png') }}" alt="Endpoint Management" class="w-full max-w-md rounded-2xl shadow-lg border border-gray-100" />
            </div>
          </div>

          <div class="lg:col-span-7 hms-accordion-group space-y-4">
            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all" open>
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2024/09/Centralized-Management-Console.png') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Manajemen Perangkat Terpusat' : 'Centralized Device Management' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Kelola semua perangkat dari satu dashboard.' : 'Manage all devices from one dashboard for greater visibility and control.' }}</p>
            </details>

            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all">
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2024/09/Policy-Enforcement.png') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Penerapan Kebijakan' : 'Policy Enforcement' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Terapkan kebijakan keamanan secara konsisten untuk melindungi data perusahaan.' : 'Apply consistent security policies across devices to maintain compliance and protect corporate data.' }}</p>
            </details>

            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all">
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2024/09/Group-1802.png') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Manajemen Aplikasi' : 'Application Management' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Kelola aplikasi dan pastikan hanya aplikasi yang disetujui dapat digunakan pada perangkat perusahaan.' : 'Distribute and manage applications while ensuring only approved apps run on corporate devices.' }}</p>
            </details>

            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all">
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2024/09/Group-1803.png') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Manajemen Keamanan' : 'Security Management' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Kunci perangkat atau hapus data dari jarak jauh jika perangkat hilang atau dicuri.' : 'Protect sensitive data with remote device locking and data wiping for lost or stolen devices.' }}</p>
            </details>

            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all">
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2024/09/Group-1804.png') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Pelacakan & Pelaporan Aset' : 'Asset Tracking & Reporting' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Pantau perangkat terdaftar dan buat laporan berisi nomor seri, level baterai, kapasitas memori, dan status penyimpanan.' : 'Track registered devices in real time and generate reports on serial numbers (SN), battery levels, memory capacity, and storage status.' }}</p>
            </details>

            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all">
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2024/09/Group-1805.png') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Grup Pengguna & Izin yang Disesuaikan' : 'Customizable User Groups & Permissions' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Kelompokkan pengguna dan atur hak akses sesuai peran masing-masing.' : 'Organize users by role, permissions, and other criteria. Customize access levels and settings to meet operational needs.' }}</p>
            </details>

            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all">
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2025/12/phone-call-4-1.webp') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Kontak HMS' : 'HMS Contact' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Kirim daftar kontak perusahaan langsung ke perangkat karyawan melalui dashboard.' : 'Push corporate contact directories to employee devices through the dashboard for easy access to essential internal contacts.' }}</p>
            </details>
          </div>
        </div>
      </div>

      <!-- ==================== TAB 2: APPLICATION ==================== -->
      <div id="sol-panel-application" class="sol-content-panel hidden space-y-12">
        <div class="max-w-4xl mx-auto flex items-center justify-center bg-transparent">
          <video class="w-full h-auto max-h-[520px] object-contain rounded-2xl mx-auto bg-transparent" autoplay loop muted playsinline controlsList="nodownload">
            <source src="{{ asset('wp-content/uploads/2024/10/Application-content-management-new.mp4') }}" type="video/mp4" />
          </video>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start pt-6">
          <div class="lg:col-span-5 space-y-6">
            <span class="hms-badge">{{ app()->getLocale() === 'id' ? 'Fitur' : 'Features' }}</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-dark leading-snug">{{ app()->getLocale() === 'id' ? 'Pembaruan & Instalasi Aplikasi Otomatis' : 'Automated App Updates & Installations' }}</h2>
            <p class="text-sm sm:text-base text-brand-gray leading-relaxed">{{ app()->getLocale() === 'id' ? 'Otomatiskan instalasi dan pembaruan aplikasi di perangkat mobile dengan tetap mempertahankan kendali administrator.' : 'Simplify app deployment across mobile devices with automated installation and updates, while maintaining administrative control.' }}</p>
            <div class="pt-4">
              <img src="{{ asset('wp-content/uploads/2024/09/content-managemenr-1.png') }}" alt="Application Management" class="w-full max-w-md rounded-2xl shadow-lg border border-gray-100" />
            </div>
          </div>

          <div class="lg:col-span-7 hms-accordion-group space-y-4">
            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all" open>
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2024/09/Group-1816.png') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Corporate App Store' : 'Corporate App Store' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Sediakan toko aplikasi khusus perusahaan agar karyawan dapat menginstal aplikasi kerja yang disetujui tim IT.' : 'Provide access to a company-managed app store where employees can install work apps approved by IT administrators.' }}</p>
            </details>

            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all">
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2024/09/Group-1817.png') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Application Whitelist & Blacklist' : 'Application Whitelist & Blacklist' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Izinkan aplikasi yang disetujui dan blokir aplikasi yang tidak diizinkan untuk menjaga keamanan perangkat.' : 'Allow approved apps and block unauthorized ones to maintain a secure mobile environment.' }}</p>
            </details>

            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all">
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2024/09/Group-1818.png') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Aplikasi Internal (In-House Apps)' : 'In-House Apps' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Distribusikan dan kelola aplikasi internal perusahaan agar mudah diakses melalui perangkat kerja.' : 'Deploy and manage internal company apps on corporate devices so employees can easily access the tools they need.' }}</p>
            </details>

            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all">
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2024/09/Group-1819.png') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Instalasi Otomatis (Silent Installation)' : 'Silent Installation' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Instal aplikasi dari jarak jauh tanpa tindakan pengguna dan cegah penghapusan aplikasi oleh pengguna.' : 'Install work apps remotely without user interaction. Prevent users from removing installed apps to maintain administrative control and policy compliance.' }}</p>
            </details>

            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all">
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2024/09/Group-1820.png') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Buat Aplikasi Web (Web Apps)' : 'Create Web Apps' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Tambahkan pintasan aplikasi web ke layar utama perangkat agar sumber daya berbasis browser mudah diakses.' : 'Create web app shortcuts on device home screens for quick access to browser-based resources.' }}</p>
            </details>

            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all">
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2024/09/Group-1821.png') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Kontrol Akses URL' : 'URL Access Control' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Batasi akses ke situs web tertentu pada perangkat perusahaan untuk mengurangi gangguan dan risiko keamanan.' : 'Restrict access to specific websites on corporate devices to reduce distractions and help mitigate security risks.' }}</p>
            </details>
          </div>
        </div>
      </div>

      <!-- ==================== TAB 3: GPS TRACKING ==================== -->
      <div id="sol-panel-gps" class="sol-content-panel hidden space-y-12">
        <div class="max-w-4xl mx-auto flex items-center justify-center bg-transparent">
          <video class="w-full h-auto max-h-[520px] object-contain rounded-2xl mx-auto bg-transparent" autoplay loop muted playsinline controlsList="nodownload">
            <source src="{{ asset('wp-content/uploads/2024/10/GPS-tracking.mp4') }}" type="video/mp4" />
          </video>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start pt-6">
          <div class="lg:col-span-5 space-y-6">
            <span class="hms-badge">{{ app()->getLocale() === 'id' ? 'Fitur' : 'Features' }}</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-dark leading-snug">{{ app()->getLocale() === 'id' ? 'Tingkatkan Efisiensi dengan GPS Tracking' : 'Improve Efficiency with GPS Tracking' }}</h2>
            <p class="text-sm sm:text-base text-brand-gray leading-relaxed">{{ app()->getLocale() === 'id' ? 'Pantau lokasi perangkat secara real-time untuk mendukung pengelolaan tim dan operasional lapangan.' : 'Gain real-time visibility into device locations to support workforce monitoring and more efficient field operations.' }}</p>
            <div class="pt-4">
              <img src="{{ asset('wp-content/uploads/2024/09/gps-tracking-1.png') }}" alt="GPS Tracking" class="w-full max-w-md rounded-2xl shadow-lg border border-gray-100" />
            </div>
          </div>

          <div class="lg:col-span-7 hms-accordion-group space-y-4">
            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all" open>
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2024/09/Group-1811.png') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Pelacakan Lokasi' : 'Location Tracking' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Lacak lokasi perangkat untuk memantau aset mobile dan mendukung penempatan tim di lapangan.' : 'Track device locations to monitor mobile assets and support workforce deployment.' }}</p>
            </details>

            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all">
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2024/09/Group-1812.png') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Pelacakan Lokasi Real-Time' : 'Real-Time Location Tracking' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Pantau lokasi perangkat secara real-time untuk mendukung pengambilan keputusan yang lebih cepat.' : 'Monitor device locations in real time to support faster decisions and responsive workforce management.' }}</p>
            </details>

            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all">
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2024/09/Group-1813.png') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Riwayat Data Lokasi' : 'Location Data History' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Tinjau riwayat lokasi untuk menganalisis pergerakan perangkat dan efisiensi operasional. Ekspor data lokasi sesuai periode yang dibutuhkan.' : 'Review historical location data to analyze movement patterns and operational efficiency. Export location records for selected periods as needed.' }}</p>
            </details>

            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all">
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2024/09/Group-1814.png') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Geofencing' : 'Geofencing' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Tetapkan batas area virtual dan terima notifikasi saat perangkat masuk atau keluar dari area tersebut. Administrator juga dapat memblokir atau membatasi fungsi perangkat di area yang tidak diizinkan.' : 'Set virtual boundaries and receive alerts when devices enter or leave designated areas. Administrators can also block or restrict device functions in unauthorized zones.' }}</p>
            </details>
          </div>
        </div>
      </div>

      <!-- ==================== TAB 4: KIOSK MODE ==================== -->
      <div id="sol-panel-kiosk" class="sol-content-panel hidden space-y-12">
        <div class="max-w-4xl mx-auto flex items-center justify-center bg-transparent">
          <video class="w-full h-auto max-h-[520px] object-contain rounded-2xl mx-auto bg-transparent" autoplay loop muted playsinline controlsList="nodownload">
            <source src="{{ asset('wp-content/uploads/2024/10/Kiosk-mode-new.mp4') }}" type="video/mp4" />
          </video>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start pt-6">
          <div class="lg:col-span-5 space-y-6">
            <span class="hms-badge">{{ app()->getLocale() === 'id' ? 'Fitur' : 'Features' }}</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-dark leading-snug">{{ app()->getLocale() === 'id' ? 'Tingkatkan Keamanan dan Pengalaman Pengguna dengan Kiosk Mode' : 'Enhance Security and User Experience with Kiosk Mode' }}</h2>
            <p class="text-sm sm:text-base text-brand-gray leading-relaxed">{{ app()->getLocale() === 'id' ? 'Ubah perangkat Android menjadi perangkat khusus untuk kebutuhan bisnis, seperti sistem POS, hiburan di pesawat atau kendaraan, dan kios layanan mandiri.' : 'Turn Android devices into dedicated workstations for POS systems, in-flight or in-car entertainment, and self-service kiosks.' }}</p>
            <div class="pt-4">
              <img src="{{ asset('wp-content/uploads/2024/09/kiosk-mode-1-png.webp') }}" alt="Kiosk Mode" class="w-full max-w-md rounded-2xl shadow-lg border border-gray-100" />
            </div>
          </div>

          <div class="lg:col-span-7 hms-accordion-group space-y-4">
            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all" open>
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2024/09/Group-1822-png.webp') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Single-App Kiosk Mode' : 'Single-App Kiosk Mode' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Batasi perangkat agar hanya menjalankan satu aplikasi untuk mengurangi gangguan dan membantu pengguna tetap fokus.' : 'Display a single selected app on the device to provide a focused interface and minimize distractions.' }}</p>
            </details>

            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all">
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2024/09/Group-1823.png') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Multi-App Kiosk Mode' : 'Multi-App Kiosk Mode' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Izinkan penggunaan beberapa aplikasi yang telah disetujui melalui antarmuka yang terkontrol dan mudah digunakan.' : 'Allow access to multiple approved apps through a controlled, easy-to-navigate interface.' }}</p>
            </details>

            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all">
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2024/09/Group-1824-png.webp') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Kunci Perubahan Pengaturan' : 'Disable Setting Changes' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Cegah pengguna mengubah pengaturan perangkat. Hanya administrator IT yang dapat mengubah konfigurasi.' : 'Prevent users from changing device settings. Only IT administrators can modify configurations to maintain consistency and control.' }}</p>
            </details>
          </div>
        </div>
      </div>

      <!-- ==================== TAB 5: MESSAGING ==================== -->
      <div id="sol-panel-messaging" class="sol-content-panel hidden space-y-12">
        <div class="max-w-4xl mx-auto flex items-center justify-center bg-transparent">
          <video class="w-full h-auto max-h-[520px] object-contain rounded-2xl mx-auto bg-transparent" autoplay loop muted playsinline controlsList="nodownload">
            <source src="{{ asset('wp-content/uploads/2024/10/Message.mp4') }}" type="video/mp4" />
          </video>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start pt-6">
          <div class="lg:col-span-5 space-y-6">
            <span class="hms-badge">{{ app()->getLocale() === 'id' ? 'Fitur' : 'Features' }}</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-dark leading-snug">{{ app()->getLocale() === 'id' ? 'Bagikan Informasi dan Pembaruan dengan Mudah' : 'Share Important Updates and Information' }}</h2>
            <p class="text-sm sm:text-base text-brand-gray leading-relaxed">{{ app()->getLocale() === 'id' ? 'Kirim informasi dan pengumuman ke perangkat perusahaan yang dikelola agar karyawan tetap mendapatkan informasi terbaru.' : 'Distribute announcements and updates to managed devices to keep employees informed.' }}</p>
            <div class="pt-4">
              <img src="{{ asset('wp-content/uploads/2024/09/message-notification-1-png.webp') }}" alt="Messaging" class="w-full max-w-md rounded-2xl shadow-lg border border-gray-100" />
            </div>
          </div>

          <div class="lg:col-span-7 hms-accordion-group space-y-4">
            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all" open>
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2024/09/broadcast-message-png.webp') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Pesan Siaran (Broadcast Messages)' : 'Broadcast Messages' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Kirim teks, gambar, video, atau tautan ke seluruh perangkat perusahaan yang dikelola hanya dengan satu klik.' : 'Send text, images, videos, or links to all managed corporate devices with one click.' }}</p>
            </details>

            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all">
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2025/12/Messaging.webp') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'HMS Chat' : 'HMS Chat' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Dukung komunikasi pribadi dan grup menggunakan nomor seri perangkat tanpa memerlukan nomor telepon.' : 'Enable one-to-one and group chats using device serial numbers instead of phone numbers, keeping work conversations within the company environment.' }}</p>
            </details>
          </div>
        </div>
      </div>

      <!-- ==================== TAB 6: SECURITY & CONTROL ==================== -->
      <div id="sol-panel-security" class="sol-content-panel hidden space-y-12">
        <div class="max-w-4xl mx-auto flex items-center justify-center bg-transparent">
          <video class="w-full h-auto max-h-[520px] object-contain rounded-2xl mx-auto bg-transparent" autoplay loop muted playsinline controlsList="nodownload">
            <source src="{{ asset('wp-content/uploads/2024/10/Security-and-control.mp4') }}" type="video/mp4" />
          </video>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start pt-6">
          <div class="lg:col-span-5 space-y-6">
            <span class="hms-badge">{{ app()->getLocale() === 'id' ? 'Fitur' : 'Features' }}</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-dark leading-snug">{{ app()->getLocale() === 'id' ? 'Lindungi Data dan Perangkat' : 'Protect Data and Devices' }}</h2>
            <p class="text-sm sm:text-base text-brand-gray leading-relaxed">{{ app()->getLocale() === 'id' ? 'Bantu mencegah kebocoran data dengan memblokir akses aplikasi saat perangkat tidak terlindungi atau terputus dari sistem pengelolaan.' : 'Block app access when devices are unprotected or disconnected from the management system to help prevent data leakage.' }}</p>
            <div class="pt-4">
              <img src="{{ asset('wp-content/uploads/2024/09/security-and-control-1-png.webp') }}" alt="Security & Control" class="w-full max-w-md rounded-2xl shadow-lg border border-gray-100" />
            </div>
          </div>

          <div class="lg:col-span-7 hms-accordion-group space-y-4">
            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all" open>
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2024/09/Group-1806-png.webp') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Manajemen Kata Sandi' : 'Password Management' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Terapkan kebijakan kata sandi serta ubah atau atur ulang kata sandi perangkat dari jarak jauh.' : 'Enforce password policies and remotely change or reset device passwords.' }}</p>
            </details>

            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all">
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2024/09/Group-1807-png.webp') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Izin Akses Aplikasi' : 'Application Access Permissions' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Atur izin aplikasi untuk melindungi data sensitif.' : 'Manage app permissions to protect sensitive data.' }}</p>
            </details>

            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all">
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2024/09/Group-1808-png.webp') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Koneksi Otomatis Wi-Fi (Manajemen SSID)' : 'Auto-Connect Wi-Fi (SSID Management)' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Atur jaringan Wi-Fi agar perangkat terhubung secara otomatis ke jaringan yang telah ditentukan.' : 'Configure Wi-Fi networks through the dashboard for automatic device connection.' }}</p>
            </details>

            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all">
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2024/09/Group-1809-png.webp') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Nonaktifkan Mode Pengembang' : 'Disable Developer Mode' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Batasi akses ke Developer Mode untuk mencegah perubahan yang tidak diizinkan dan mengurangi risiko keamanan.' : 'Restrict Developer Mode to prevent unauthorized changes and reduce security risks.' }}</p>
            </details>

            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all">
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2024/09/Group-1810-png.webp') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Dukungan Perangkat Jarak Jauh (Remote Support)' : 'Remote Device Support' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Atasi masalah perangkat dari jarak jauh untuk mengurangi waktu henti operasional.' : 'Remotely troubleshoot devices to minimize downtime.' }}</p>
            </details>

            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all">
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2026/09/mobile-1.webp') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Anti-Pencurian (Anti-Theft)' : 'Anti-Theft' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Kendalikan perangkat yang hilang atau dicuri dari jarak jauh. Ambil gambar, video, dan audio yang dilengkapi informasi waktu untuk membantu pelacakan dan investigasi.' : 'Remotely control lost or stolen devices and capture timestamped images, videos, and audio to support tracking and investigation.' }}</p>
            </details>
          </div>
        </div>
      </div>

      <!-- ==================== TAB 7: SPEED TRACKER ==================== -->
      <div id="sol-panel-speedtracker" class="sol-content-panel hidden space-y-12">
        <div class="max-w-4xl mx-auto flex items-center justify-center bg-transparent">
          <video class="w-full h-auto max-h-[520px] object-contain rounded-2xl mx-auto bg-transparent" autoplay loop muted playsinline controlsList="nodownload">
            <source src="{{ asset('wp-content/uploads/2026/09/Small-Speed-Tracker-Looping-video.mp4') }}" type="video/mp4" />
          </video>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start pt-6">
          <div class="lg:col-span-5 space-y-6">
            <span class="hms-badge">{{ app()->getLocale() === 'id' ? 'Fitur' : 'Features' }}</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-dark leading-snug">{{ app()->getLocale() === 'id' ? 'Tingkatkan Keselamatan Armada dengan Pemantauan Kecepatan Real-Time' : 'Smarter Speed Monitoring for Safer Fleet Operations' }}</h2>
            <p class="text-sm sm:text-base text-brand-gray leading-relaxed">
              @if(app()->getLocale() === 'id')
                Speed Tracker merupakan fitur Helios Mobility Suite yang membantu perusahaan memantau kecepatan kendaraan secara real-time, identifikasi pelanggaran batas kecepatan, serta memperoleh visibilitas yang lebih baik terhadap perilaku berkendara melalui satu dashboard terpusat.<br><br>Lewat insight yang mudah dipahami, perusahaan dapat mendorong budaya berkendara yang lebih aman, meningkatkan kinerja armada, dan mengurangi risiko operasional.
              @else
                Speed Tracker is a feature of Helios Mobility Suite that helps organizations monitor vehicle speed in real time, identify speeding incidents, and gain better visibility into driving behavior from a single dashboard.<br><br>With actionable insights, businesses can promote safer driving, improve fleet performance, and reduce operational risks.
              @endif
            </p>
            <div class="pt-4">
              <img src="{{ asset('wp-content/uploads/2026/09/Frame-35211.webp') }}" alt="Speed Tracker" class="w-full max-w-md rounded-2xl shadow-lg border border-gray-100" />
            </div>
          </div>

          <div class="lg:col-span-7 hms-accordion-group space-y-4">
            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all" open>
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2026/09/sharp.webp') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Pemantauan Kecepatan Real-Time' : 'Real-Time Speed Monitoring' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Pantau kecepatan kendaraan secara real-time dan identifikasi pengemudi yang melebihi batas kecepatan dengan lebih cepat.' : 'Monitor vehicle speed as it happens and quickly identify drivers who exceed predefined speed limits.' }}</p>
            </details>

            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all">
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2026/09/driving.webp') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Insight Perilaku Berkendara' : 'Driving Insights' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Lihat riwayat kecepatan dan pola berkendara untuk memahami perilaku pengemudi serta mendukung evaluasi dan peningkatan kinerja armada.' : 'View speed history and driving trends to better understand driver behavior and support fleet performance improvements.' }}</p>
            </details>

            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all">
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2026/09/alert.webp') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Notifikasi Pelanggaran Kecepatan' : 'Speed Violation Alerts' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Kirim notifikasi kepada pengemudi saat terjadi pelanggaran batas kecepatan agar mereka dapat menyesuaikan cara berkendara. Setiap pelanggaran juga tercatat secara otomatis untuk kebutuhan monitoring dan pelaporan.' : 'Notify drivers immediately when they exceed speed limits, helping them correct their driving behavior. Every violation is automatically recorded for monitoring and reporting.' }}</p>
            </details>

            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all">
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2026/09/analysis.webp') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Analisis Perilaku Berkendara' : 'Driving Behavior Analysis' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Identifikasi pola berkendara yang berpotensi meningkatkan risiko operasional sekaligus mendorong kebiasaan berkendara yang lebih aman di seluruh armada.' : 'Identify driving patterns that may increase operational risks and encourage safer driving habits across your fleet.' }}</p>
            </details>

            <details class="hms-accordion group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm open:border-brand-blue transition-all">
              <summary class="flex items-center justify-between cursor-pointer list-none font-semibold text-gray-900 group-hover:text-brand-blue">
                <div class="flex items-center gap-3">
                  <img src="{{ asset('wp-content/uploads/2026/09/monitor.webp') }}" alt="" class="w-7 h-7 object-contain" />
                  <h3 class="font-semibold text-gray-900 group-hover:text-brand-blue inline m-0">{{ app()->getLocale() === 'id' ? 'Kurangi Risiko Kecelakaan di Jalan' : 'Reduce Operational Risks' }}</h3>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </summary>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ app()->getLocale() === 'id' ? 'Gunakan pemantauan kecepatan secara berkelanjutan untuk meningkatkan kesadaran pengemudi, mendukung operasional yang lebih aman, dan membantu kurangi risiko kecelakaan di jalan.' : 'Use continuous speed monitoring to improve driver awareness, support safer operations, and help reduce the risk of road accidents.' }}</p>
            </details>
          </div>
        </div>
      </div>

    </div>

    <!-- ==================== BOTTOM CTA BANNER ==================== -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
      <div class="relative overflow-hidden rounded-3xl bg-cover bg-center bg-no-repeat p-8 sm:p-12 text-white shadow-2xl" style="background-image: url('{{ asset('wp-content/uploads/2024/09/home_wanita_bg-jpg.webp') }}');">
        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
          <div class="space-y-2 text-center md:text-left">
            <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">{{ app()->getLocale() === 'id' ? 'Siap Mentransformasi Operasional Mobilitas Anda?' : 'Ready to Transform Your Mobility Operations?' }}</h2>
            <p class="text-sm sm:text-base text-blue-100 max-w-xl">{{ app()->getLocale() === 'id' ? 'Mulai dengan uji coba gratis atau konsultasikan langsung dengan konsultan manajemen perangkat seluler kami.' : 'Get started with a free trial or speak directly with our mobile device management consultants.' }}</p>
          </div>
          <div class="flex flex-wrap items-center gap-4 flex-shrink-0">
            <a href="{{ localized_url('/free-trial') }}" class="btn-white px-8 py-3.5 text-sm font-bold shadow-lg hover:shadow-xl hover:scale-105 transition-all">{{ app()->getLocale() === 'id' ? 'Uji Coba Gratis' : 'Start Free Trial' }}</a>
            <a href="{{ localized_url('/packages') }}" class="px-6 py-3.5 rounded-full border-2 border-white/80 bg-white/10 backdrop-blur-md text-white font-bold text-sm hover:bg-white hover:text-brand-dark transition-all">{{ app()->getLocale() === 'id' ? 'Lihat Pilihan Paket' : 'View Packages' }}</a>
          </div>
        </div>
      </div>
    </section>

  
@endsection

@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', () => {
      const tabBtns = document.querySelectorAll('.sol-tab-btn');
      const headerPanels = document.querySelectorAll('.sol-header-panel');
      const contentPanels = document.querySelectorAll('.sol-content-panel');

      function switchSolutionTab(tabKey) {
        if (!tabKey) tabKey = 'endpoint';

        // Update Tab Button Styles
        tabBtns.forEach(btn => {
          if (btn.getAttribute('data-tab') === tabKey) {
            btn.classList.remove('bg-gray-100', 'text-gray-700', 'hover:bg-gray-200');
            btn.classList.add('bg-brand-blue', 'text-white', 'shadow-sm');
          } else {
            btn.classList.add('bg-gray-100', 'text-gray-700', 'hover:bg-gray-200');
            btn.classList.remove('bg-brand-blue', 'text-white', 'shadow-sm');
          }
        });

        // Update Header Titles: active tab header becomes H1, inactive become H2
        headerPanels.forEach(header => {
          const heading = header.querySelector('h1, h2');
          if (header.id === `sol-header-${tabKey}`) {
            header.classList.remove('hidden');
            if (heading && heading.tagName !== 'H1') {
              const h1 = document.createElement('h1');
              h1.className = heading.className;
              h1.innerHTML = heading.innerHTML;
              heading.parentNode.replaceChild(h1, heading);
            }
          } else {
            header.classList.add('hidden');
            if (heading && heading.tagName !== 'H2') {
              const h2 = document.createElement('h2');
              h2.className = heading.className;
              h2.innerHTML = heading.innerHTML;
              heading.parentNode.replaceChild(h2, heading);
            }
          }
        });

        // Update Content Panels
        contentPanels.forEach(panel => {
          if (panel.id === `sol-panel-${tabKey}`) {
            panel.classList.remove('hidden');
          } else {
            panel.classList.add('hidden');
          }
        });

        // Update URL query param without reload
        const newUrl = new URL(window.location.href);
        newUrl.searchParams.set('tab', tabKey);
        window.history.replaceState({}, '', newUrl);
      }

      // Click listener for tab buttons
      tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
          const tab = btn.getAttribute('data-tab');
          switchSolutionTab(tab);
        });
      });

      // Check initial URL param
      const urlParams = new URLSearchParams(window.location.search);
      const initialTab = urlParams.get('tab');
      if (initialTab) {
        switchSolutionTab(initialTab);
      }
    });
</script>

@endpush
