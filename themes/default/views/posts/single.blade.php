@extends('default::layouts.app')

@section('title', $post->title . ' - Helios Mobility Suite')
@section('meta_description', Str::limit(strip_tags($post->excerpt ?: $post->content), 160))

@php
    $currentLocale = app()->getLocale();
    $rawContent = $post->content ?? '';
    
    // Parse H2 and H3 for Table of Contents
    $toc = [];
    $index = 1;
    $processedContent = preg_replace_callback('/<h([2-3])([^>]*)>(.*?)<\/h\1>/is', function($matches) use (&$toc, &$index) {
        $level = (int)$matches[1];
        $attributes = $matches[2];
        $rawText = str_replace('&nbsp;', ' ', strip_tags($matches[3]));
        $cleanText = trim(preg_replace('/\s+/', ' ', $rawText));
        
        // Skip empty headings
        if (empty($cleanText)) {
            return $matches[0];
        }
        
        $slug = \Illuminate\Support\Str::slug($cleanText);
        if (empty($slug)) {
            $slug = 'heading-' . $index;
        }
        $anchorId = $slug . '-' . $index;
        $index++;
        
        $toc[] = [
            'level' => $level,
            'title' => $cleanText,
            'id' => $anchorId,
        ];
        
        // If attributes already contain an id, use existing id
        if (preg_match('/\bid=["\'](.*?)["\']/i', $attributes, $idMatch)) {
            $anchorId = $idMatch[1];
            $toc[count($toc) - 1]['id'] = $anchorId;
            return "<h{$level}{$attributes} class=\"scroll-mt-24\">{$matches[3]}</h{$level}>";
        }
        
        return "<h{$level}{$attributes} id=\"{$anchorId}\" class=\"scroll-mt-24\">{$matches[3]}</h{$level}>";
    }, $rawContent);
@endphp

@section('content')
    <!-- Breadcrumb -->
    <nav class="bg-gray-50/70 border-b border-gray-100 py-3.5" aria-label="Breadcrumb">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <ol class="flex items-center space-x-2 text-xs sm:text-sm text-gray-500 overflow-x-auto whitespace-nowrap py-1">
          <li>
            <a href="{{ localized_url('/') }}" class="hover:text-brand-blue transition-colors flex items-center gap-1">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
              <span>{{ $currentLocale === 'id' ? 'Beranda' : 'Home' }}</span>
            </a>
          </li>
          <li><span>/</span></li>
          <li>
            <a href="{{ function_exists('localized_url') ? localized_url('/insights') : url('/insights') }}" class="hover:text-brand-blue transition-colors">
              {{ $currentLocale === 'id' ? 'Wawasan' : 'Insights' }}
            </a>
          </li>
          <li><span>/</span></li>
          <li class="font-medium text-brand-blue truncate max-w-[200px] sm:max-w-md" aria-current="page">{{ $post->title }}</li>
        </ol>
      </div>
    </nav>

    <!-- Article Header -->
    <header class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 sm:pt-14 pb-4">
      <div class="space-y-4">
        <div>
          @if($post->categories->first())
            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-blue-50 text-brand-blue">
              {{ $post->categories->first()->name }}
            </span>
          @else
            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-blue-50 text-brand-blue">
              Enterprise MDM
            </span>
          @endif
        </div>
        <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-gray-900 leading-tight tracking-tight">
          {{ $post->title }}
        </h1>
        
        <!-- Author & Date Metadata -->
        <div class="flex flex-wrap items-center justify-between gap-4 py-4 border-y border-gray-100 text-sm text-gray-500">
          <div class="flex items-center gap-3">
            <img src="{{ asset('wp-content/uploads/avatar-default.png') }}" alt="{{ $post->author?->name ?? 'Helios Mobility' }}" class="w-11 h-11 rounded-full object-cover shadow-sm border border-gray-100" />
            <div>
              <p class="font-bold text-gray-900 leading-tight">{{ $post->author?->name ?? 'Helios Mobility Editorial' }}</p>
              <p class="text-xs text-gray-400">Content Writer • CTI Group</p>
            </div>
          </div>

          <div class="flex items-center gap-4 text-xs">
            <span class="flex items-center gap-1.5">
              <svg class="w-4 h-4 text-brand-blue" viewBox="0 0 25 25" fill="none"><path d="M5.21 22.92C4.64 22.92 4.14 22.71 3.74 22.3C3.33 21.9 3.12 21.41 3.13 20.83V6.25C3.13 5.68 3.33 5.19 3.74 4.78C4.15 4.37 4.64 4.17 5.21 4.17H6.25V3.12C6.25 2.83 6.35 2.58 6.55 2.38C6.75 2.18 7 2.08 7.29 2.08C7.59 2.08 7.83 2.18 8.03 2.38C8.23 2.58 8.33 2.83 8.33 3.12V4.17H16.67V3.12C16.67 2.83 16.77 2.58 16.97 2.38C17.17 2.18 17.41 2.08 17.71 2.08C18 2.08 18.25 2.18 18.45 2.38C18.65 2.58 18.75 2.83 18.75 3.12V4.17H19.79C20.36 4.17 20.86 4.37 21.26 4.78C21.67 5.19 21.88 5.68 21.88 6.25V20.83C21.88 21.41 21.67 21.9 21.26 22.31C20.85 22.71 20.36 22.92 19.79 22.92H5.21ZM5.21 20.83H19.79V10.42H5.21V20.83ZM5.21 8.33H19.79V6.25H5.21V8.33Z" fill="currentColor"/></svg>
              <span>{{ $post->published_at ? $post->published_at->locale($currentLocale)->translatedFormat('F d, Y') : $post->created_at->locale($currentLocale)->translatedFormat('F d, Y') }}</span>
            </span>
            <span>•</span>
            <span class="flex items-center gap-1.5">
              <svg class="w-4 h-4 text-brand-blue" viewBox="0 0 512 512" fill="currentColor"><path d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8zm0 448c-110.5 0-200-89.5-200-200S145.5 56 256 56s200 89.5 200 200-89.5 200-200 200zm61.8-104.4l-84.9-61.7c-3.1-2.3-4.9-5.9-4.9-9.7V116c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v141.7l66.8 48.6c5.4 3.9 6.5 11.4 2.6 16.8L334.6 349c-3.9 5.3-11.4 6.5-16.8 2.6z"/></svg>
              <span>{{ $post->getReadingTime($currentLocale) }} min read</span>
            </span>
          </div>
        </div>
      </div>
    </header>

    @if($post->featured_image)
      <!-- Featured Image -->
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 my-8">
        <div class="relative rounded-3xl overflow-hidden shadow-xl aspect-[16/9] bg-gray-100 border border-gray-100">
          <img src="{{ asset($post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover" />
        </div>
      </div>
    @endif

    <!-- Content & Sidebar -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      
      <!-- Top Row: Article Content + Sticky Sidebar (Sticky until article text finishes) -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 relative items-stretch">

        <!-- Main Column (Article Body Only) -->
        <article class="lg:col-span-8 space-y-6 min-w-0" id="article-content-wrapper">
          <div class="article-body prose prose-lg max-w-none text-gray-700 leading-relaxed space-y-6 [&>h2]:text-2xl [&>h2]:font-extrabold [&>h2]:text-brand-dark [&>h2]:pt-4 [&>h3]:text-xl [&>h3]:font-bold [&>h3]:text-brand-dark [&>h3]:pt-2 [&>ul]:list-disc [&>ul]:pl-6 [&>ul]:space-y-2 [&>ol]:list-decimal [&>ol]:pl-6 [&>ol]:space-y-2 [&>p]:leading-relaxed [&_a]:text-brand-blue [&_a]:underline [&_img]:rounded-2xl [&_img]:my-6 [&_img]:shadow-md">
            {!! $processedContent !!}
          </div>
        </article>

        <!-- Sidebar Column (Strictly bound to article text height) -->
        <aside class="lg:col-span-4 relative self-stretch" id="article-sticky-sidebar">
          <div class="sticky top-24 space-y-6 pb-6" style="position: -webkit-sticky; position: sticky; top: 96px; z-index: 20;">
            
            <!-- Table of Contents (Sticky) -->
            @if(count($toc) > 0)
              <div class="bg-white rounded-2xl p-6 border border-gray-200/90 shadow-md transition-all" id="table-of-contents-box">
                <div class="flex items-center justify-between pb-3.5 border-b border-gray-100 mb-4">
                  <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-brand-blue flex items-center justify-center">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h7"></path>
                      </svg>
                    </div>
                    <h4 class="font-extrabold text-gray-900 text-sm tracking-wide">
                      {{ $currentLocale === 'id' ? 'Daftar Isi Konten' : 'Table of Contents' }}
                    </h4>
                  </div>
                  <span class="text-[11px] font-bold text-gray-400 bg-gray-100 px-2.5 py-0.5 rounded-full">
                    {{ count($toc) }}
                  </span>
                </div>
                <nav id="toc-nav-container" class="max-h-[320px] overflow-y-auto pr-2 space-y-1.5 text-xs text-gray-600 custom-scrollbar">
                  @foreach($toc as $item)
                    <a href="#{{ $item['id'] }}" 
                       data-id="{{ $item['id'] }}"
                       class="toc-link block py-2 rounded-r-xl transition-all duration-150 {{ $item['level'] === 3 ? 'is-h3 text-gray-500 font-normal hover:text-brand-blue hover:bg-blue-50/50' : 'is-h2 font-semibold text-gray-800 hover:text-brand-blue hover:bg-blue-50/50' }}">
                      <span class="line-clamp-2 leading-relaxed">{{ $item['title'] }}</span>
                    </a>
                  @endforeach
                </nav>
              </div>
            @endif

            <!-- CTA Card (Experience Helios Mobility Suite) -->
            <div class="rounded-3xl p-6 sm:p-7 shadow-xl relative overflow-hidden" 
                 style="background: linear-gradient(135deg, #0b2239 0%, #004080 50%, #0066cc 100%) !important; color: #ffffff !important;">
              <!-- Background glow -->
              <div class="absolute -right-8 -bottom-8 w-36 h-36 rounded-full bg-white/10 blur-xl pointer-events-none"></div>
              
              <div class="relative z-10 space-y-4">
                <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider text-white" 
                      style="background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(8px); border: 1px solid rgba(255, 255, 255, 0.3);">
                  {{ $currentLocale === 'id' ? 'Coba Gratis' : 'Try Free' }}
                </span>
                
                <h2 class="text-xl font-extrabold leading-snug" style="color: #ffffff !important; margin: 0;">
                  {{ $currentLocale === 'id' ? 'Rasakan Kemudahan Helios Mobility Suite Sekarang!' : 'Experience Helios Mobility Suite Today' }}
                </h2>
                
                <p class="text-xs sm:text-sm leading-relaxed" style="color: #e2e8f0 !important; margin: 0;">
                  {{ $currentLocale === 'id' 
                      ? 'Kendalikan armada perangkat seluler Anda dengan pemantauan real-time, penegakan kebijakan, dan mode kios yang mulus.' 
                      : 'Take control of your mobile device fleet with real-time tracking, policy enforcement, and seamless kiosk control.' }}
                </p>
                
                <a href="{{ function_exists('localized_url') ? localized_url('/free-trial') : localized_url('/free-trial') }}" 
                   class="block text-center py-3 px-6 font-bold rounded-xl text-sm transition-all shadow-lg hover:shadow-2xl hover:scale-[1.02] transform"
                   style="background-color: #ffffff !important; color: #0066cc !important; text-decoration: none;">
                  {{ $currentLocale === 'id' ? 'Klaim Uji Coba Gratis →' : 'Claim Free Trial →' }}
                </a>
              </div>
            </div>

          </div>
        </aside>

      </div>

      <!-- Bottom Navigation (Prev & Next Article) -->
      <div class="pt-10 mt-12 border-t border-gray-100">
        @php
          $publishedAt = $post->published_at ?? $post->created_at;
          $prevPost = \Plugins\Posts\Models\Post::published()
              ->where(function($q) use ($post, $publishedAt) {
                  $q->where('published_at', '<', $publishedAt)
                    ->orWhere(function($sub) use ($post, $publishedAt) {
                        $sub->where('published_at', $publishedAt)->where('id', '<', $post->id);
                    });
              })
              ->orderBy('published_at', 'desc')
              ->orderBy('id', 'desc')
              ->first();

          $nextPost = \Plugins\Posts\Models\Post::published()
              ->where(function($q) use ($post, $publishedAt) {
                  $q->where('published_at', '>', $publishedAt)
                    ->orWhere(function($sub) use ($post, $publishedAt) {
                        $sub->where('published_at', $publishedAt)->where('id', '>', $post->id);
                    });
              })
              ->orderBy('published_at', 'asc')
              ->orderBy('id', 'asc')
              ->first();
        @endphp

        <div class="flex flex-col sm:flex-row items-stretch justify-between gap-4">
          @if($prevPost)
            <a href="{{ $prevPost->getUrl($currentLocale) }}" class="group flex items-center gap-3.5 p-4 rounded-2xl border border-gray-200/90 bg-white hover:border-brand-blue hover:shadow-md transition-all flex-1">
              <div class="w-10 h-10 rounded-xl bg-blue-50 text-brand-blue flex items-center justify-center shrink-0 group-hover:bg-brand-blue group-hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
              </div>
              <div class="overflow-hidden text-left">
                <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider block mb-0.5">
                  {{ $currentLocale === 'id' ? '← Artikel Sebelumnya' : '← Previous Article' }}
                </span>
                <span class="text-xs sm:text-sm font-bold text-gray-800 group-hover:text-brand-blue transition-colors line-clamp-1">
                  {{ $prevPost->getTranslation('title', $currentLocale) ?: $prevPost->title }}
                </span>
              </div>
            </a>
          @else
            <div class="hidden sm:block flex-1"></div>
          @endif

          @if($nextPost)
            <a href="{{ $nextPost->getUrl($currentLocale) }}" class="group flex items-center justify-between sm:justify-end gap-3.5 p-4 rounded-2xl border border-gray-200/90 bg-white hover:border-brand-blue hover:shadow-md transition-all flex-1 text-left sm:text-right">
              <div class="overflow-hidden sm:order-1">
                <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider block mb-0.5">
                  {{ $currentLocale === 'id' ? 'Artikel Selanjutnya →' : 'Next Article →' }}
                </span>
                <span class="text-xs sm:text-sm font-bold text-gray-800 group-hover:text-brand-blue transition-colors line-clamp-1">
                  {{ $nextPost->getTranslation('title', $currentLocale) ?: $nextPost->title }}
                </span>
              </div>
              <div class="w-10 h-10 rounded-xl bg-blue-50 text-brand-blue flex items-center justify-center shrink-0 group-hover:bg-brand-blue group-hover:text-white transition-colors sm:order-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
              </div>
            </a>
          @endif
        </div>
      </div>

      <!-- Recent Insights Section -->
      @php
          $recentPosts = \Plugins\Posts\Models\Post::published()
              ->where('id', '!=', $post->id)
              ->latest('published_at')
              ->take(3)
              ->get();
      @endphp
      @if($recentPosts->isNotEmpty())
        <div class="pt-16 mt-16 border-t border-gray-100">
          <div class="flex items-center justify-between mb-8">
            <div>
              <span class="text-xs font-bold text-brand-blue uppercase tracking-wider block mb-1">
                {{ $currentLocale === 'id' ? 'Eksplorasi Lebih Lanjut' : 'Explore More' }}
              </span>
              <h3 class="text-2xl font-extrabold text-brand-dark">
                {{ $currentLocale === 'id' ? 'Wawasan & Berita Terbaru' : 'Recent Insights & News' }}
              </h3>
            </div>
            <a href="{{ function_exists('localized_url') ? localized_url('/insights') : url('/insights') }}" class="text-xs sm:text-sm font-semibold text-brand-blue hover:underline flex items-center gap-1">
              <span>{{ $currentLocale === 'id' ? 'Lihat Semua' : 'View All' }}</span>
              <span>→</span>
            </a>
          </div>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($recentPosts as $recent)
              @php
                $recTitle = $recent->getTranslation('title', $currentLocale) ?: $recent->title;
                $recUrl = $recent->getUrl($currentLocale);
                $recDate = $recent->published_at ? $recent->published_at->locale($currentLocale)->translatedFormat('d F Y') : $recent->created_at->locale($currentLocale)->translatedFormat('d F Y');
                $recImg = asset('wp-content/uploads/2026/10/Helios-Mobility-Suite-Mobile-Device-Management-untuk-Operasional-Pertambangan-1024x576.webp');
                if (!empty($recent->featured_image)) {
                    if (str_starts_with($recent->featured_image, 'http://') || str_starts_with($recent->featured_image, 'https://')) {
                        $recImg = $recent->featured_image;
                    } elseif (str_starts_with($recent->featured_image, 'wp-content/') || str_starts_with($recent->featured_image, 'themes/') || str_starts_with($recent->featured_image, 'storage/')) {
                        $recImg = asset($recent->featured_image);
                    } else {
                        $recImg = asset('storage/' . $recent->featured_image);
                    }
                }
              @endphp
              <article class="bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col group">
                <a href="{{ $recUrl }}" class="block overflow-hidden relative aspect-[16/9] bg-gray-100">
                  <img src="{{ $recImg }}" alt="{{ $recTitle }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />
                </a>
                <div class="p-5 flex-1 flex flex-col justify-between space-y-3">
                  <div>
                    <span class="text-[11px] font-semibold text-gray-400 block mb-1.5">{{ $recDate }}</span>
                    <h4 class="text-sm font-bold text-brand-dark group-hover:text-brand-blue transition-colors line-clamp-2 leading-snug">
                      <a href="{{ $recUrl }}">{{ $recTitle }}</a>
                    </h4>
                  </div>
                  <a href="{{ $recUrl }}" class="text-xs font-bold text-brand-blue hover:underline inline-flex items-center gap-1">
                    {{ $currentLocale === 'id' ? 'Baca selengkapnya →' : 'Read more →' }}
                  </a>
                </div>
              </article>
            @endforeach
          </div>
        </div>
      @endif

    </div>

    <!-- Styles for Table of Contents & Scrollbar -->
    <style>
      html {
        scroll-behavior: smooth;
      }
      .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
      }
      .custom-scrollbar::-webkit-scrollbar-track {
        background: #f8fafc;
        border-radius: 4px;
      }
      .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
      }
      .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
      }
      
      /* Table of Contents Link Styles */
      .toc-link {
        padding-top: 0.5rem;
        padding-bottom: 0.5rem;
        padding-left: 1.15rem !important; /* Generous breathing room (approx 18px) from left indicator line */
        padding-right: 0.85rem;
        border-left: 3px solid transparent;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
      }
      .toc-link.is-h3 {
        margin-left: 1.1rem;
        padding-left: 1rem !important; /* Comfortable spacing for sub-headings */
        border-left: 2px solid #e2e8f0;
      }
      .toc-link.is-h3:hover {
        border-left-color: #93c5fd;
      }
      .toc-link:hover {
        background-color: #f8fafc;
        color: #0066cc;
      }
      
      /* Active Marker in Table of Contents */
      .toc-link.active-toc {
        background-color: #eff6ff !important;
        color: #0066cc !important;
        font-weight: 700 !important;
        border-left: 3px solid #0066cc !important;
        padding-left: 1.15rem !important;
        box-shadow: 0 1px 3px 0 rgba(0, 102, 204, 0.08) !important;
      }
      .toc-link.is-h3.active-toc {
        border-left: 3px solid #0066cc !important;
        padding-left: 1rem !important;
      }
      .toc-link.active-toc span {
        color: #0066cc !important;
        font-weight: 700 !important;
      }
    </style>

    <!-- Smooth Scrolling & Interactive ScrollSpy Script for Table of Contents -->
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        const tocLinks = document.querySelectorAll('.toc-link');
        const tocContainer = document.getElementById('toc-nav-container');
        if (!tocLinks.length) return;

        const headingElements = [];
        tocLinks.forEach(link => {
          const targetId = link.getAttribute('data-id') || link.getAttribute('href').replace('#', '');
          const el = document.getElementById(targetId);
          if (el) {
            headingElements.push({ id: targetId, element: el, link: link });
          }

          link.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.getElementById(targetId);
            if (target) {
              const yOffset = -95;
              const y = target.getBoundingClientRect().top + window.pageYOffset + yOffset;
              window.scrollTo({ top: y, behavior: 'smooth' });
              history.pushState(null, null, '#' + targetId);
              setActive(targetId);
            }
          });
        });

        if (!headingElements.length) return;

        function setActive(activeId) {
          let activeLink = null;
          headingElements.forEach(item => {
            if (item.id === activeId) {
              item.link.classList.add('active-toc');
              activeLink = item.link;
            } else {
              item.link.classList.remove('active-toc');
            }
          });

          // Auto-scroll TOC container so the active heading is kept in view
          if (tocContainer && activeLink) {
            const cTop = tocContainer.scrollTop;
            const cBottom = cTop + tocContainer.clientHeight;
            const lTop = activeLink.offsetTop - tocContainer.offsetTop;
            const lBottom = lTop + activeLink.offsetHeight;

            if (lTop < cTop || lBottom > cBottom) {
              tocContainer.scrollTo({
                top: lTop - (tocContainer.clientHeight / 2) + (activeLink.offsetHeight / 2),
                behavior: 'smooth'
              });
            }
          }
        }

        let ticking = false;
        function updateScrollSpy() {
          const scrollPos = window.pageYOffset || document.documentElement.scrollTop;
          const windowHeight = window.innerHeight;
          const docHeight = document.documentElement.scrollHeight;

          // 1. If reached bottom of the page, highlight the last heading
          if (windowHeight + scrollPos >= docHeight - 80) {
            setActive(headingElements[headingElements.length - 1].id);
            return;
          }

          // 2. Find currently visible section (trigger line at 130px from viewport top)
          const offsetThreshold = 130;
          let currentId = headingElements[0].id;
          let found = false;

          for (let i = 0; i < headingElements.length; i++) {
            const rect = headingElements[i].element.getBoundingClientRect();
            if (rect.top <= offsetThreshold) {
              currentId = headingElements[i].id;
              found = true;
            } else {
              break;
            }
          }

          if (found) {
            setActive(currentId);
          } else if (scrollPos < 150) {
            setActive(headingElements[0].id);
          }
        }

        window.addEventListener('scroll', function () {
          if (!ticking) {
            window.requestAnimationFrame(function () {
              updateScrollSpy();
              ticking = false;
            });
            ticking = true;
          }
        }, { passive: true });

        // Run once on initial load
        updateScrollSpy();
      });
    </script>
@endsection
