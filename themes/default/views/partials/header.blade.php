<!-- ==================== HEADER & NAVBAR ==================== -->
<header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-gray-100 shadow-sm transition-all duration-300">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between h-20">
      
      <!-- Logo -->
      <a href="{{ localized_url('/') }}" class="flex-shrink-0 transition-transform duration-200 hover:opacity-90">
        <img src="{{ asset('wp-content/uploads/2024/09/HMS-Logo.webp') }}" alt="{{ setting('site_name', 'Helios Mobility Suite') }}" class="h-10 sm:h-12 w-auto" />
      </a>

      <!-- Desktop Navigation -->
      <nav class="hidden md:flex items-center space-x-8">
        <a href="{{ localized_url('/our-solutions') }}" class="text-sm font-medium {{ request()->is('*our-solutions*') || request()->is('*solusi*') ? 'text-brand-blue font-semibold' : 'text-gray-700' }} hover:text-brand-blue transition-colors">
          {{ app()->getLocale() === 'id' ? 'Solusi' : 'Solutions' }}
        </a>
        <a href="{{ localized_url('/about-us') }}" class="text-sm font-medium {{ request()->is('*about-us*') || request()->is('*tentang-kami*') ? 'text-brand-blue font-semibold' : 'text-gray-700' }} hover:text-brand-blue transition-colors">
          {{ app()->getLocale() === 'id' ? 'Tentang Kami' : 'About us' }}
        </a>
        
        <!-- Used case Mega Menu Trigger -->
        <div class="relative">
          <button id="used-case-trigger" type="button" class="flex items-center gap-1.5 text-sm font-medium {{ request()->is('*used-case*') || request()->is('*studi-kasus*') ? 'text-brand-blue font-semibold' : 'text-gray-700' }} hover:text-brand-blue transition-colors focus:outline-none">
            <span>{{ app()->getLocale() === 'id' ? 'Studi Kasus' : 'Used case' }}</span>
            <svg class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
          </button>
        </div>

        <a href="{{ localized_url('/insights') }}" class="text-sm font-medium {{ request()->is('insights*') || request()->is('id/insights*') || request()->is('articles*') ? 'text-brand-blue font-semibold' : 'text-gray-700' }} hover:text-brand-blue transition-colors">
          {{ app()->getLocale() === 'id' ? 'Wawasan' : 'Insights' }}
        </a>
      </nav>

      <!-- Right Action Buttons -->
      <div class="hidden md:flex items-center space-x-3.5">
        <a href="{{ localized_url('/packages') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full border border-brand-blue text-brand-blue font-semibold text-sm hover:bg-brand-blue hover:text-white transition-all duration-200">
          <svg xmlns="http://www.w3.org/2000/svg" width="22" height="13" viewBox="0 0 27 16" fill="currentColor">
            <path d="M15.0706 15.1072C16.4934 11.57 17.6468 10.4305 21.2274 9.02499C17.6468 7.61944 16.4934 6.4799 15.0706 2.94275C13.6478 6.4799 12.4942 7.61944 8.9137 9.02499C12.4942 10.4305 13.6478 11.5701 15.0706 15.1072Z"></path>
            <path d="M8.19954 2.9428C7.041 2.48799 6.6678 2.11932 6.20733 0.974731C5.74694 2.11923 5.37375 2.4879 4.21521 2.9428C5.37375 3.3976 5.74704 3.76627 6.20733 4.91077C6.66771 3.76627 7.04091 3.39751 8.19954 2.9428Z"></path>
            <path d="M23.0157 12.9956C24.1742 13.4504 24.5475 13.819 25.0078 14.9635C25.4682 13.819 25.8414 13.4504 27 12.9956C25.8415 12.5408 25.4683 12.1721 25.0078 11.0276C24.5474 12.1721 24.1742 12.5408 23.0157 12.9956Z"></path>
            <path d="M6.03131 12.9956C4.27752 12.3072 3.71257 11.7491 3.01572 10.0166C2.31887 11.7491 1.75382 12.3072 0.00012207 12.9956C1.75391 13.6841 2.31887 14.2423 3.01572 15.9747C3.71257 14.2422 4.27752 13.6841 6.03131 12.9956Z"></path>
          </svg>
          <span>{{ app()->getLocale() === 'id' ? 'Paket' : 'Packages' }}</span>
        </a>
        <a href="{{ localized_url('/free-trial') }}" class="btn-primary px-6 py-2.5 text-sm font-semibold shadow-md">
          {{ app()->getLocale() === 'id' ? 'Coba Gratis' : 'Free Trial' }}
        </a>

        <!-- Language Switcher Button (EN | ID) -->
        <div class="flex items-center bg-slate-100 hover:bg-slate-200/80 rounded-full p-1 border border-slate-200/80 shadow-inner transition-all duration-200 ml-1">
          <a href="{{ current_page_localized_url('en') }}"
             class="flex items-center gap-1 px-3 py-1.5 rounded-full text-xs font-bold transition-all duration-200 {{ app()->getLocale() === 'en' ? 'bg-white text-brand-blue shadow-sm font-extrabold' : 'text-slate-500 hover:text-slate-800' }}"
             title="Switch to English">
            <span>EN</span>
          </a>
          <a href="{{ current_page_localized_url('id') }}"
             class="flex items-center gap-1 px-3 py-1.5 rounded-full text-xs font-bold transition-all duration-200 {{ app()->getLocale() === 'id' ? 'bg-white text-brand-blue shadow-sm font-extrabold' : 'text-slate-500 hover:text-slate-800' }}"
             title="Beralih ke Bahasa Indonesia">
            <span>ID</span>
          </a>
        </div>
      </div>

      <!-- Mobile Hamburger Button & Language Switcher -->
      <div class="flex items-center gap-2.5 md:hidden">
        <!-- Mobile Language Pill -->
        <div class="flex items-center bg-slate-100 rounded-full p-0.5 border border-slate-200 text-[11px] font-bold">
          <a href="{{ current_page_localized_url('en') }}" class="px-2 py-0.5 rounded-full transition-all {{ app()->getLocale() === 'en' ? 'bg-white text-brand-blue shadow-xs font-extrabold' : 'text-slate-500' }}">EN</a>
          <a href="{{ current_page_localized_url('id') }}" class="px-2 py-0.5 rounded-full transition-all {{ app()->getLocale() === 'id' ? 'bg-white text-brand-blue shadow-xs font-extrabold' : 'text-slate-500' }}">ID</a>
        </div>

        <a href="{{ localized_url('/free-trial') }}" class="btn-primary px-3 py-1.5 text-xs font-semibold">
          {{ app()->getLocale() === 'id' ? 'Coba Gratis' : 'Free Trial' }}
        </a>
        <button id="mobile-menu-open" type="button" class="p-2 text-gray-700 hover:text-brand-blue focus:outline-none" aria-label="Open navigation menu">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
          </svg>
        </button>
      </div>

    </div>
  </div>

  <!-- ==================== MEGA MENU DROPDOWN ==================== -->
  <div id="used-case-megamenu" class="hidden absolute top-full left-0 w-full bg-white border-t border-b border-gray-100 shadow-xl py-8 px-4 sm:px-6 lg:px-8 transition-all">
    <div class="max-w-7xl mx-auto">
      <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-4 gap-6">
        
        <!-- Manufacture -->
        <a href="{{ localized_url('/used-case/manufacture') }}" class="flex items-center gap-5 p-3.5 rounded-2xl hover:bg-brand-lightBlue/80 transition-all group">
          <div class="w-11 h-11 flex-shrink-0 flex items-center justify-center rounded-xl bg-blue-50 text-brand-blue group-hover:bg-brand-blue group-hover:text-white transition-colors shadow-xs">
            <svg class="w-5 h-5" viewBox="0 0 38 38" fill="currentColor">
              <path d="M6.35 29.82C5.5 29.82 4.78 29.54 4.17 28.97C3.57 28.4 3.26 27.72 3.26 26.92V14.33C3.26 13.75 3.43 13.22 3.76 12.73C4.1 12.25 4.56 11.89 5.16 11.65L11.92 8.97C12.44 8.78 12.93 8.81 13.39 9.08C13.86 9.34 14.09 9.74 14.09 10.27V11L19.7 8.9C20.21 8.7 20.7 8.75 21.15 9.04C21.6 9.33 21.82 9.73 21.82 10.24V12.44H34.2V26.92C34.2 27.72 33.9 28.4 33.29 28.97C32.68 29.54 31.96 29.82 31.1 29.82H6.35Z"></path>
            </svg>
          </div>
          <div class="min-w-0">
            <span class="block font-bold text-gray-800 group-hover:text-brand-blue text-sm sm:text-[15px] tracking-tight leading-snug">{{ app()->getLocale() === 'id' ? 'Manufaktur' : 'Manufacture' }}</span>
          </div>
        </a>

        <!-- Multifinance -->
        <a href="{{ localized_url('/used-case/multifinance') }}" class="flex items-center gap-5 p-3.5 rounded-2xl hover:bg-brand-lightBlue/80 transition-all group">
          <div class="w-11 h-11 flex-shrink-0 flex items-center justify-center rounded-xl bg-blue-50 text-brand-blue group-hover:bg-brand-blue group-hover:text-white transition-colors shadow-xs">
            <svg class="w-5 h-5" viewBox="0 0 38 38" fill="currentColor">
              <path d="M35.31 8.67C35.14 8.57 34.95 8.51 34.76 8.5C34.56 8.49 34.37 8.53 34.19 8.62C27.98 11.65 23.55 10.23 18.87 8.73C13.95 7.15 8.85 5.53 1.81 8.97C1.62 9.06 1.45 9.21 1.33 9.39C1.22 9.58 1.16 9.79 1.16 10.01V27.35C1.16 27.55 1.21 27.74 1.3 27.91C1.4 28.08 1.53 28.23 1.7 28.33C1.87 28.43 2.06 28.49 2.25 28.5C2.45 28.51 2.64 28.48 2.82 28.39C9.03 25.35 13.46 26.78 18.15 28.28C20.93 29.17 23.77 30.07 26.97 30.07C29.44 30.07 32.14 29.53 35.2 28.04V9.66C35.85 9.47 35.8 9.27 35.71 9.1C35.61 8.93 35.48 8.78 35.31 8.67Z"></path>
            </svg>
          </div>
          <div class="min-w-0">
            <span class="block font-bold text-gray-800 group-hover:text-brand-blue text-sm sm:text-[15px] tracking-tight leading-snug">{{ app()->getLocale() === 'id' ? 'Pembiayaan' : 'Multifinance' }}</span>
          </div>
        </a>

        <!-- Distribution -->
        <a href="{{ localized_url('/used-case/distribution') }}" class="flex items-center gap-5 p-3.5 rounded-2xl hover:bg-brand-lightBlue/80 transition-all group">
          <div class="w-11 h-11 flex-shrink-0 flex items-center justify-center rounded-xl bg-blue-50 text-brand-blue group-hover:bg-brand-blue group-hover:text-white transition-colors shadow-xs">
            <svg class="w-5 h-5" viewBox="0 0 38 38" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
              <path d="M14.2 25.38C14.2 27.54 12.48 29.3 10.37 29.3C8.26 29.3 6.54 27.54 6.54 25.37C6.54 23.21 8.26 21.45 10.37 21.45C12.48 21.45 14.2 23.21 14.2 25.38ZM14.2 25.38L22.81 25.37M6.54 25.37H4.63V9.25C4.63 8.84 4.79 8.45 5.08 8.16C5.37 7.87 5.76 7.71 6.17 7.71H21.27C21.68 7.71 22.07 7.87 22.36 8.16C22.65 8.45 22.81 8.84 22.81 9.25V12.62M22.81 25.37H23.77M22.81 25.37V12.62M22.81 12.62H26.3C26.71 12.62 27.12 12.7 27.5 12.86C27.88 13.02 28.22 13.25 28.51 13.55L32.39 17.53V25.37H31.43C31.43 27.54 29.71 29.3 27.6 29.3C25.49 29.3 23.77 27.54 23.77 25.37"></path>
            </svg>
          </div>
          <div class="min-w-0">
            <span class="block font-bold text-gray-800 group-hover:text-brand-blue text-sm sm:text-[15px] tracking-tight leading-snug">{{ app()->getLocale() === 'id' ? 'Distribusi' : 'Distribution' }}</span>
          </div>
        </a>

        <!-- Mining -->
        <a href="{{ localized_url('/used-case/mining') }}" class="flex items-center gap-5 p-3.5 rounded-2xl hover:bg-brand-lightBlue/80 transition-all group">
          <div class="w-11 h-11 flex-shrink-0 flex items-center justify-center rounded-xl bg-blue-50 text-brand-blue group-hover:bg-brand-blue group-hover:text-white transition-colors shadow-xs">
            <svg class="w-5 h-5" viewBox="0 0 38 38" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
              <path d="M22.95 8C20.76 6.65 15.13 4.07 10.06 4.73C13.13 6.84 14.74 7.98 19.09 11.86M29.02 14.06C30.36 16.26 32.94 21.89 32.28 26.96C30.17 23.89 29.03 22.27 25.16 17.92M16.15 17.61L5.28 28.48C4.4 29.36 4.41 30.8 5.31 31.7C6.21 32.6 7.65 32.61 8.54 31.73L19.41 20.86M18.49 14.23L22.79 18.53C23.26 19 24.04 19 24.51 18.53L29.84 13.2C30.2 12.84 30.2 12.26 29.83 11.48L25.53 7.18C25.17 6.82 24.59 6.82 24.21 6.91C24.06 6.97 23.92 7.06 23.81 7.18L18.48 12.5C18.13 12.85 18.13 13.43 18.49 14.23Z"></path>
            </svg>
          </div>
          <div class="min-w-0">
            <span class="block font-bold text-gray-800 group-hover:text-brand-blue text-sm sm:text-[15px] tracking-tight leading-snug">{{ app()->getLocale() === 'id' ? 'Pertambangan' : 'Mining' }}</span>
          </div>
        </a>

        <!-- Plantation -->
        <a href="{{ localized_url('/used-case/plantation') }}" class="flex items-center gap-5 p-3.5 rounded-2xl hover:bg-brand-lightBlue/80 transition-all group">
          <div class="w-11 h-11 flex-shrink-0 flex items-center justify-center rounded-xl bg-blue-50 text-brand-blue group-hover:bg-brand-blue group-hover:text-white transition-colors shadow-xs">
            <svg class="w-5 h-5" viewBox="0 0 38 38" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
              <path d="M18.5 18.5H23.13C25.59 18.5 27.94 17.53 29.68 15.8C31.41 14.06 32.39 11.71 32.39 9.25V7.71H27.76C25.31 7.71 22.95 8.69 21.22 10.42C19.48 12.16 18.51 14.51 18.51 16.96H13.88C11.43 16.96 9.07 15.99 7.34 14.25C5.6 12.52 4.63 10.16 4.63 7.71V4.63H9.25C11.71 4.63 14.06 5.6 15.8 7.34C17.53 9.07 18.51 11.42 18.51 13.88V23.13M10.8 23.13H26.22V29.3C26.22 31 24.87 32.38 23.13 32.38H13.88C12.14 32.38 10.8 31 10.8 29.3V23.13Z"></path>
            </svg>
          </div>
          <div class="min-w-0">
            <span class="block font-bold text-gray-800 group-hover:text-brand-blue text-sm sm:text-[15px] tracking-tight leading-snug">{{ app()->getLocale() === 'id' ? 'Perkebunan' : 'Plantation' }}</span>
          </div>
        </a>

        <!-- FMCG -->
        <a href="{{ localized_url('/used-case/fmcg') }}" class="flex items-center gap-5 p-3.5 rounded-2xl hover:bg-brand-lightBlue/80 transition-all group">
          <div class="w-11 h-11 flex-shrink-0 flex items-center justify-center rounded-xl bg-blue-50 text-brand-blue group-hover:bg-brand-blue group-hover:text-white transition-colors shadow-xs">
            <svg class="w-5 h-5" viewBox="0 0 38 38" fill="none" stroke="currentColor" stroke-width="2.3">
              <path d="M18.5 31.23H6.94C6.3 31.23 5.78 30.71 5.78 30.07V18.51C5.78 17.87 6.3 17.35 6.94 17.35H18.5M18.5 31.23V17.35M18.5 31.23H30.07C30.71 31.23 31.23 30.71 31.23 30.07V18.51C31.23 17.87 30.71 17.35 30.07 17.35H18.5M24.29 18.51V23.13M19.66 6.94V11.57M12.72 18.51V23.13M10.41 6.94V17.35H26.6V6.94C26.6 6.3 26.08 5.78 25.45 5.78H11.57C10.93 5.78 10.41 6.3 10.41 6.94Z"></path>
            </svg>
          </div>
          <div class="min-w-0">
            <span class="block font-bold text-gray-800 group-hover:text-brand-blue text-sm sm:text-[15px] tracking-tight leading-snug">FMCG</span>
          </div>
        </a>

        <!-- Retail -->
        <a href="{{ localized_url('/used-case/retail') }}" class="flex items-center gap-5 p-3.5 rounded-2xl hover:bg-brand-lightBlue/80 transition-all group">
          <div class="w-11 h-11 flex-shrink-0 flex items-center justify-center rounded-xl bg-blue-50 text-brand-blue group-hover:bg-brand-blue group-hover:text-white transition-colors shadow-xs">
            <svg class="w-5 h-5" viewBox="0 0 38 38" fill="currentColor">
              <path d="M7.71 6.17H29.3C29.74 6.17 30.1 6.32 30.4 6.61C30.7 6.91 30.84 7.27 30.84 7.71C30.84 8.15 30.69 8.51 30.4 8.81C30.1 9.11 29.74 9.25 29.3 9.25H7.71C7.27 9.25 6.91 9.1 6.61 8.81C6.32 8.51 6.17 8.15 6.17 7.71C6.17 7.27 6.32 6.91 6.61 6.61C6.91 6.32 7.27 6.17 7.71 6.17ZM7.71 30.84H20.05C20.48 30.84 20.85 30.7 21.15 30.4C21.44 30.1 21.59 29.74 21.59 29.3V21.59H27.76V29.3C27.76 29.74 27.91 30.1 28.2 30.4C28.5 30.7 28.86 30.84 29.3 30.84C29.74 30.84 30.1 30.7 30.4 30.4C30.69 30.1 30.84 29.74 30.84 29.3V21.59H31.11C31.6 21.59 32 21.4 32.31 21.03C32.62 20.66 32.72 20.23 32.62 19.74L31.07 12.03C31 11.67 30.82 11.37 30.53 11.14C30.25 10.91 29.93 10.79 29.57 10.79H7.44C7.08 10.79 6.76 10.91 6.48 11.14C6.19 11.37 6.01 11.67 5.94 12.03L4.39 19.74C4.29 20.23 4.39 20.66 4.7 21.03C5.01 21.4 5.41 21.59 5.9 21.59H6.17V29.3C6.17 29.74 6.32 30.1 6.61 30.4C6.91 30.7 7.27 30.84 7.71 30.84ZM9.25 27.76H18.5V21.59H9.25V27.76ZM7.79 18.51H29.22L28.3 13.88H8.71L7.79 18.51Z"></path>
            </svg>
          </div>
          <div class="min-w-0">
            <span class="block font-bold text-gray-800 group-hover:text-brand-blue text-sm sm:text-[15px] tracking-tight leading-snug">{{ app()->getLocale() === 'id' ? 'Ritel' : 'Retail' }}</span>
          </div>
        </a>

        <!-- Education -->
        <a href="{{ localized_url('/used-case/education') }}" class="flex items-center gap-5 p-3.5 rounded-2xl hover:bg-brand-lightBlue/80 transition-all group">
          <div class="w-11 h-11 flex-shrink-0 flex items-center justify-center rounded-xl bg-blue-50 text-brand-blue group-hover:bg-brand-blue group-hover:text-white transition-colors shadow-xs">
            <svg class="w-5 h-5" viewBox="0 0 38 38" fill="currentColor">
              <path d="M33.08 13.28L19.2 6.34C18.99 6.23 18.75 6.18 18.51 6.18C18.27 6.18 18.04 6.23 17.83 6.34L8.57 10.96L3.95 13.28L2.4 14.05C2.15 14.18 1.94 14.37 1.79 14.62C1.64 14.86 1.56 15.14 1.56 15.42V24.67H4.64V16.38L7.73 17.92V23.83C7.73 27 12.54 30.86 18.52 30.86C24.5 30.86 29.32 27.02 29.32 23.83V17.92L33.09 16.04C33.62 15.78 33.94 15.24 33.94 14.67C33.94 14.09 33.62 13.56 33.09 13.29V13.28ZM9.95 13.72L18.51 9.44L28.93 14.65L18.51 19.86L8.08 14.65L9.95 13.71V13.72ZM26.22 23.83C26.22 25 22.96 27.77 18.51 27.77C14.05 27.77 10.79 25.01 10.79 23.83V19.46L17.81 22.98C18.03 23.09 18.26 23.15 18.51 23.15C18.75 23.15 18.98 23.09 19.2 22.98L26.22 19.46V23.83Z"></path>
            </svg>
          </div>
          <div class="min-w-0">
            <span class="block font-bold text-gray-800 group-hover:text-brand-blue text-sm sm:text-[15px] tracking-tight leading-snug">{{ app()->getLocale() === 'id' ? 'Pendidikan' : 'Education' }}</span>
          </div>
        </a>

      </div>
    </div>
  </div>
</header>

<!-- ==================== MOBILE MENU DRAWER ==================== -->
<div id="mobile-drawer" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-sm transition-opacity">
  <div class="fixed inset-y-0 right-0 max-w-xs w-full bg-white shadow-2xl p-6 flex flex-col justify-between overflow-y-auto">
    <div>
      <!-- Drawer Header -->
      <div class="flex items-center justify-between pb-6 border-b border-gray-100">
        <img src="{{ asset('wp-content/uploads/2024/09/HMS-Logo.webp') }}" alt="{{ setting('site_name', 'Helios Mobility Suite') }}" class="h-8 w-auto" />
        <button id="mobile-menu-close" type="button" class="p-2 text-gray-500 hover:text-brand-dark focus:outline-none" aria-label="Close menu">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
      </div>

      <!-- Drawer Links -->
      <nav class="mt-6 space-y-4">
        <a href="{{ localized_url('/our-solutions') }}" class="block text-base font-semibold text-gray-800 hover:text-brand-blue">{{ app()->getLocale() === 'id' ? 'Solusi' : 'Solutions' }}</a>
        <a href="{{ localized_url('/about-us') }}" class="block text-base font-semibold text-gray-800 hover:text-brand-blue">{{ app()->getLocale() === 'id' ? 'Tentang Kami' : 'About us' }}</a>
        
        <div class="pt-2">
          <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">{{ app()->getLocale() === 'id' ? 'Studi Kasus' : 'Used Cases' }}</div>
          <div class="pl-3 space-y-2.5 border-l-2 border-blue-100">
            <a href="{{ localized_url('/used-case/manufacture') }}" class="block text-sm text-gray-600 hover:text-brand-blue">{{ app()->getLocale() === 'id' ? 'Manufaktur' : 'Manufacture' }}</a>
            <a href="{{ localized_url('/used-case/multifinance') }}" class="block text-sm text-gray-600 hover:text-brand-blue">{{ app()->getLocale() === 'id' ? 'Pembiayaan' : 'Multifinance' }}</a>
            <a href="{{ localized_url('/used-case/distribution') }}" class="block text-sm text-gray-600 hover:text-brand-blue">{{ app()->getLocale() === 'id' ? 'Distribusi' : 'Distribution' }}</a>
            <a href="{{ localized_url('/used-case/mining') }}" class="block text-sm text-gray-600 hover:text-brand-blue">{{ app()->getLocale() === 'id' ? 'Pertambangan' : 'Mining' }}</a>
            <a href="{{ localized_url('/used-case/plantation') }}" class="block text-sm text-gray-600 hover:text-brand-blue">{{ app()->getLocale() === 'id' ? 'Perkebunan' : 'Plantation' }}</a>
            <a href="{{ localized_url('/used-case/fmcg') }}" class="block text-sm text-gray-600 hover:text-brand-blue">FMCG</a>
            <a href="{{ localized_url('/used-case/retail') }}" class="block text-sm text-gray-600 hover:text-brand-blue">{{ app()->getLocale() === 'id' ? 'Ritel' : 'Retail' }}</a>
            <a href="{{ localized_url('/used-case/education') }}" class="block text-sm text-gray-600 hover:text-brand-blue">{{ app()->getLocale() === 'id' ? 'Pendidikan' : 'Education' }}</a>
          </div>
        </div>

        <a href="{{ localized_url('/insights') }}" class="block text-base font-semibold text-gray-800 hover:text-brand-blue">{{ app()->getLocale() === 'id' ? 'Wawasan' : 'Insights' }}</a>
        <a href="{{ localized_url('/packages') }}" class="block text-base font-semibold text-gray-800 hover:text-brand-blue">{{ app()->getLocale() === 'id' ? 'Paket' : 'Packages' }}</a>
      </nav>
    </div>

    <!-- Drawer Bottom CTA & Language -->
    <div class="pt-6 border-t border-gray-100 space-y-4">
      <div class="flex items-center justify-between px-1">
        <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ app()->getLocale() === 'id' ? 'Pilih Bahasa' : 'Language' }}</span>
        <div class="flex items-center bg-gray-100 rounded-full p-1 border border-gray-200 text-xs font-bold">
          <a href="{{ current_page_localized_url('en') }}" class="px-2.5 py-1 rounded-full transition-all {{ app()->getLocale() === 'en' ? 'bg-white text-brand-blue shadow-sm font-extrabold' : 'text-gray-500' }}">EN</a>
          <a href="{{ current_page_localized_url('id') }}" class="px-2.5 py-1 rounded-full transition-all {{ app()->getLocale() === 'id' ? 'bg-white text-brand-blue shadow-sm font-extrabold' : 'text-gray-500' }}">ID</a>
        </div>
      </div>
      <a href="{{ localized_url('/free-trial') }}" class="btn-primary block text-center py-3 text-sm font-semibold w-full shadow-lg">{{ app()->getLocale() === 'id' ? 'Uji Coba Gratis' : 'Start Free Trial' }}</a>
    </div>
  </div>
</div>
