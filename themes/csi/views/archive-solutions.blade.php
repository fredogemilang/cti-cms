@extends('csi::layouts.app')

@section('content')
@php
    $currentLocale = app()->getLocale();
    $archiveTitle = t('solutions_archive.hero_title', $postType->getTranslation('name', $currentLocale) ?: 'Our Solutions');
    $archiveSubtitle = t('solutions_archive.hero_subtitle', 'Technology That Brings Your Business Together');
    $sectionHeadline = t('solutions_archive.section_headline', 'Move Your Business Forward with Connected Enterprise Solutions');
    $sectionDesc = t('solutions_archive.section_desc', 'From infrastructure to AI, we bring your technology together to streamline operations, accelerate growth, and keep your business ahead.');
    $exploreLabel = t('solutions_archive.explore_button', 'Explore Solution');

    $solutionItems = $entries->getCollection()
        ->sortBy([['menu_order', 'asc'], ['id', 'asc']])
        ->values();
@endphp

<div class="relative bg-white overflow-x-clip">
  <!-- Decorative Arc Lines & Ambient Glow (Figma 192:2125) -->
  <img id="archive-solutions-arc-left" src="{{ theme_asset('images/about/about-arc-left.svg') }}" alt="" class="hidden md:block pointer-events-none select-none absolute -left-[64px] top-px w-[162px] h-[717px] rotate-180 z-0 will-change-transform" />
  <img id="archive-solutions-arc-right" src="{{ theme_asset('images/about/about-arc-right.svg') }}" alt="" class="hidden md:block pointer-events-none select-none absolute -right-[50px] top-[19px] w-[162px] h-[717px] z-0 will-change-transform" />
  <img src="{{ theme_asset('images/solutions/halftone-graphic.svg') }}" alt="" class="hidden lg:block pointer-events-none select-none absolute -right-[80px] top-[340px] w-[420px] h-auto opacity-80 -scale-x-100 z-0" />
  <img src="{{ theme_asset('images/hero-glow-layer.png') }}" alt="" class="pointer-events-none select-none absolute left-[calc(50%+260px)] -translate-x-1/2 top-[300px] w-[793px] max-w-none h-[400px] opacity-50 blur-[100px] -scale-y-100 rotate-180 z-0" />

  <!-- ========================================================================= -->
  <!-- 1. HERO HEADER (Above-the-Fold LCP Safe)                                  -->
  <!-- ========================================================================= -->
  <section id="solutions-archive-hero" class="relative z-10 max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 xl:px-[120px] pt-[56px] pb-[48px]">
    <div class="flex flex-col gap-[18px] items-center text-center w-full">
      <h1 id="solutions-archive-title" class="text-[44px] leading-[1.2] sm:text-5xl md:text-6xl lg:text-[64px] xl:text-[72px] font-extrabold pb-3 sm:pb-3 lg:pb-4 max-w-[1100px] text-center bg-gradient-to-r from-[#04B1C7] via-[#04B1C7] to-[#2296E4] bg-clip-text text-transparent tracking-tight">
        {{ $archiveTitle }}
      </h1>

      <p id="solutions-archive-subtitle" class="text-base sm:text-[18px] leading-[26px] text-black font-normal max-w-[720px] [&_br]:hidden lg:[&_br]:inline">
        {!! \Themes\Csi\Support\CsiDataProvider::formatSmartBreaks($archiveSubtitle) !!}
      </p>
    </div>
  </section>

  <!-- ========================================================================= -->
  <!-- 2. INTERACTIVE SOLUTIONS OVERVIEW ACCORDION (Figma 192:2138)              -->
  <!-- ========================================================================= -->
  <section id="solutions-archive-list"
           class="relative z-10 max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 xl:px-[120px] pt-[24px] pb-[64px]"
           x-data="{ activeSolution: 0 }">
    <div class="flex flex-col gap-[21px] items-start w-full">
      <div class="flex flex-col gap-[16px] items-start text-left max-w-[764px]">
        <h2 id="solutions-archive-headline" class="text-[26px] sm:text-[32px] font-bold leading-[1.32] text-black">
          {{ $sectionHeadline }}
        </h2>
        <p class="text-base sm:text-[18px] font-normal leading-[26px] text-black">
          {{ $sectionDesc }}
        </p>
      </div>

      @if($solutionItems->count() > 0)
      <div class="flex flex-col lg:flex-row gap-[36px] items-start justify-between w-full pt-[10px]">
        <!-- Left Accordion -->
        <div class="w-full lg:w-[590px] shrink-0 flex flex-col">
          @foreach($solutionItems as $idx => $sol)
            @php
                $solTitle = $sol->getTranslation('title', $currentLocale) ?? $sol->title;
                $solDesc = $sol->getMeta('archive_summary') ?: ($sol->getMeta('hero_subtitle') ?: ($sol->getMeta('subtitle') ?: ($sol->getTranslation('excerpt', $currentLocale) ?? $sol->excerpt ?? '')));
                $solBulletsRaw = (string) $sol->getMeta('archive_bullets', '');
                $solBullets = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $solBulletsRaw) ?: [])));
                $solCta = $sol->getMeta('cta_text') ?: $exploreLabel;
                $solUrl = $sol->getUrl($currentLocale);
            @endphp
            <div class="flex flex-col w-full">
              <div class="h-px w-full bg-[#E4EBFA] transition-opacity duration-300"
                   :class="(activeSolution === {{ $idx }} || activeSolution === {{ $idx - 1 }}) ? 'opacity-0' : 'opacity-100'"></div>

              <div class="rounded-[12px] transition-all duration-300"
                   :class="activeSolution === {{ $idx }} ? 'bg-gradient-to-br from-[#ECF9FC] via-[#F2FCFD] to-[#E9F9F4]' : 'bg-transparent'">
                <button type="button"
                        @click="activeSolution = (activeSolution === {{ $idx }} ? -1 : {{ $idx }})"
                        :aria-expanded="(activeSolution === {{ $idx }}).toString()"
                        class="w-full flex items-center justify-between gap-4 px-[22px] text-left cursor-pointer group focus:outline-none transition-[padding] duration-300"
                        :class="activeSolution === {{ $idx }} ? 'pt-[20px] pb-[10px]' : 'py-[18px]'">
                  <span class="text-[16px] font-bold leading-snug transition-colors duration-300 flex-1"
                        :class="activeSolution === {{ $idx }} ? 'text-[#04B1C7]' : 'text-black group-hover:text-[#04B1C7]'">
                    {{ $solTitle }}
                  </span>

                  <span class="shrink-0 w-[30px] h-[30px] flex items-center justify-center text-[#1E293B]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14"/>
                      <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14"
                            class="origin-center transition-all duration-300 ease-out"
                            :class="activeSolution === {{ $idx }} ? 'scale-y-0 opacity-0' : 'scale-y-100 opacity-100'"/>
                    </svg>
                  </span>
                </button>

                <div :aria-hidden="(activeSolution !== {{ $idx }}).toString()"
                     class="grid transition-[grid-template-rows,opacity] duration-[420ms] ease-[cubic-bezier(0.22,1,0.36,1)] motion-reduce:transition-none"
                     :class="activeSolution === {{ $idx }} ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0 pointer-events-none'">
                  <div class="overflow-hidden min-h-0">
                    <div class="px-[22px] pb-[22px] flex flex-col gap-[14px] items-start transition-transform duration-[420ms] ease-[cubic-bezier(0.22,1,0.36,1)] motion-reduce:transition-none"
                         :class="activeSolution === {{ $idx }} ? 'translate-y-0' : '-translate-y-1.5'">
                      @if($solDesc !== '')
                        <p class="text-[13.5px] sm:text-[14px] font-normal leading-[21px] text-black">
                          {{ $solDesc }}
                        </p>
                      @endif
                      @if(count($solBullets) > 0)
                        <ul class="space-y-2.5 text-[13.5px] sm:text-[14px] leading-[20px] text-black w-full">
                          @foreach($solBullets as $bullet)
                            <li class="flex items-start gap-3">
                              <img src="{{ theme_asset('images/alliances/feature-check.svg') }}" alt="" class="w-[16px] h-[16px] shrink-0 mt-[2px]" />
                              <span>{{ ltrim($bullet, "-• \t") }}</span>
                            </li>
                          @endforeach
                        </ul>
                      @endif
                      <a href="{{ $solUrl }}"
                         :tabindex="activeSolution === {{ $idx }} ? 0 : -1"
                         class="inline-flex items-center gap-2 text-[13.5px] sm:text-[14px] font-medium text-[#04B1C7] hover:text-[#038d9f] hover:underline transition-colors pt-1 group/cta">
                        <span>{{ $solCta }}</span>
                        <svg class="w-[18px] h-[18px] group-hover/cta:translate-x-0.5 transition-transform" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.2">
                          <circle cx="9" cy="9" r="7.5" />
                          <path stroke-linecap="round" stroke-linejoin="round" d="M6.5 9h5m0 0L9.25 6.75M11.5 9l-2.25 2.25" />
                        </svg>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
          <div class="h-px w-full bg-[#E4EBFA] transition-opacity duration-300"
               :class="activeSolution === {{ $solutionItems->count() - 1 }} ? 'opacity-0' : 'opacity-100'"></div>
        </div>

        <!-- Right Visual Panel -->
        <div class="w-full lg:flex-1 lg:max-w-[574px]">
          <div class="backdrop-blur-[25px] bg-[rgba(209,219,229,0.5)] border border-white rounded-[20px] p-[14px] shadow-[0_20px_50px_rgba(148,163,184,0.18)]">
            <div class="relative w-full h-[320px] sm:h-[420px] lg:h-[465px] rounded-[12px] overflow-hidden bg-[#0B1726]">
              @foreach($solutionItems as $idx => $sol)
                @php
                    $solImg = $sol->getMeta('modules_image') ?: $sol->featured_image;
                    $solTitle = $sol->getTranslation('title', $currentLocale) ?? $sol->title;
                    $solUrl = $sol->getUrl($currentLocale);
                @endphp
                @if(!empty($solImg))
                  <a href="{{ $solUrl }}"
                     x-show="activeSolution === {{ $idx }} || (activeSolution === -1 && {{ $idx }} === 0)"
                     x-transition.opacity.duration.300ms
                     @if($idx !== 0) x-cloak @endif
                     class="block absolute inset-0 w-full h-full group/img">
                    <x-image :src="$solImg" :alt="$solTitle" sizes="(max-width: 1024px) 100vw, 560px" :placeholder="false" class="w-full h-full object-cover transition-transform duration-500 group-hover/img:scale-105" />
                  </a>
                @endif
              @endforeach
            </div>
          </div>
        </div>
      </div>
      @endif
    </div>
  </section>
</div>

<!-- ========================================================================= -->
<!-- 3. SHARED CONTACT FORM SECTION                                            -->
<!-- ========================================================================= -->
@include('csi::partials.contact-section')
@endsection
