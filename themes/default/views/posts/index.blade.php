@extends('default::layouts.app')

@section('title', 'Insights - Helios Mobility Suite')
@section('meta_description', app()->getLocale() === 'id' ? 'Temukan informasi terbaru, tren industri, dan berbagai wawasan mendalam seputar solusi Mobile Device Management (MDM) untuk mendukung pengelolaan perangkat perusahaan.' : 'Discover the latest information, industry trends, and in-depth insights on Mobile Device Management (MDM) solutions to support enterprise device management.')

@section('content')
    <!-- Hero Banner -->
    <section class="relative overflow-hidden bg-cover bg-center bg-no-repeat pt-14 pb-12 lg:pt-20 lg:pb-16 text-center" style="background-image: url('{{ asset('wp-content/uploads/2024/09/Group-1896-1-jpg.webp') }}');">
      <div class="max-w-4xl mx-auto px-4 sm:px-6">
        <div class="inline-block mb-3">
          <span class="hms-badge-white">{{ app()->getLocale() === 'id' ? 'Artikels & Updates' : 'Articles & Updates' }}</span>
        </div>
        <h1 class="text-4xl sm:text-5xl font-extrabold text-white tracking-tight mb-4">{{ app()->getLocale() === 'id' ? 'Wawasan' : 'Insights' }}</h1>
        <p class="text-base sm:text-lg text-blue-100 max-w-2xl mx-auto">
          {{ app()->getLocale() === 'id' ? 'Temukan informasi terbaru, tren industri, dan berbagai wawasan mendalam seputar solusi Mobile Device Management (MDM) untuk mendukung pengelolaan perangkat perusahaan.' : 'Discover the latest information, industry trends, and in-depth insights on Mobile Device Management (MDM) solutions to support enterprise device management.' }}
        </p>
      </div>
    </section>



    <!-- Blog Posts Grid -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 lg:pt-16 pb-20">
      @if($posts->count())
        <div id="insights-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          @foreach($posts as $post)
            <article class="insight-card group bg-white rounded-3xl border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col overflow-hidden">
              <div class="relative overflow-hidden aspect-[16/9] bg-gray-100">
                @php
                    $img = $post->featured_image ? asset($post->featured_image) : asset('wp-content/uploads/2024/09/bannerdesktop.webp');
                @endphp
                <img src="{{ $img }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy" />

              </div>
              <div class="p-6 sm:p-7 flex-1 flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                  <div class="flex items-center gap-3 text-xs text-gray-400 font-medium">
                    <span class="flex items-center gap-1">
                      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                      {{ $post->published_at ? $post->published_at->format('d M Y') : $post->created_at->format('d M Y') }}
                    </span>
                    <span>•</span>
                    <span class="flex items-center gap-1">
                      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                      {{ app()->getLocale() === 'id' ? '3 Menit Membaca' : '3 Min Read' }}
                    </span>
                  </div>
                  <h2 class="text-lg sm:text-xl font-bold text-gray-900 group-hover:text-brand-blue transition-colors line-clamp-2 leading-snug">
                    <a href="{{ $post->getUrl() }}">{{ $post->title }}</a>
                  </h2>
                  <p class="text-sm text-gray-500 line-clamp-3 leading-relaxed">
                    {{ Str::limit(strip_tags($post->excerpt ?: $post->content), 140) }}
                  </p>
                </div>
                <div class="pt-2 border-t border-gray-100 flex items-center justify-between">
                  <a href="{{ $post->getUrl() }}" class="inline-flex items-center gap-2 text-sm font-semibold text-brand-blue hover:text-brand-darkBlue transition-colors group/btn">
                    <span>{{ app()->getLocale() === 'id' ? 'Baca Artikel Lengkap' : 'Read Full Article' }}</span>
                    <svg class="w-4 h-4 transition-transform group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                  </a>
                </div>
              </div>
            </article>
          @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-12 flex justify-center">
          {{ $posts->links() }}
        </div>
      @else
        <div class="text-center py-16 bg-gray-50 rounded-3xl p-8 border border-gray-100">
          <p class="text-gray-500 font-medium">{{ app()->getLocale() === 'id' ? 'Tidak ada artikel yang ditemukan.' : 'No articles found.' }}</p>
          <a href="{{ localized_url('/insights') }}" class="btn-primary inline-block px-6 py-2.5 text-xs font-semibold mt-4">{{ app()->getLocale() === 'id' ? 'Lihat Semua Artikel' : 'View All Articles' }}</a>
        </div>
      @endif
    </section>
@endsection
