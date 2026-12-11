@extends('default::layouts.app')

@section('title', app()->getLocale() === 'id' ? 'Paket Layanan - Helios Mobility Suite' : 'Packages - Helios Mobility Suite')
@section('meta_description', app()->getLocale() === 'id' ? 'Pilihan paket layanan Helios Mobility Suite untuk meningkatkan produktivitas dengan standar keamanan enterprise yang Anda butuhkan.' : 'Discover our available packages to enhance productivity while maintaining the security standards your enterprise demands.')

@section('content')


    <!-- ==================== HERO SECTION ==================== -->
    <section class="relative overflow-hidden bg-cover bg-center bg-no-repeat pt-14 pb-8 lg:pt-20 lg:pb-12 text-center" style="background-image: url('{{ asset('wp-content/uploads/2024/09/Group-1896-1-jpg.webp') }}');">
      <div class="max-w-4xl mx-auto px-4 sm:px-6">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight mb-4">
          {{ app()->getLocale() === 'id' ? 'Pilih Paket Layanan Anda' : 'Choose Your Packages' }}
        </h1>
        <p class="text-base sm:text-lg text-blue-100 max-w-2xl mx-auto">
          {{ app()->getLocale() === 'id' ? 'Pilihan paket yang dirancang untuk mendukung dan mengamankan operasional perangkat mobile perusahaan dalam skala apa pun.' : 'Tailored tiers designed to empower and secure enterprise mobile device operations across any scale.' }}
        </p>
      </div>
    </section>

    <!-- ==================== PRICING CARDS ==================== -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 sm:pt-14 lg:pt-16 pb-16 bg-center bg-no-repeat" style="background-image: url('{{ asset('wp-content/uploads/2026/09/Mask-group-11.webp') }}');">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8 items-stretch">

        <!-- SILVER CARD -->
        <div class="bg-white rounded-3xl border border-gray-200 p-6 lg:p-8 flex flex-col justify-between shadow-lg hover:shadow-xl transition-all duration-300 relative group">
          <div>
            <div class="text-[11px] font-bold tracking-wider uppercase text-gray-400 mb-2">PRICE PER DEVICE/YEAR</div>
            <h3 class="text-2xl font-extrabold text-brand-dark mb-6">Silver</h3>
            <div class="w-full h-px bg-gray-100 mb-6"></div>

            <!-- Features list -->
            <ul class="space-y-4">
              <li class="flex items-center justify-between text-sm">
                <span class="font-medium text-gray-800">Endpoint Management</span>
                <svg class="w-6 h-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 31 30" fill="none"><circle cx="15.5" cy="15" r="15" fill="#CCD8FF"></circle><path d="M13.2667 17.2333L21.1333 9.36667C21.3778 9.12222 21.6889 9 22.0667 9C22.4444 9 22.7556 9.12222 23 9.36667C23.2444 9.61111 23.3667 9.92222 23.3667 10.3C23.3667 10.6778 23.2444 10.9889 23 11.2333L14.2 20.0333C13.9333 20.3 13.6222 20.4333 13.2667 20.4333C12.9111 20.4333 12.6 20.3 12.3333 20.0333L8.86667 16.5667C8.62222 16.3222 8.5 16.0111 8.5 15.6333C8.5 15.2556 8.62222 14.9444 8.86667 14.7C9.11111 14.4556 9.42222 14.3333 9.8 14.3333C10.1778 14.3333 10.4889 14.4556 10.7333 14.7L13.2667 17.2333Z" fill="#577FFF"></path></svg>
              </li>
              <li class="flex items-center justify-between text-sm">
                <span class="font-medium text-gray-800">Apps &amp; Content Management</span>
                <svg class="w-6 h-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 31 30" fill="none"><circle cx="15.5" cy="15" r="15" fill="#CCD8FF"></circle><path d="M13.2667 17.2333L21.1333 9.36667C21.3778 9.12222 21.6889 9 22.0667 9C22.4444 9 22.7556 9.12222 23 9.36667C23.2444 9.61111 23.3667 9.92222 23.3667 10.3C23.3667 10.6778 23.2444 10.9889 23 11.2333L14.2 20.0333C13.9333 20.3 13.6222 20.4333 13.2667 20.4333C12.9111 20.4333 12.6 20.3 12.3333 20.0333L8.86667 16.5667C8.62222 16.3222 8.5 16.0111 8.5 15.6333C8.5 15.2556 8.62222 14.9444 8.86667 14.7C9.11111 14.4556 9.42222 14.3333 9.8 14.3333C10.1778 14.3333 10.4889 14.4556 10.7333 14.7L13.2667 17.2333Z" fill="#577FFF"></path></svg>
              </li>
              <li class="flex items-center justify-between text-sm">
                <span class="font-medium text-gray-800">Kiosk mode</span>
                <svg class="w-6 h-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 31 30" fill="none"><circle cx="15.5" cy="15" r="15" fill="#CCD8FF"></circle><path d="M13.2667 17.2333L21.1333 9.36667C21.3778 9.12222 21.6889 9 22.0667 9C22.4444 9 22.7556 9.12222 23 9.36667C23.2444 9.61111 23.3667 9.92222 23.3667 10.3C23.3667 10.6778 23.2444 10.9889 23 11.2333L14.2 20.0333C13.9333 20.3 13.6222 20.4333 13.2667 20.4333C12.9111 20.4333 12.6 20.3 12.3333 20.0333L8.86667 16.5667C8.62222 16.3222 8.5 16.0111 8.5 15.6333C8.5 15.2556 8.62222 14.9444 8.86667 14.7C9.11111 14.4556 9.42222 14.3333 9.8 14.3333C10.1778 14.3333 10.4889 14.4556 10.7333 14.7L13.2667 17.2333Z" fill="#577FFF"></path></svg>
              </li>
              <li class="flex items-center justify-between text-sm">
                <span class="font-medium text-gray-800">Password Enforcement</span>
                <svg class="w-6 h-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 31 30" fill="none"><circle cx="15.5" cy="15" r="15" fill="#CCD8FF"></circle><path d="M13.2667 17.2333L21.1333 9.36667C21.3778 9.12222 21.6889 9 22.0667 9C22.4444 9 22.7556 9.12222 23 9.36667C23.2444 9.61111 23.3667 9.92222 23.3667 10.3C23.3667 10.6778 23.2444 10.9889 23 11.2333L14.2 20.0333C13.9333 20.3 13.6222 20.4333 13.2667 20.4333C12.9111 20.4333 12.6 20.3 12.3333 20.0333L8.86667 16.5667C8.62222 16.3222 8.5 16.0111 8.5 15.6333C8.5 15.2556 8.62222 14.9444 8.86667 14.7C9.11111 14.4556 9.42222 14.3333 9.8 14.3333C10.1778 14.3333 10.4889 14.4556 10.7333 14.7L13.2667 17.2333Z" fill="#577FFF"></path></svg>
              </li>
              <li class="flex items-center justify-between text-sm text-gray-400">
                <span class="font-medium text-gray-400">Location Tracking</span>
                <svg class="w-6 h-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 31 30" fill="none"><circle cx="15.5" cy="15" r="15" fill="#FFF0F2"></circle><path d="M20.6663 21.1667L9.33301 9.83334M20.6663 9.83334L9.33301 21.1667" stroke="#FF536A" stroke-width="2.66667" stroke-linecap="round"></path></svg>
              </li>
              <li class="flex items-center justify-between text-sm text-gray-400">
                <span class="font-medium text-gray-400">Geofencing</span>
                <svg class="w-6 h-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 31 30" fill="none"><circle cx="15.5" cy="15" r="15" fill="#FFF0F2"></circle><path d="M20.6663 21.1667L9.33301 9.83334M20.6663 9.83334L9.33301 21.1667" stroke="#FF536A" stroke-width="2.66667" stroke-linecap="round"></path></svg>
              </li>
              <li class="flex items-center justify-between text-sm text-gray-400">
                <span class="font-medium text-gray-400">Realtime Location Tracking</span>
                <svg class="w-6 h-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 31 30" fill="none"><circle cx="15.5" cy="15" r="15" fill="#FFF0F2"></circle><path d="M20.6663 21.1667L9.33301 9.83334M20.6663 9.83334L9.33301 21.1667" stroke="#FF536A" stroke-width="2.66667" stroke-linecap="round"></path></svg>
              </li>
              <li class="flex items-center justify-between text-sm text-gray-400">
                <span class="font-medium text-gray-400">Anti-Theft</span>
                <svg class="w-6 h-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 31 30" fill="none"><circle cx="15.5" cy="15" r="15" fill="#FFF0F2"></circle><path d="M20.6663 21.1667L9.33301 9.83334M20.6663 9.83334L9.33301 21.1667" stroke="#FF536A" stroke-width="2.66667" stroke-linecap="round"></path></svg>
              </li>
              <li class="flex items-center justify-between text-sm text-gray-400">
                <span class="font-medium text-gray-400">Contact</span>
                <svg class="w-6 h-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 31 30" fill="none"><circle cx="15.5" cy="15" r="15" fill="#FFF0F2"></circle><path d="M20.6663 21.1667L9.33301 9.83334M20.6663 9.83334L9.33301 21.1667" stroke="#FF536A" stroke-width="2.66667" stroke-linecap="round"></path></svg>
              </li>
            </ul>
          </div>

          <div class="mt-8 pt-6 border-t border-gray-100">
            <a href="{{ localized_url('/free-trial') }}" class="block w-full py-3 px-4 rounded-xl text-center text-sm font-semibold text-brand-blue border border-brand-blue hover:bg-brand-blue hover:text-white transition-all">Get Silver</a>
          </div>
        </div>

        <!-- PLATINUM CARD (HIGHLIGHT) -->
        <div class="bg-gradient-to-br from-brand-blue via-brand-blue to-indigo-700 text-white rounded-3xl p-6 lg:p-8 flex flex-col justify-between shadow-2xl relative lg:-translate-y-2 border-2 border-blue-400/30">
          <div class="absolute -top-3.5 left-1/2 -translate-x-1/2 bg-yellow-400 text-gray-900 text-[11px] font-black uppercase tracking-wider px-4 py-1 rounded-full shadow-md">
            Most Popular
          </div>
          <div>
            <div class="text-[11px] font-bold tracking-wider uppercase text-blue-200 mb-2">PRICE PER DEVICE/YEAR</div>
            <h3 class="text-2xl font-extrabold text-white mb-6">Platinum</h3>
            <div class="w-full h-px bg-white/20 mb-6"></div>

            <!-- Features list (all checked) -->
            <ul class="space-y-4">
              <li class="flex items-center justify-between text-sm">
                <span class="font-medium text-white">Endpoint Management</span>
                <svg class="w-6 h-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 31 30" fill="none"><circle cx="15.5" cy="15" r="15" fill="url(#platinum-check-grad)"></circle><path d="M13.2667 17.2333L21.1333 9.36667C21.3778 9.12222 21.6889 9 22.0667 9C22.4444 9 22.7556 9.12222 23 9.36667C23.2444 9.61111 23.3667 9.92222 23.3667 10.3C23.3667 10.6778 23.2444 10.9889 23 11.2333L14.2 20.0333C13.9333 20.3 13.6222 20.4333 13.2667 20.4333C12.9111 20.4333 12.6 20.3 12.3333 20.0333L8.86667 16.5667C8.62222 16.3222 8.5 16.0111 8.5 15.6333C8.5 15.2556 8.62222 14.9444 8.86667 14.7C9.11111 14.4556 9.42222 14.3333 9.8 14.3333C10.1778 14.3333 10.4889 14.4556 10.7333 14.7L13.2667 17.2333Z" fill="white"></path><defs><linearGradient id="platinum-check-grad" x1="15.5" y1="3.84835" x2="15.3236" y2="31.008" gradientUnits="userSpaceOnUse"><stop stop-color="#44AFFD"></stop><stop offset="0.65" stop-color="#3C63ED"></stop><stop offset="1" stop-color="#3122D5"></stop></linearGradient></defs></svg>
              </li>
              <li class="flex items-center justify-between text-sm">
                <span class="font-medium text-white">Apps &amp; Content Management</span>
                <svg class="w-6 h-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 31 30" fill="none"><circle cx="15.5" cy="15" r="15" fill="url(#platinum-check-grad)"></circle><path d="M13.2667 17.2333L21.1333 9.36667C21.3778 9.12222 21.6889 9 22.0667 9C22.4444 9 22.7556 9.12222 23 9.36667C23.2444 9.61111 23.3667 9.92222 23.3667 10.3C23.3667 10.6778 23.2444 10.9889 23 11.2333L14.2 20.0333C13.9333 20.3 13.6222 20.4333 13.2667 20.4333C12.9111 20.4333 12.6 20.3 12.3333 20.0333L8.86667 16.5667C8.62222 16.3222 8.5 16.0111 8.5 15.6333C8.5 15.2556 8.62222 14.9444 8.86667 14.7C9.11111 14.4556 9.42222 14.3333 9.8 14.3333C10.1778 14.3333 10.4889 14.4556 10.7333 14.7L13.2667 17.2333Z" fill="white"></path><defs><linearGradient id="platinum-check-grad" x1="15.5" y1="3.84835" x2="15.3236" y2="31.008" gradientUnits="userSpaceOnUse"><stop stop-color="#44AFFD"></stop><stop offset="0.65" stop-color="#3C63ED"></stop><stop offset="1" stop-color="#3122D5"></stop></linearGradient></defs></svg>
              </li>
              <li class="flex items-center justify-between text-sm">
                <span class="font-medium text-white">Kiosk mode</span>
                <svg class="w-6 h-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 31 30" fill="none"><circle cx="15.5" cy="15" r="15" fill="url(#platinum-check-grad)"></circle><path d="M13.2667 17.2333L21.1333 9.36667C21.3778 9.12222 21.6889 9 22.0667 9C22.4444 9 22.7556 9.12222 23 9.36667C23.2444 9.61111 23.3667 9.92222 23.3667 10.3C23.3667 10.6778 23.2444 10.9889 23 11.2333L14.2 20.0333C13.9333 20.3 13.6222 20.4333 13.2667 20.4333C12.9111 20.4333 12.6 20.3 12.3333 20.0333L8.86667 16.5667C8.62222 16.3222 8.5 16.0111 8.5 15.6333C8.5 15.2556 8.62222 14.9444 8.86667 14.7C9.11111 14.4556 9.42222 14.3333 9.8 14.3333C10.1778 14.3333 10.4889 14.4556 10.7333 14.7L13.2667 17.2333Z" fill="white"></path><defs><linearGradient id="platinum-check-grad" x1="15.5" y1="3.84835" x2="15.3236" y2="31.008" gradientUnits="userSpaceOnUse"><stop stop-color="#44AFFD"></stop><stop offset="0.65" stop-color="#3C63ED"></stop><stop offset="1" stop-color="#3122D5"></stop></linearGradient></defs></svg>
              </li>
              <li class="flex items-center justify-between text-sm">
                <span class="font-medium text-white">Password Enforcement</span>
                <svg class="w-6 h-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 31 30" fill="none"><circle cx="15.5" cy="15" r="15" fill="url(#platinum-check-grad)"></circle><path d="M13.2667 17.2333L21.1333 9.36667C21.3778 9.12222 21.6889 9 22.0667 9C22.4444 9 22.7556 9.12222 23 9.36667C23.2444 9.61111 23.3667 9.92222 23.3667 10.3C23.3667 10.6778 23.2444 10.9889 23 11.2333L14.2 20.0333C13.9333 20.3 13.6222 20.4333 13.2667 20.4333C12.9111 20.4333 12.6 20.3 12.3333 20.0333L8.86667 16.5667C8.62222 16.3222 8.5 16.0111 8.5 15.6333C8.5 15.2556 8.62222 14.9444 8.86667 14.7C9.11111 14.4556 9.42222 14.3333 9.8 14.3333C10.1778 14.3333 10.4889 14.4556 10.7333 14.7L13.2667 17.2333Z" fill="white"></path><defs><linearGradient id="platinum-check-grad" x1="15.5" y1="3.84835" x2="15.3236" y2="31.008" gradientUnits="userSpaceOnUse"><stop stop-color="#44AFFD"></stop><stop offset="0.65" stop-color="#3C63ED"></stop><stop offset="1" stop-color="#3122D5"></stop></linearGradient></defs></svg>
              </li>
              <li class="flex items-center justify-between text-sm">
                <span class="font-medium text-white">Location Tracking</span>
                <svg class="w-6 h-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 31 30" fill="none"><circle cx="15.5" cy="15" r="15" fill="url(#platinum-check-grad)"></circle><path d="M13.2667 17.2333L21.1333 9.36667C21.3778 9.12222 21.6889 9 22.0667 9C22.4444 9 22.7556 9.12222 23 9.36667C23.2444 9.61111 23.3667 9.92222 23.3667 10.3C23.3667 10.6778 23.2444 10.9889 23 11.2333L14.2 20.0333C13.9333 20.3 13.6222 20.4333 13.2667 20.4333C12.9111 20.4333 12.6 20.3 12.3333 20.0333L8.86667 16.5667C8.62222 16.3222 8.5 16.0111 8.5 15.6333C8.5 15.2556 8.62222 14.9444 8.86667 14.7C9.11111 14.4556 9.42222 14.3333 9.8 14.3333C10.1778 14.3333 10.4889 14.4556 10.7333 14.7L13.2667 17.2333Z" fill="white"></path><defs><linearGradient id="platinum-check-grad" x1="15.5" y1="3.84835" x2="15.3236" y2="31.008" gradientUnits="userSpaceOnUse"><stop stop-color="#44AFFD"></stop><stop offset="0.65" stop-color="#3C63ED"></stop><stop offset="1" stop-color="#3122D5"></stop></linearGradient></defs></svg>
              </li>
              <li class="flex items-center justify-between text-sm">
                <span class="font-medium text-white">Geofencing</span>
                <svg class="w-6 h-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 31 30" fill="none"><circle cx="15.5" cy="15" r="15" fill="url(#platinum-check-grad)"></circle><path d="M13.2667 17.2333L21.1333 9.36667C21.3778 9.12222 21.6889 9 22.0667 9C22.4444 9 22.7556 9.12222 23 9.36667C23.2444 9.61111 23.3667 9.92222 23.3667 10.3C23.3667 10.6778 23.2444 10.9889 23 11.2333L14.2 20.0333C13.9333 20.3 13.6222 20.4333 13.2667 20.4333C12.9111 20.4333 12.6 20.3 12.3333 20.0333L8.86667 16.5667C8.62222 16.3222 8.5 16.0111 8.5 15.6333C8.5 15.2556 8.62222 14.9444 8.86667 14.7C9.11111 14.4556 9.42222 14.3333 9.8 14.3333C10.1778 14.3333 10.4889 14.4556 10.7333 14.7L13.2667 17.2333Z" fill="white"></path><defs><linearGradient id="platinum-check-grad" x1="15.5" y1="3.84835" x2="15.3236" y2="31.008" gradientUnits="userSpaceOnUse"><stop stop-color="#44AFFD"></stop><stop offset="0.65" stop-color="#3C63ED"></stop><stop offset="1" stop-color="#3122D5"></stop></linearGradient></defs></svg>
              </li>
              <li class="flex items-center justify-between text-sm">
                <span class="font-medium text-white">Realtime Location Tracking</span>
                <svg class="w-6 h-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 31 30" fill="none"><circle cx="15.5" cy="15" r="15" fill="url(#platinum-check-grad)"></circle><path d="M13.2667 17.2333L21.1333 9.36667C21.3778 9.12222 21.6889 9 22.0667 9C22.4444 9 22.7556 9.12222 23 9.36667C23.2444 9.61111 23.3667 9.92222 23.3667 10.3C23.3667 10.6778 23.2444 10.9889 23 11.2333L14.2 20.0333C13.9333 20.3 13.6222 20.4333 13.2667 20.4333C12.9111 20.4333 12.6 20.3 12.3333 20.0333L8.86667 16.5667C8.62222 16.3222 8.5 16.0111 8.5 15.6333C8.5 15.2556 8.62222 14.9444 8.86667 14.7C9.11111 14.4556 9.42222 14.3333 9.8 14.3333C10.1778 14.3333 10.4889 14.4556 10.7333 14.7L13.2667 17.2333Z" fill="white"></path><defs><linearGradient id="platinum-check-grad" x1="15.5" y1="3.84835" x2="15.3236" y2="31.008" gradientUnits="userSpaceOnUse"><stop stop-color="#44AFFD"></stop><stop offset="0.65" stop-color="#3C63ED"></stop><stop offset="1" stop-color="#3122D5"></stop></linearGradient></defs></svg>
              </li>
              <li class="flex items-center justify-between text-sm">
                <span class="font-medium text-white">Anti-Theft</span>
                <svg class="w-6 h-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 31 30" fill="none"><circle cx="15.5" cy="15" r="15" fill="url(#platinum-check-grad)"></circle><path d="M13.2667 17.2333L21.1333 9.36667C21.3778 9.12222 21.6889 9 22.0667 9C22.4444 9 22.7556 9.12222 23 9.36667C23.2444 9.61111 23.3667 9.92222 23.3667 10.3C23.3667 10.6778 23.2444 10.9889 23 11.2333L14.2 20.0333C13.9333 20.3 13.6222 20.4333 13.2667 20.4333C12.9111 20.4333 12.6 20.3 12.3333 20.0333L8.86667 16.5667C8.62222 16.3222 8.5 16.0111 8.5 15.6333C8.5 15.2556 8.62222 14.9444 8.86667 14.7C9.11111 14.4556 9.42222 14.3333 9.8 14.3333C10.1778 14.3333 10.4889 14.4556 10.7333 14.7L13.2667 17.2333Z" fill="white"></path><defs><linearGradient id="platinum-check-grad" x1="15.5" y1="3.84835" x2="15.3236" y2="31.008" gradientUnits="userSpaceOnUse"><stop stop-color="#44AFFD"></stop><stop offset="0.65" stop-color="#3C63ED"></stop><stop offset="1" stop-color="#3122D5"></stop></linearGradient></defs></svg>
              </li>
              <li class="flex items-center justify-between text-sm">
                <span class="font-medium text-white">Contact</span>
                <svg class="w-6 h-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 31 30" fill="none"><circle cx="15.5" cy="15" r="15" fill="url(#platinum-check-grad)"></circle><path d="M13.2667 17.2333L21.1333 9.36667C21.3778 9.12222 21.6889 9 22.0667 9C22.4444 9 22.7556 9.12222 23 9.36667C23.2444 9.61111 23.3667 9.92222 23.3667 10.3C23.3667 10.6778 23.2444 10.9889 23 11.2333L14.2 20.0333C13.9333 20.3 13.6222 20.4333 13.2667 20.4333C12.9111 20.4333 12.6 20.3 12.3333 20.0333L8.86667 16.5667C8.62222 16.3222 8.5 16.0111 8.5 15.6333C8.5 15.2556 8.62222 14.9444 8.86667 14.7C9.11111 14.4556 9.42222 14.3333 9.8 14.3333C10.1778 14.3333 10.4889 14.4556 10.7333 14.7L13.2667 17.2333Z" fill="white"></path><defs><linearGradient id="platinum-check-grad" x1="15.5" y1="3.84835" x2="15.3236" y2="31.008" gradientUnits="userSpaceOnUse"><stop stop-color="#44AFFD"></stop><stop offset="0.65" stop-color="#3C63ED"></stop><stop offset="1" stop-color="#3122D5"></stop></linearGradient></defs></svg>
              </li>
            </ul>
          </div>

          <div class="mt-8 pt-6 border-t border-white/20">
            <a href="{{ localized_url('/free-trial') }}" class="block w-full py-3.5 px-4 rounded-xl text-center text-sm font-bold bg-white text-brand-blue hover:bg-blue-50 transition-all shadow-lg">Get Platinum</a>
          </div>
        </div>

        <!-- GOLD CARD -->
        <div class="bg-white rounded-3xl border border-gray-200 p-6 lg:p-8 flex flex-col justify-between shadow-lg hover:shadow-xl transition-all duration-300 relative group">
          <div>
            <div class="text-[11px] font-bold tracking-wider uppercase text-gray-400 mb-2">PRICE PER DEVICE/YEAR</div>
            <h3 class="text-2xl font-extrabold text-brand-dark mb-6">Gold</h3>
            <div class="w-full h-px bg-gray-100 mb-6"></div>

            <!-- Features list (7 checked, 2 unchecked) -->
            <ul class="space-y-4">
              <li class="flex items-center justify-between text-sm">
                <span class="font-medium text-gray-800">Endpoint Management</span>
                <svg class="w-6 h-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 31 30" fill="none"><circle cx="15.5" cy="15" r="15" fill="#CCD8FF"></circle><path d="M13.2667 17.2333L21.1333 9.36667C21.3778 9.12222 21.6889 9 22.0667 9C22.4444 9 22.7556 9.12222 23 9.36667C23.2444 9.61111 23.3667 9.92222 23.3667 10.3C23.3667 10.6778 23.2444 10.9889 23 11.2333L14.2 20.0333C13.9333 20.3 13.6222 20.4333 13.2667 20.4333C12.9111 20.4333 12.6 20.3 12.3333 20.0333L8.86667 16.5667C8.62222 16.3222 8.5 16.0111 8.5 15.6333C8.5 15.2556 8.62222 14.9444 8.86667 14.7C9.11111 14.4556 9.42222 14.3333 9.8 14.3333C10.1778 14.3333 10.4889 14.4556 10.7333 14.7L13.2667 17.2333Z" fill="#577FFF"></path></svg>
              </li>
              <li class="flex items-center justify-between text-sm">
                <span class="font-medium text-gray-800">Apps &amp; Content Management</span>
                <svg class="w-6 h-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 31 30" fill="none"><circle cx="15.5" cy="15" r="15" fill="#CCD8FF"></circle><path d="M13.2667 17.2333L21.1333 9.36667C21.3778 9.12222 21.6889 9 22.0667 9C22.4444 9 22.7556 9.12222 23 9.36667C23.2444 9.61111 23.3667 9.92222 23.3667 10.3C23.3667 10.6778 23.2444 10.9889 23 11.2333L14.2 20.0333C13.9333 20.3 13.6222 20.4333 13.2667 20.4333C12.9111 20.4333 12.6 20.3 12.3333 20.0333L8.86667 16.5667C8.62222 16.3222 8.5 16.0111 8.5 15.6333C8.5 15.2556 8.62222 14.9444 8.86667 14.7C9.11111 14.4556 9.42222 14.3333 9.8 14.3333C10.1778 14.3333 10.4889 14.4556 10.7333 14.7L13.2667 17.2333Z" fill="#577FFF"></path></svg>
              </li>
              <li class="flex items-center justify-between text-sm">
                <span class="font-medium text-gray-800">Kiosk mode</span>
                <svg class="w-6 h-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 31 30" fill="none"><circle cx="15.5" cy="15" r="15" fill="#CCD8FF"></circle><path d="M13.2667 17.2333L21.1333 9.36667C21.3778 9.12222 21.6889 9 22.0667 9C22.4444 9 22.7556 9.12222 23 9.36667C23.2444 9.61111 23.3667 9.92222 23.3667 10.3C23.3667 10.6778 23.2444 10.9889 23 11.2333L14.2 20.0333C13.9333 20.3 13.6222 20.4333 13.2667 20.4333C12.9111 20.4333 12.6 20.3 12.3333 20.0333L8.86667 16.5667C8.62222 16.3222 8.5 16.0111 8.5 15.6333C8.5 15.2556 8.62222 14.9444 8.86667 14.7C9.11111 14.4556 9.42222 14.3333 9.8 14.3333C10.1778 14.3333 10.4889 14.4556 10.7333 14.7L13.2667 17.2333Z" fill="#577FFF"></path></svg>
              </li>
              <li class="flex items-center justify-between text-sm">
                <span class="font-medium text-gray-800">Password Enforcement</span>
                <svg class="w-6 h-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 31 30" fill="none"><circle cx="15.5" cy="15" r="15" fill="#CCD8FF"></circle><path d="M13.2667 17.2333L21.1333 9.36667C21.3778 9.12222 21.6889 9 22.0667 9C22.4444 9 22.7556 9.12222 23 9.36667C23.2444 9.61111 23.3667 9.92222 23.3667 10.3C23.3667 10.6778 23.2444 10.9889 23 11.2333L14.2 20.0333C13.9333 20.3 13.6222 20.4333 13.2667 20.4333C12.9111 20.4333 12.6 20.3 12.3333 20.0333L8.86667 16.5667C8.62222 16.3222 8.5 16.0111 8.5 15.6333C8.5 15.2556 8.62222 14.9444 8.86667 14.7C9.11111 14.4556 9.42222 14.3333 9.8 14.3333C10.1778 14.3333 10.4889 14.4556 10.7333 14.7L13.2667 17.2333Z" fill="#577FFF"></path></svg>
              </li>
              <li class="flex items-center justify-between text-sm text-gray-400">
                <span class="font-medium text-gray-400">Location Tracking</span>
                <svg class="w-6 h-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 31 30" fill="none"><circle cx="15.5" cy="15" r="15" fill="#FFF0F2"></circle><path d="M20.6663 21.1667L9.33301 9.83334M20.6663 9.83334L9.33301 21.1667" stroke="#FF536A" stroke-width="2.66667" stroke-linecap="round"></path></svg>
              </li>
              <li class="flex items-center justify-between text-sm text-gray-400">
                <span class="font-medium text-gray-400">Geofencing</span>
                <svg class="w-6 h-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 31 30" fill="none"><circle cx="15.5" cy="15" r="15" fill="#FFF0F2"></circle><path d="M20.6663 21.1667L9.33301 9.83334M20.6663 9.83334L9.33301 21.1667" stroke="#FF536A" stroke-width="2.66667" stroke-linecap="round"></path></svg>
              </li>
              <li class="flex items-center justify-between text-sm text-gray-400">
                <span class="font-medium text-gray-400">Realtime Location Tracking</span>
                <svg class="w-6 h-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 31 30" fill="none"><circle cx="15.5" cy="15" r="15" fill="#FFF0F2"></circle><path d="M20.6663 21.1667L9.33301 9.83334M20.6663 9.83334L9.33301 21.1667" stroke="#FF536A" stroke-width="2.66667" stroke-linecap="round"></path></svg>
              </li>
              <li class="flex items-center justify-between text-sm text-gray-400">
                <span class="font-medium text-gray-400">Anti-Theft</span>
                <svg class="w-6 h-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 31 30" fill="none"><circle cx="15.5" cy="15" r="15" fill="#FFF0F2"></circle><path d="M20.6663 21.1667L9.33301 9.83334M20.6663 9.83334L9.33301 21.1667" stroke="#FF536A" stroke-width="2.66667" stroke-linecap="round"></path></svg>
              </li>
              <li class="flex items-center justify-between text-sm text-gray-400">
                <span class="font-medium text-gray-400">Contact</span>
                <svg class="w-6 h-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 31 30" fill="none"><circle cx="15.5" cy="15" r="15" fill="#FFF0F2"></circle><path d="M20.6663 21.1667L9.33301 9.83334M20.6663 9.83334L9.33301 21.1667" stroke="#FF536A" stroke-width="2.66667" stroke-linecap="round"></path></svg>
              </li>
            </ul>
          </div>

          <div class="mt-8 pt-6 border-t border-gray-100">
            <a href="{{ localized_url('/free-trial') }}" class="block w-full py-3 px-4 rounded-xl text-center text-sm font-semibold text-brand-blue border border-brand-blue hover:bg-brand-blue hover:text-white transition-all">Get Gold</a>
          </div>
        </div>

      </div>
    </section>

    <!-- ==================== ADVANCED ADDONS ==================== -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <div class="bg-gray-50/70 border border-gray-100 rounded-3xl p-8 sm:p-12">
        <h3 class="text-xl sm:text-2xl font-extrabold text-brand-dark text-center mb-10">
          {{ app()->getLocale() === 'id' ? 'Tingkatkan Kemampuan HMS Anda dengan Fitur Tambahan' : 'Enhance Your HMS with Advanced Features' }}
        </h3>
        
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
          
          <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex items-center gap-4 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-xl bg-blue-50 text-brand-blue flex items-center justify-center flex-shrink-0">
              <svg class="w-8 h-8" viewBox="0 0 46 46" fill="currentColor">
                <path d="M7.73 9.75C8.06 8.57 8.77 7.52 9.75 6.78C10.73 6.04 11.93 5.64 13.16 5.64H31.95C33.18 5.64 34.38 6.04 35.36 6.78C36.34 7.52 37.05 8.57 37.38 9.75L42.06 26.38C42.31 27.25 42.35 28.16 42.18 29.05C42.01 29.94 41.64 30.78 41.09 31.51C40.54 32.23 39.83 32.81 39.02 33.21C38.21 33.62 37.32 33.83 36.41 33.83H19.74V31.01H36.41C36.88 31.01 37.35 30.9 37.77 30.69C38.19 30.48 38.55 30.18 38.84 29.8C39.12 29.43 39.32 28.99 39.4 28.53C39.49 28.07 39.47 27.59 39.34 27.14L34.66 10.51C34.5 9.92 34.14 9.4 33.65 9.03C33.17 8.66 32.57 8.46 31.96 8.46H13.16C12.54 8.46 11.94 8.66 11.45 9.03C10.96 9.4 10.61 9.92 10.44 10.51L9.44 14.09H7.05C6.86 14.09 6.68 14.1 6.5 14.11L7.73 9.75ZM19.6 39.46H32.42C32.8 39.46 33.16 39.31 33.42 39.05C33.68 38.79 33.83 38.43 33.83 38.05C33.83 37.68 33.68 37.32 33.42 37.06C33.16 36.79 32.8 36.64 32.42 36.64H19.74V38.05C19.74 38.54 19.69 39.01 19.6 39.46ZM9.87 26.78C10.43 26.78 10.97 26.56 11.36 26.16C11.76 25.76 11.98 25.22 11.98 24.66C11.98 24.1 11.76 23.57 11.36 23.17C10.97 22.77 10.43 22.55 9.87 22.55C9.31 22.55 8.77 22.77 8.37 23.17C7.98 23.57 7.75 24.1 7.75 24.66C7.75 25.22 7.98 25.76 8.37 26.16C8.77 26.56 9.31 26.78 9.87 26.78ZM2.82 21.14C2.82 20.02 3.26 18.94 4.06 18.15C4.85 17.36 5.93 16.91 7.05 16.91H12.69C13.81 16.91 14.88 17.36 15.68 18.15C16.47 18.94 16.91 20.02 16.91 21.14V38.05C16.91 39.17 16.47 40.25 15.68 41.04C14.88 41.84 13.81 42.28 12.69 42.28H7.05C6.49 42.28 5.94 42.17 5.43 41.96C4.92 41.75 4.45 41.44 4.06 41.04C3.66 40.65 3.35 40.19 3.14 39.67C2.93 39.16 2.82 38.61 2.82 38.05V21.14ZM7.05 19.73C6.67 19.73 6.31 19.88 6.05 20.14C5.79 20.41 5.64 20.77 5.64 21.14V38.05C5.64 38.43 5.79 38.79 6.05 39.05C6.31 39.31 6.67 39.46 7.05 39.46H12.69C13.06 39.46 13.42 39.31 13.68 39.05C13.95 38.79 14.1 38.43 14.1 38.05V21.14C14.1 20.77 13.95 20.41 13.68 20.14C13.42 19.88 13.06 19.73 12.69 19.73H7.05Z"/>
              </svg>
            </div>
            <div>
              <h4 class="font-bold text-gray-800 text-base">Remote Device</h4>
              <p class="text-xs text-gray-500">{{ app()->getLocale() === 'id' ? 'Kendali jarak jauh & penanganan masalah langsung' : 'Live remote control & troubleshooting' }}</p>
            </div>
          </div>

          <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex items-center gap-4 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-xl bg-blue-50 text-brand-blue flex items-center justify-center flex-shrink-0">
              <svg class="w-8 h-8" viewBox="0 0 46 46" fill="currentColor">
                <path d="M22.55 2.82C25.58 2.82 28.57 3.52 31.29 4.86C34.01 6.2 36.38 8.15 38.22 10.56C40.06 12.97 41.32 15.77 41.91 18.74C42.49 21.72 42.38 24.79 41.59 27.71C40.8 30.64 39.34 33.34 37.33 35.61C35.32 37.89 32.82 39.66 30.01 40.81C27.21 41.96 24.17 42.44 21.15 42.23C18.13 42.01 15.19 41.1 12.58 39.57L4.67 42.21C4.43 42.29 4.16 42.3 3.9 42.24C3.65 42.18 3.41 42.05 3.23 41.87C3.04 41.68 2.91 41.45 2.85 41.19C2.79 40.94 2.81 40.67 2.89 40.42L5.52 32.51C3.77 29.52 2.84 26.11 2.82 22.64C2.8 19.16 3.71 15.75 5.43 12.73C7.16 9.72 9.65 7.22 12.66 5.48C15.66 3.74 19.08 2.82 22.55 2.82ZM23.96 25.37H15.5V28.18H23.96V25.37ZM29.59 16.91H15.5V19.73H29.59V16.91Z"/>
              </svg>
            </div>
            <div>
              <h4 class="font-bold text-gray-800 text-base">HMS Chat</h4>
              <p class="text-xs text-gray-500">{{ app()->getLocale() === 'id' ? 'Pesan enterprise end-to-end yang aman' : 'Secure end-to-end enterprise messaging' }}</p>
            </div>
          </div>

          <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex items-center gap-4 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-xl bg-blue-50 text-brand-blue flex items-center justify-center flex-shrink-0">
              <svg class="w-8 h-8" viewBox="0 0 51 51" fill="currentColor">
                <path d="M25.4 33.18C26.43 33.13 27.18 32.75 27.66 32.07L38.82 16.51L23.18 27.59C22.47 28.07 22.07 28.8 21.99 29.8C21.91 30.8 22.2 31.63 22.86 32.29C23.52 32.95 24.37 33.24 25.4 33.18ZM25.5 10.63C27.45 10.63 29.23 10.86 30.83 11.34C32.44 11.81 34.04 12.54 35.63 13.52L33.67 14.84C32.42 14.16 31.13 13.64 29.79 13.28C28.45 12.93 27.02 12.75 25.5 12.75C20.79 12.75 16.78 14.41 13.47 17.72C10.15 21.03 8.5 25.04 8.5 29.75C8.5 31.24 8.7 32.71 9.11 34.16C9.52 35.61 10.1 36.98 10.84 38.25H40.16C40.98 36.9 41.57 35.51 41.94 34.05C42.32 32.6 42.5 31.1 42.5 29.54C42.5 28.26 42.34 26.92 42.01 25.51C41.68 24.1 41.16 22.79 40.45 21.58L41.77 19.62C42.81 21.4 43.54 23.06 43.97 24.63C44.4 26.19 44.62 27.82 44.63 29.51C44.63 31.34 44.43 33.05 44.02 34.63C43.6 36.21 42.96 37.81 42.08 39.42C41.91 39.7 41.65 39.93 41.31 40.11C40.96 40.29 40.58 40.38 40.16 40.38H10.84C10.45 40.38 10.09 40.28 9.75 40.09C9.42 39.9 9.14 39.62 8.92 39.26C8.21 38.02 7.61 36.62 7.12 35.06C6.62 33.5 6.38 31.73 6.38 29.75C6.38 27.14 6.87 24.67 7.86 22.35C8.86 20.02 10.21 17.99 11.92 16.25C13.64 14.52 15.66 13.14 18 12.13C20.34 11.13 22.84 10.63 25.5 10.63Z"/>
              </svg>
            </div>
            <div>
              <h4 class="font-bold text-gray-800 text-base">Speed Tracker</h4>
              <p class="text-xs text-gray-500">{{ app()->getLocale() === 'id' ? 'Telemetri armada & pemantauan batas kecepatan' : 'Fleet telemetry & over-speed telemetry' }}</p>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- ==================== BOTTOM CTA BANNER ==================== -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
      <div class="relative overflow-hidden rounded-3xl bg-cover bg-center bg-no-repeat p-8 sm:p-12 text-white shadow-2xl" style="background-image: url('{{ asset('wp-content/uploads/2024/09/home_wanita_bg-jpg.webp') }}');">
        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
          <div class="space-y-2 text-center md:text-left">
            <h3 class="text-2xl sm:text-3xl font-extrabold tracking-tight">{{ app()->getLocale() === 'id' ? 'Temukan Paket HMS yang Tepat untuk Bisnis Anda' : 'Find the Right HMS Package for Your Business' }}</h3>
            <p class="text-sm sm:text-base text-blue-100 max-w-xl">{{ app()->getLocale() === 'id' ? 'Jelajahi pilihan terbaik yang sesuai dengan kebutuhan operasional Anda.' : 'Explore the best fit for your operational needs.' }}</p>
          </div>
          <div class="flex flex-wrap items-center gap-4 flex-shrink-0">
            <a href="{{ localized_url('/free-trial') }}" class="btn-white px-8 py-3.5 text-sm font-bold shadow-lg hover:shadow-xl hover:scale-105 transition-all">{{ app()->getLocale() === 'id' ? 'Ajukan Demo' : 'Book A Demo' }}</a>
            <a href="{{ localized_url('/our-solutions') }}" class="px-6 py-3.5 rounded-full border-2 border-white/80 bg-white/10 backdrop-blur-md text-white font-bold text-sm hover:bg-white hover:text-brand-dark transition-all">{{ app()->getLocale() === 'id' ? 'Jelajahi Solusi' : 'Explore Solutions' }}</a>
          </div>
        </div>
      </div>
    </section>

@endsection
