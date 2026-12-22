@extends('csi::layouts.app')

@php
    $locale = app()->getLocale();
    $isId = $locale === 'id';
    $postsActive = function_exists('is_plugin_active') && is_plugin_active('posts') && class_exists(\Plugins\Posts\Models\Post::class);

    $postTitle = trim((string) ($post->getTranslation('title', $locale) ?: $post->title));
    $rawContent = (string) ($post->getTranslation('content', $locale) ?: $post->content);
    $featuredImageUrl = $post->featured_image ? resolve_block_asset((string) $post->featured_image, 'xl') : null;
    $dateFormat = $dateFormat ?? 'M d, Y';
    $publishedDate = $post->published_at ? $post->published_at->translatedFormat($dateFormat) : null;
    $authorName = $post->author?->name ?? 'Converion Editorial Team';
    $authorBio = trim((string) ($post->author?->bio ?? ''));
    $authorRole = $authorBio !== '' ? $authorBio : t('blog_page.author_role', 'Converion Editorial Team');
    $authorAvatar = ! empty($post->author?->avatar) ? resolve_block_asset((string) $post->author->avatar, 'thumb') : null;
    $authorInitials = collect(preg_split('/\s+/', trim($authorName)) ?: [])
        ->filter()
        ->take(2)
        ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
    if ($authorInitials === '') {
        $authorInitials = 'CS';
    }
    $readTime = method_exists($post, 'getReadingTime') ? $post->getReadingTime($locale) : 3;

    // Extract H2/H3 Table of Contents and ensure heading anchor IDs
    $tocItems = [];
    $headingCounter = 0;
    $usedIds = [];
    $renderedContent = preg_replace_callback('/<h([23])([^>]*)>(.*?)<\/h\1>/is', function (array $matches) use (&$tocItems, &$headingCounter, &$usedIds) {
        $level = (int) $matches[1];
        $attrs = $matches[2];
        $innerHtml = $matches[3];
        $label = trim(html_entity_decode(strip_tags($innerHtml), ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        if ($label === '') {
            return $matches[0];
        }

        $headingCounter++;
        if (preg_match('/\bid=(["\'])([^"\']+)\1/i', $attrs, $idMatch)) {
            $anchor = Str::slug($idMatch[2]) ?: 'section-'.$headingCounter;
            $attrs = preg_replace('/\bid=(["\'])([^"\']+)\1/i', 'id="'.e($anchor).'"', $attrs, 1) ?? $attrs;
        } else {
            $baseSlug = Str::slug($label) ?: 'section-'.$headingCounter;
            $anchor = $baseSlug;
            $suffix = 2;
            while (in_array($anchor, $usedIds, true)) {
                $anchor = $baseSlug.'-'.$suffix++;
            }
            $attrs .= ' id="'.e($anchor).'"';
        }
        $usedIds[] = $anchor;

        $tocItems[] = [
            'id' => $anchor,
            'text' => $label,
            'level' => $level,
        ];

        return '<h'.$level.$attrs.'>'.$innerHtml.'</h'.$level.'>';
    }, $rawContent) ?? $rawContent;

    // Previous / Next published articles chronologically
    $previousPost = null;
    $nextPost = null;
    $relatedPosts = collect();
    $sidebarCategories = collect();
    $sidebarTags = collect();

    if ($postsActive) {
        $postTimestamp = $post->published_at ?? $post->created_at;
        $previousPost = \Plugins\Posts\Models\Post::published()
            ->forLocale($locale)
            ->where('id', '!=', $post->id)
            ->where('published_at', '<=', $postTimestamp)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->first();

        $nextPost = \Plugins\Posts\Models\Post::published()
            ->forLocale($locale)
            ->where('id', '!=', $post->id)
            ->where('published_at', '>', $postTimestamp)
            ->orderBy('published_at')
            ->orderBy('id')
            ->first();

        $catIds = $post->categories->pluck('id')->all();
        if (! empty($catIds)) {
            $relatedPosts = \Plugins\Posts\Models\Post::published()
                ->forLocale($locale)
                ->where('id', '!=', $post->id)
                ->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $catIds))
                ->latest('published_at')
                ->take(3)
                ->get();
        }
        if ($relatedPosts->isEmpty()) {
            $relatedPosts = \Plugins\Posts\Models\Post::published()
                ->forLocale($locale)
                ->where('id', '!=', $post->id)
                ->latest('published_at')
                ->take(3)
                ->get();
        }

        $figmaOrder = ['news', 'infrastructure', 'cloud', 'data-platform', 'security', 'services', 'ai'];
        $sidebarCategories = \Plugins\Posts\Models\Category::query()
            ->where('slug', '!=', 'uncategorized')
            ->get()
            ->sortBy(function ($cat) use ($figmaOrder) {
                $idx = array_search(strtolower((string) $cat->slug), $figmaOrder, true);
                return $idx === false ? 999 : $idx;
            })
            ->values();

        $sidebarTags = $post->tags->isNotEmpty()
            ? $post->tags
            : \Plugins\Posts\Models\Tag::query()
                ->withCount('posts')
                ->orderByDesc('posts_count')
                ->take(10)
                ->get();
    }

    $fallbackThumb = setting('seo_default_og_image')
        ? resolve_block_asset((string) setting('seo_default_og_image'), 'thumb')
        : 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 16 10%22%3E%3Crect width=%2216%22 height=%2210%22 fill=%22%23E4EBFA%22/%3E%3C/svg%3E';
@endphp

@section('title', $postTitle . ' - ' . setting('site_name', 'Converion Solution Informatica'))

@section('content')
<div class="relative bg-white overflow-x-clip">
  <!-- Decorative Arc Lines & Halftone Graphic (Figma 496:9025, 496:9052, 496:9079) -->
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
       class="hidden md:block pointer-events-none select-none absolute right-[120px] top-[90px] w-[512px] h-[510px] opacity-20 z-0" />

  <!-- ========================================================================= -->
  <!-- 1. ARTICLE HERO HEADER (Figma 496:9081)                                   -->
  <!-- ========================================================================= -->
  <section id="article-hero" class="relative z-10 max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 xl:px-[120px] pt-[48px] sm:pt-[60px] pb-[20px]">
    <div class="max-w-[780px] flex flex-col gap-[18px] py-[10px]">
      <h1 class="text-[28px] sm:text-[38px] xl:text-[46px] font-bold leading-[1.2] text-left bg-gradient-to-r from-[#04B1C7] to-[#268BE4] bg-clip-text text-transparent">
        {{ $postTitle }}
      </h1>

      <!-- Author Badge + Metadata Row (Figma 496:9339) -->
      <div class="flex items-center gap-[12px] pt-1">
        @if($authorAvatar)
          <img src="{{ $authorAvatar }}"
               alt="{{ $authorName }}"
               class="w-[44px] h-[44px] rounded-[10px] object-cover shrink-0 bg-[#E4EBFA]" />
        @else
          <div class="w-[44px] h-[44px] rounded-[10px] bg-[#E4EBFA] flex items-center justify-center shrink-0">
            <span class="text-[16px] font-bold leading-[24px] text-[#656F80]">{{ $authorInitials }}</span>
          </div>
        @endif

        <div class="min-w-0 flex flex-col">
          <span class="text-[16px] font-bold leading-[22px] text-black truncate">
            {{ $authorName }}
          </span>
          <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 text-[13px] font-normal leading-[18px] text-[#656F80]">
            <span>{{ $authorRole }}</span>
            @if($publishedDate)
              <span aria-hidden="true">&bull;</span>
              <time datetime="{{ $post->published_at->toDateString() }}">{{ $publishedDate }}</time>
            @endif
            <span aria-hidden="true">&bull;</span>
            <span>{{ $readTime }} {{ t('blog_page.min_read', $isId ? 'menit baca' : 'min read') }}</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================================================================= -->
  <!-- 2. FEATURED IMAGE + 2-COLUMN BODY / SIDEBAR (Figma 496:9085)            -->
  <!-- ========================================================================= -->
  <section id="article-main" class="relative z-10 max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 xl:px-[120px] pt-[12px] pb-[60px] flex flex-col gap-[36px]">
    @if($featuredImageUrl)
      <div class="relative py-[10px]">
        <img src="{{ theme_asset('images/hero-glow-layer.png') }}"
             alt=""
             aria-hidden="true"
             class="pointer-events-none select-none absolute left-1/2 -translate-x-1/2 top-1/2 -translate-y-1/2 w-[1199px] max-w-none h-[336px] opacity-50 blur-[100px] z-0" />
        <div class="relative z-10 w-full h-[220px] sm:h-[320px] lg:h-[400px] rounded-[10px] overflow-hidden bg-slate-100">
          <img src="{{ $featuredImageUrl }}"
               alt="{{ $postTitle }}"
               class="w-full h-full object-cover" />
        </div>
      </div>
    @endif

    <div class="flex flex-col lg:flex-row items-start gap-[36px] xl:gap-[48px] py-[10px]">
      <!-- Left Column: Article Prose + Previous/Next Navigation -->
      <div class="flex-1 min-w-0 w-full flex flex-col gap-[24px]">
        <div class="csi-article-prose text-[14px] sm:text-[15px] leading-[1.7] text-[#1E293B] break-words">
          {!! $renderedContent !!}
        </div>

        @if($previousPost || $nextPost)
          <nav class="flex flex-wrap items-center justify-between gap-3 pt-[18px] border-t border-[#E4EBFA]" aria-label="{{ $isId ? 'Navigasi artikel' : 'Article navigation' }}">
            @if($previousPost)
              <a href="{{ $previousPost->getUrl($locale) }}"
                 class="inline-flex items-center gap-[10px] px-[12px] py-[7px] rounded-[6px] border-[0.5px] border-[#ED7F22] bg-[#F9FBFF] hover:bg-[#ED7F22] text-black hover:text-white text-[12px] font-medium transition-colors group">
                <svg class="w-[14px] h-[14px] text-[#ED7F22] group-hover:text-white transition-colors shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
                <span>{{ t('blog_page.previous_article', $isId ? 'Artikel Sebelumnya' : 'Previous Article') }}</span>
              </a>
            @else
              <span></span>
            @endif

            @if($nextPost)
              <a href="{{ $nextPost->getUrl($locale) }}"
                 class="inline-flex items-center gap-[10px] px-[12px] py-[7px] rounded-[6px] border-[0.5px] border-[#ED7F22] bg-[#F9FBFF] hover:bg-[#ED7F22] text-black hover:text-white text-[12px] font-medium transition-colors group ml-auto">
                <span>{{ t('blog_page.next_article', $isId ? 'Artikel Selanjutnya' : 'Next Article') }}</span>
                <svg class="w-[14px] h-[14px] text-[#ED7F22] group-hover:text-white transition-colors shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
              </a>
            @endif
          </nav>
        @endif
      </div>

      <!-- Right Sticky Sidebar (Figma 496:9440) -->
      <aside class="w-full lg:w-[340px] xl:w-[360px] shrink-0 lg:sticky lg:top-28 flex flex-col gap-[21px]">
        <!-- 1. Table of Contents Card (Figma 496:9347) -->
        @if(count($tocItems) > 0)
          <div class="bg-[#F0F5FF] border border-white rounded-[10px] p-[21px] flex flex-col gap-[16px]"
               x-data="{ activeToc: {{ \Illuminate\Support\Js::from($tocItems[0]['id']) }} }">
            <h2 class="text-[16px] font-bold leading-snug text-black">
              {{ t('blog_page.contents', $isId ? 'Daftar Isi' : 'Contents') }}
            </h2>

            <div class="flex items-stretch">
              <div class="w-[2px] bg-[#E4EBFA] rounded-full shrink-0"></div>
              <nav class="flex-1 min-w-0 pl-[15px] flex flex-col gap-[8px]" aria-label="{{ t('blog_page.contents', $isId ? 'Daftar Isi' : 'Contents') }}">
                @foreach($tocItems as $toc)
                  @php $tocIdJs = \Illuminate\Support\Js::from($toc['id']); @endphp
                  <a href="#{{ $toc['id'] }}"
                     @click="activeToc = {{ $tocIdJs }}"
                     :class="activeToc === {{ $tocIdJs }} ? 'text-[#04B1C7] font-semibold' : 'text-[#213C41] hover:text-[#04B1C7] font-normal'"
                     class="text-[13px] leading-[19px] transition-colors block {{ $toc['level'] === 3 ? 'pl-3 text-[12px]' : '' }}">
                    {{ $toc['text'] }}
                  </a>
                @endforeach
              </nav>
            </div>
          </div>
        @endif

        <!-- 2. Recent Related Articles Card (Figma 496:9454) -->
        @if($relatedPosts->isNotEmpty())
          <div class="bg-[#F0F5FF] border border-white rounded-[10px] p-[21px] flex flex-col gap-[18px]">
            <h2 class="text-[16px] font-bold leading-snug text-black">
              {{ t('blog_page.recent_related', $isId ? 'Artikel Terkait Terbaru' : 'Recent Related Articles') }}
            </h2>

            <div class="flex flex-col gap-[16px]">
              @foreach($relatedPosts as $rel)
                @php
                    $relTitle = trim((string) ($rel->getTranslation('title', $locale) ?: $rel->title));
                    $relImg = $rel->featured_image ? resolve_block_asset((string) $rel->featured_image, 'thumb') : $fallbackThumb;
                    $relUrl = $rel->getUrl($locale);
                @endphp
                <a href="{{ $relUrl }}" class="group flex items-center gap-[15px]">
                  <div class="w-[100px] h-[68px] rounded-[5px] overflow-hidden bg-slate-200 shrink-0">
                    <img src="{{ $relImg }}"
                         alt="{{ $relTitle }}"
                         loading="lazy"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />
                  </div>
                  <div class="flex-1 min-w-0 flex flex-col gap-1">
                    <span class="text-[13px] font-semibold leading-[18px] text-black line-clamp-2 group-hover:text-[#04B1C7] transition-colors">
                      {{ $relTitle }}
                    </span>
                    @if($rel->published_at)
                      <time datetime="{{ $rel->published_at->toDateString() }}" class="text-[11px] text-[#656F80]">
                        {{ $rel->published_at->translatedFormat($dateFormat) }}
                      </time>
                    @endif
                  </div>
                </a>
              @endforeach
            </div>
          </div>
        @endif

        <!-- 3. Category Card (Figma 496:9499) -->
        @if($sidebarCategories->isNotEmpty())
          <div class="bg-[#F0F5FF] border border-white rounded-[10px] p-[21px] flex flex-col gap-[18px]">
            <h2 class="text-[16px] font-bold leading-snug text-black">
              {{ t('blog_page.category', $isId ? 'Kategori' : 'Category') }}
            </h2>

            <div class="grid grid-cols-2 gap-[10px]">
              @foreach($sidebarCategories as $sCat)
                @php
                    $sCatTitle = $sCat->getTranslation('name', $locale) ?: $sCat->name;
                    $isCurrentCat = $post->categories->contains('id', $sCat->id);
                @endphp
                <a href="{{ $sCat->getUrl($locale) }}"
                   class="px-[12px] py-[7px] rounded-[6px] text-[12px] leading-[18px] truncate transition-colors {{ $isCurrentCat ? 'bg-[#ED7F22] text-white font-semibold' : 'bg-white text-[#656F80] hover:bg-[#ED7F22] hover:text-white' }}">
                  {{ $sCatTitle }}
                </a>
              @endforeach
            </div>
          </div>
        @endif

        <!-- 4. Popular Tags Card (Figma 496:9528) -->
        @if($sidebarTags->isNotEmpty())
          <div class="bg-[#F0F5FF] border border-white rounded-[10px] p-[21px] flex flex-col gap-[18px]">
            <h2 class="text-[16px] font-bold leading-snug text-black">
              {{ t('blog_page.popular_tags', $isId ? 'Tag Populer' : 'Popular Tags') }}
            </h2>

            <div class="flex flex-wrap gap-[10px]">
              @foreach($sidebarTags as $sTag)
                @php
                    $sTagTitle = $sTag->getTranslation('name', $locale) ?: $sTag->name;
                @endphp
                <a href="{{ $sTag->getUrl($locale) }}"
                   class="px-[12px] py-[7px] rounded-[6px] bg-white hover:bg-[#04B1C7] text-[#656F80] hover:text-white text-[12px] leading-[18px] transition-colors">
                  {{ $sTagTitle }}
                </a>
              @endforeach
            </div>
          </div>
        @endif
      </aside>
    </div>
  </section>
</div>

<!-- ========================================================================= -->
<!-- 3. SHARED CONTACT FORM FOOTER SECTION (Figma 496:9158)                    -->
<!-- ========================================================================= -->
@include('csi::partials.contact-section')
@endsection
