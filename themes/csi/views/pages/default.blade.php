@extends('csi::layouts.app')

@section('content')
<section class="py-16 sm:py-24 bg-white">
  <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 xl:px-[120px]">
    <h1 class="text-[44px] leading-[1.2] sm:text-5xl md:text-6xl lg:text-[64px] xl:text-[72px] font-extrabold text-slate-900 tracking-tight mb-6">
      {{ $page->getTranslation('title') ?? $page->title }}
    </h1>
    @foreach($page->blocks as $block)
      <div class="prose max-w-none text-slate-700 mb-6">
        @if(is_string($block->localizedValue()))
          {!! $block->localizedValue() !!}
        @endif
      </div>
    @endforeach
  </div>
</section>
@endsection
