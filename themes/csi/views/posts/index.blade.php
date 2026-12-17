@extends('csi::layouts.app')

@php
    $locale = app()->getLocale();
    $isId = $locale === 'id';
    $postsActive = function_exists('is_plugin_active') && is_plugin_active('posts') && class_exists(\Plugins\Posts\Models\Category::class);

    $heroTitle = t('blog_page.hero_title', $isId ? 'Wawasan & Berita Industri' : 'Insights & Industry Updates');
    $heroSubtitle = t('blog_page.hero_subtitle', $isId
        ? 'Tetap terinformasi dengan tren terbaru, analisis ahli, dan berita terkini dari ekosistem distribusi solusi IT perusahaan.'
        : 'Stay informed with the latest trends, expert analyses, and news from the forefront of the IT distribution landscape.');
    $allLabel = t('blog_page.all_categories', $isId ? 'Semua' : 'All');
    $readMoreLabel = t('blog_page.read_more', $isId ? 'Selengkapnya' : 'Read More');

    $archiveBaseUrl = $postsActive
        ? localized_url('/'.\Plugins\Posts\Models\Setting::getArchiveSlug($locale), $locale)
        : localized_url('/news-blog', $locale);

    // Order categories to match Figma 496:8872 first, then any remaining active categories
    $figmaOrder = ['news', 'infrastructure', 'cloud', 'data-platform', 'security', 'services', 'ai'];
    $categoriesList = $postsActive
        ? \Plugins\Posts\Models\Category::query()
            ->where('slug', '!=', 'uncategorized')
            ->get()
            ->sortBy(function ($cat) use ($figmaOrder) {
                $idx = array_search(strtolower((string) $cat->slug), $figmaOrder, true);
                return $idx === false ? 999 : $idx;
            })
            ->values()
        : collect();

    $activeCategorySlug = $selectedCategory ?: ($category?->slug ?? null);
    $activeTagSlug = $selectedTag ?: ($tag?->slug ?? null);

    // Resolve single featured article for the banner card when viewing unfiltered page 1
    $featuredArticle = null;
    if (empty($activeCategorySlug) && empty($activeTagSlug) && empty($searchQuery) && ($posts->currentPage() ?? 1) === 1) {
        $featuredArticle = isset($featuredPosts) && $featuredPosts->isNotEmpty()
            ? $featuredPosts->first()
            : ($posts->isNotEmpty() ? $posts->first() : null);
    }

    $fallbackThumb = setting('seo_default_og_image')
        ? resolve_block_asset((string) setting('seo_default_og_image'), 'lg')
        : 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 16 9%22%3E%3Cdefs%3E%3ClinearGradient id=%22g%22 x1=%220%22 y1=%220%22 x2=%221%22 y2=%221%22%3E%3Cstop offset=%220%25%22 stop-color=%22%23EFFDFF%22/%3E%3Cstop offset=%22100%25%22 stop-color=%22%23FFF6EE%22/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width=%2216%22 height=%229%22 fill=%22url(%23g)%22/%3E%3C/svg%3E';
@endphp

@section('title', ($category ? ($category->getTranslation('name', $locale) ?: $category->name).' - ' : '') . $heroTitle . ' - ' . setting('site_name', 'Converion Solution Informatica'))

@section('content')
<div class="relative bg-white overflow-x-clip">
  <!-- Decorative Arc Lines & Halftone Graphic (Figma 496:8549, 496:8576, 496:8603) -->
  <img src="{{ theme_asset('images/about/about-arc-right.svg') }}"
       alt=""
       aria-hidden="true"
       class="hidden md:block pointer-events-none select-none absolute -right-[50px] top-[19px] w-[162px] h-[717px] opacity-50 z-0" />
  <img src="{{ theme_asset('images/about/about-arc-left.svg') }}"
       alt=""
       aria-hidden="true"
       class="hidden md:block pointer-events-none select-none absolute -left-[64px] top-[1px] w-[162px] h-[717px] rotate-180 opacity-50 z-0" />
  <img src="{{ theme_asset('images/solutions/halftone-graphic.svg') }}"
       alt=""
       aria-hidden="true"
       class="hidden md:block pointer-events-none select-none absolute -right-[70px] top-[560px] w-[512px] h-[510px] opacity-20 z-0" />

  <!-- ========================================================================= -->
  <!-- 1. HERO HEADER (Figma 496:8605)                                           -->
  <!-- ========================================================================= -->
  <section id="blog-hero" class="relative z-10 max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 xl:px-[120px] pt-[52px] sm:pt-[60px] pb-[32px] sm:pb-[48px] text-center">
    <div class="max-w-[780px] mx-auto flex flex-col items-center gap-[18px]">
      <h1 class="text-[34px] sm:text-[42px] xl:text-[46px] font-bold leading-[1.2] bg-gradient-to-r from-[#04B1C7] from-40% to-[#2296E4] bg-clip-text text-transparent">
        {{ $heroTitle }}
      </h1>

      <p class="text-[15px] sm:text-[18px] font-normal leading-[26px] text-black max-w-[760px]">
        {{ $heroSubtitle }}
      </p>
    </div>
  </section>

  <!-- ========================================================================= -->
  <!-- 2. CATEGORY PILLS + FEATURED ARTICLE BANNER (Figma 496:8609)              -->
  <!-- ========================================================================= -->
  <section id="blog-listing" class="relative z-10 max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 xl:px-[120px] pt-[12px] pb-[60px] flex flex-col gap-[24px]">
    <!-- Category Pills & Optional Search -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 py-[5px]">
      <div class="flex flex-wrap items-center gap-[10px]">
        <a href="{{ $archiveBaseUrl }}"
           class="px-[12px] py-[7px] rounded-[6px] text-[12px] transition-colors {{ empty($activeCategorySlug) && empty($activeTagSlug) ? 'bg-[#ED7F22] text-white font-semibold' : 'bg-[#E9EAEB] text-[#656F80] hover:bg-[#dfe1e3] font-normal' }}">
          {{ $allLabel }}
        </a>

        @foreach($categoriesList as $cat)
          @php
              $catTitle = $cat->getTranslation('name', $locale) ?: $cat->name;
              $isCatActive = $activeCategorySlug && in_array($activeCategorySlug, [$cat->slug, (string) $cat->id, $cat->getTranslation('slug', 'en', false), $cat->getTranslation('slug', 'id', false)], true);
          @endphp
          <a href="{{ $cat->getUrl($locale) }}"
             class="px-[12px] py-[7px] rounded-[6px] text-[12px] transition-colors {{ $isCatActive ? 'bg-[#ED7F22] text-white font-semibold' : 'bg-[#E9EAEB] text-[#656F80] hover:bg-[#dfe1e3] font-normal' }}">
            {{ $catTitle }}
          </a>
        @endforeach
      </div>

      <!-- Compact Inline Article Filter Form -->
      <form action="{{ $archiveBaseUrl }}" method="GET"
            class="flex items-center gap-2 bg-white border border-[#E4EBFA] focus-within:border-[#04B1C7] rounded-[8px] px-3 py-1.5 w-full md:w-[270px] shrink-0">
        <img src="{{ theme_asset('images/nav-search-icon.svg') }}" alt="" class="w-3.5 h-3.5 opacity-55 shrink-0" />
        <input type="search"
               name="q"
               value="{{ $searchQuery ?? '' }}"
               placeholder="{{ $isId ? 'Cari artikel...' : 'Search articles...' }}"
               aria-label="{{ $isId ? 'Cari artikel' : 'Search articles' }}"
               class="w-full bg-transparent text-[13px] text-black placeholder:text-[#656F80]/70 focus:outline-none" />
      </form>
    </div>

    @if(!empty($activeTagSlug) && $tag)
      <div class="flex items-center gap-2 text-[13px] text-[#656F80]">
        <span>{{ $isId ? 'Tag:' : 'Tag:' }}</span>
        <span class="px-3 py-1 rounded-[6px] bg-[#F0F5FF] text-[#04B1C7] font-semibold">
          #{{ $tag->getTranslation('name', $locale) ?: $tag->name }}
        </span>
        <a href="{{ $archiveBaseUrl }}" class="text-[#ED7F22] hover:underline font-medium">
          {{ $isId ? 'Reset' : 'Clear' }}
        </a>
      </div>
    @endif

    @if($featuredArticle)
      @php
          $fTitle = trim((string) ($featuredArticle->getTranslation('title', $locale) ?: $featuredArticle->title));
          $fRawExcerpt = trim((string) ($featuredArticle->getTranslation('excerpt', $locale) ?: $featuredArticle->excerpt));
          $fRawBody = trim((string) ($featuredArticle->getTranslation('content', $locale) ?: $featuredArticle->content));
          $fExcerpt = Str::limit(trim(html_entity_decode(strip_tags($fRawExcerpt ?: $fRawBody), ENT_QUOTES | ENT_HTML5, 'UTF-8')), 180);
          $fImage = $featuredArticle->featured_image
              ? resolve_block_asset((string) $featuredArticle->featured_image, 'lg')
              : $fallbackThumb;
          $fUrl = method_exists($featuredArticle, 'getUrl') ? $featuredArticle->getUrl($locale) : $archiveBaseUrl;
          $fCat = $featuredArticle->categories->first();
          $fCatName = $fCat ? ($fCat->getTranslation('name', $locale) ?: $fCat->name) : null;
      @endphp

      <!-- Featured Article Banner (Figma 496:8887) with Soft Ambient Glow (496:8610) -->
      <div class="relative py-[10px]">
        <img src="{{ theme_asset('images/hero-glow-layer.png') }}"
             alt=""
             aria-hidden="true"
             class="pointer-events-none select-none absolute left-1/2 -translate-x-1/2 top-1/2 -translate-y-1/2 w-[665px] max-w-none h-[280px] opacity-50 blur-[100px] z-0" />

        <div class="relative z-10 p-[0.5px] rounded-[14px]"
             style="background-image: linear-gradient(90deg, rgba(4, 177, 199, 1) 0%, rgba(237, 127, 34, 1) 100%);">
          <article class="rounded-[13.5px] p-[20px] sm:p-[26px] flex flex-col lg:flex-row items-stretch gap-[28px] lg:gap-[48px] overflow-hidden"
                   style="background-image: linear-gradient(135deg, rgba(239, 253, 255, 1) 0%, rgba(255, 255, 255, 1) 50%, rgba(255, 246, 238, 1) 100%);">
            <div class="flex-1 min-w-0 flex flex-col justify-between gap-[21px] py-[6px]">
              <div class="flex flex-col gap-[12px]">
                <div class="flex flex-wrap items-center gap-2 text-[12px]">
                  @if($fCatName)
                    <span class="px-2.5 py-0.5 rounded-[5px] bg-[#F0F5FF] text-[#04B1C7] font-semibold">{{ $fCatName }}</span>
                  @endif
                  @if($featuredArticle->published_at)
                    <time datetime="{{ $featuredArticle->published_at->toDateString() }}" class="text-[#656F80]">
                      {{ $featuredArticle->published_at->translatedFormat($dateFormat ?? 'M d, Y') }}
                    </time>
                  @endif
                </div>

                <h2 class="text-[24px] sm:text-[28px] lg:text-[32px] font-bold leading-[1.3] text-black hover:text-[#04B1C7] transition-colors">
                  <a href="{{ $fUrl }}">{{ $fTitle }}</a>
                </h2>

                @if($fExcerpt !== '')
                  <p class="text-[13px] sm:text-[14px] font-normal leading-[20px] text-black/85 line-clamp-3">
                    {{ $fExcerpt }}
                  </p>
                @endif
              </div>

              <div class="flex flex-col gap-[10px]">
                <div class="h-px w-full bg-[#ED7F22]"></div>
                <div class="flex items-center justify-end py-[4px]">
                  <a href="{{ $fUrl }}"
                     class="inline-flex items-center gap-[6px] text-[13px] font-semibold leading-[18px] text-[#ED7F22] hover:text-[#d86f1b] transition-colors">
                    <span>{{ $readMoreLabel }}</span>
                    <img src="{{ theme_asset('images/arrow-right-circle.svg') }}" alt="" class="w-[16px] h-[16px] shrink-0" />
                  </a>
                </div>
              </div>
            </div>

            <a href="{{ $fUrl }}"
               class="block w-full lg:w-[460px] xl:w-[540px] aspect-[768/432] self-center shrink-0 rounded-[8px] overflow-hidden bg-white/80">
              <img src="{{ $fImage }}"
                   alt="{{ $fTitle }}"
                   width="768"
                   height="432"
                   class="w-full h-full object-contain" />
            </a>
          </article>
        </div>
      </div>
    @endif

    <!-- Article Grid Container -->
    <div id="blog-grid-container" class="pt-[10px]">
      @include('csi::posts.partials.grid-partial')
    </div>
  </section>
</div>

<!-- ========================================================================= -->
<!-- 3. SHARED CONTACT FORM FOOTER SECTION (Figma 496:8616)                    -->
<!-- ========================================================================= -->
@include('csi::partials.contact-section')
@endsection
