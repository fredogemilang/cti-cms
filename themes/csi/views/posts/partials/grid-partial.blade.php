@php
    $locale = app()->getLocale();
    $isId = $locale === 'id';
    $defaultLocale = function_exists('default_locale') ? default_locale() : setting('default_locale', config('app.locale', 'en'));
    $readMoreLabel = t('blog_page.read_more', $isId ? 'Selengkapnya' : 'Read More');
    $fallbackThumb = setting('seo_default_og_image')
        ? resolve_block_asset((string) setting('seo_default_og_image'), 'md')
        : 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 16 9%22%3E%3Cdefs%3E%3ClinearGradient id=%22g%22 x1=%220%22 y1=%220%22 x2=%221%22 y2=%221%22%3E%3Cstop offset=%220%25%22 stop-color=%22%23EFFDFF%22/%3E%3Cstop offset=%22100%25%22 stop-color=%22%23FFF4EA%22/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width=%2216%22 height=%229%22 fill=%22url(%23g)%22/%3E%3C/svg%3E';
    $archiveBaseUrl = localized_url('/'.\Plugins\Posts\Models\Setting::getArchiveSlug($locale), $locale);
@endphp

@if($posts->count() > 0)
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-[24px] xl:gap-[36px] w-full">
    @foreach($posts as $post)
      @php
          $postTitle = trim((string) ($post->getTranslation('title', $locale) ?: $post->title));
          $rawExcerpt = trim((string) ($post->getTranslation('excerpt', $locale) ?: $post->excerpt));
          $rawBody = trim((string) ($post->getTranslation('content', $locale) ?: $post->content));
          $postExcerpt = Str::limit(trim(html_entity_decode(strip_tags($rawExcerpt ?: $rawBody), ENT_QUOTES | ENT_HTML5, 'UTF-8')), 140);
          $postImg = $post->featured_image
              ? resolve_block_asset((string) $post->featured_image, 'md')
              : $fallbackThumb;
          $postUrl = method_exists($post, 'getUrl') ? $post->getUrl($locale) : $archiveBaseUrl;
          $firstCat = $post->categories->first();
          $catName = $firstCat ? ($firstCat->getTranslation('name', $locale) ?: $firstCat->name) : null;
      @endphp

      <article class="group relative rounded-[14px] p-[21px] pb-[31px] flex flex-col justify-between gap-[16px] overflow-hidden min-h-[430px] xl:min-h-[460px] shadow-[0_8px_24px_rgba(4,177,199,0.04)] hover:shadow-[0_14px_32px_rgba(4,177,199,0.10)] transition-shadow"
               style="background-image: linear-gradient(136deg, rgba(249, 251, 255, 1) 0%, rgba(255, 244, 234, 1) 100%);">
        <!-- Top Media + Text -->
        <div class="flex flex-col gap-[16px]">
          <a href="{{ $postUrl }}" class="block w-full aspect-[768/432] rounded-[6px] overflow-hidden bg-white/80 shrink-0">
            <img src="{{ $postImg }}"
                 alt="{{ $postTitle }}"
                 width="768"
                 height="432"
                 loading="lazy"
                 class="w-full h-full object-contain" />
          </a>

          <div class="flex flex-col gap-[10px]">
            <div class="flex items-center justify-between gap-2 text-[11px] text-[#656F80]">
              @if($catName)
                <span class="px-2 py-0.5 rounded-[5px] bg-white/80 text-[#04B1C7] font-semibold">{{ $catName }}</span>
              @endif
              @if($post->published_at)
                <time datetime="{{ $post->published_at->toDateString() }}" class="ml-auto">
                  {{ $post->published_at->translatedFormat($dateFormat ?? 'M d, Y') }}
                </time>
              @endif
            </div>

            <h3 class="text-[20px] xl:text-[21px] font-bold leading-[28px] text-black line-clamp-2 group-hover:text-[#04B1C7] transition-colors">
              <a href="{{ $postUrl }}">{{ $postTitle }}</a>
            </h3>

            @if($postExcerpt !== '')
              <p class="text-[13px] font-normal leading-[18px] text-black/85 line-clamp-3">
                {{ $postExcerpt }}
              </p>
            @endif
          </div>
        </div>

        <!-- Bottom Action -->
        <div class="flex flex-col gap-[10px] pt-2">
          <div class="h-px w-full bg-[#ED7F22]"></div>
          <div class="flex items-center justify-end py-[5px]">
            <a href="{{ $postUrl }}"
               class="inline-flex items-center gap-[6px] text-[13px] font-semibold leading-[18px] text-[#ED7F22] hover:text-[#d86f1b] transition-colors">
              <span>{{ $readMoreLabel }}</span>
              <img src="{{ theme_asset('images/arrow-right-circle.svg') }}" alt="" class="w-[16px] h-[16px] shrink-0" />
            </a>
          </div>
        </div>

        <!-- Bottom Cyan Accent Bar (Figma 841:9141) -->
        <div class="absolute inset-x-0 bottom-0 h-[10px] bg-[#04B1C7]"></div>
      </article>
    @endforeach
  </div>

  {{-- Pagination --}}
  @if($posts->hasPages())
    <nav class="mt-[36px] flex flex-wrap items-center justify-center gap-2" aria-label="{{ $isId ? 'Navigasi halaman artikel' : 'Articles pagination' }}">
      @if($posts->onFirstPage())
        <span class="px-3 py-2 rounded-[6px] border border-[#E4EBFA] bg-slate-50 text-[13px] text-slate-400 cursor-not-allowed">
          &larr;
        </span>
      @else
        <a href="{{ $posts->previousPageUrl() }}"
           class="px-3 py-2 rounded-[6px] border border-[#E4EBFA] bg-white hover:border-[#04B1C7] text-[13px] font-medium text-[#213C41] transition-colors">
          &larr;
        </a>
      @endif

      @foreach($posts->getUrlRange(max(1, $posts->currentPage() - 2), min($posts->lastPage(), $posts->currentPage() + 2)) as $page => $url)
        @if($page === $posts->currentPage())
          <span class="px-3.5 py-2 rounded-[6px] bg-[#ED7F22] text-white text-[13px] font-bold">
            {{ $page }}
          </span>
        @else
          <a href="{{ $url }}"
             class="px-3.5 py-2 rounded-[6px] border border-[#E4EBFA] bg-white hover:border-[#04B1C7] text-[13px] font-medium text-[#213C41] transition-colors">
            {{ $page }}
          </a>
        @endif
      @endforeach

      @if($posts->currentPage() + 2 < $posts->lastPage())
        <span class="px-2 text-[13px] text-slate-400">...</span>
        <a href="{{ $posts->url($posts->lastPage()) }}"
           class="px-3.5 py-2 rounded-[6px] border border-[#E4EBFA] bg-white hover:border-[#04B1C7] text-[13px] font-medium text-[#213C41] transition-colors">
          {{ $posts->lastPage() }}
        </a>
      @endif

      @if($posts->hasMorePages())
        <a href="{{ $posts->nextPageUrl() }}"
           class="px-3 py-2 rounded-[6px] border border-[#E4EBFA] bg-white hover:border-[#04B1C7] text-[13px] font-medium text-[#213C41] transition-colors">
          &rarr;
        </a>
      @else
        <span class="px-3 py-2 rounded-[6px] border border-[#E4EBFA] bg-slate-50 text-[13px] text-slate-400 cursor-not-allowed">
          &rarr;
        </span>
      @endif
    </nav>
  @endif
@else
  <div class="rounded-[14px] border border-[#E4EBFA] bg-[#F9FBFF] p-10 text-center flex flex-col items-center gap-3">
    <h3 class="text-[20px] font-bold text-[#213C41]">
      {{ t('blog_page.empty_title', $isId ? 'Belum ada artikel' : 'No articles found') }}
    </h3>
    <p class="text-[14px] text-[#656F80] max-w-md">
      {{ t('blog_page.empty_subtitle', $isId ? 'Belum ada artikel yang dipublikasikan untuk kategori atau kata kunci ini.' : 'No published articles match this category or search query yet.') }}
    </p>
    <a href="{{ $archiveBaseUrl }}"
       class="mt-2 inline-flex items-center gap-2 px-4 py-2 rounded-[6px] bg-[#ED7F22] hover:bg-[#d86f1b] text-white text-[13px] font-semibold transition-colors">
      <span>{{ t('blog_page.back_to_all', $isId ? 'Kembali ke Semua Artikel' : 'Back to All Articles') }}</span>
    </a>
  </div>
@endif
