@extends('default::layouts.app')

@section('title', ($entry->title ?? 'Use Case') . ' - Helios Mobility Suite')
@section('meta_description', $entry->excerpt ?? 'Enterprise mobile device management and mobility solutions for industry.')

@section('content')
    <!-- Hero Banner -->
    <section class="relative overflow-hidden bg-cover bg-center bg-no-repeat pt-14 pb-12 lg:pt-20 lg:pb-16 text-center" style="background-image: url('{{ asset('wp-content/uploads/2024/09/Group-1896-1-jpg.webp') }}');">
      <div class="max-w-4xl mx-auto px-4 sm:px-6">
        <div class="inline-block mb-3">
          <span class="hms-badge-white">Industry Use Case</span>
        </div>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight mb-4">{{ $entry->title }}</h1>
        @if($entry->excerpt)
          <p class="text-base sm:text-lg text-blue-100 max-w-2xl mx-auto leading-relaxed">
            {{ $entry->excerpt }}
          </p>
        @endif
      </div>
    </section>

    <!-- Main Content -->
    <section class="py-16 lg:py-24 bg-white">
      <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
          {!! $entry->content !!}
        </div>

        <div class="mt-16 pt-8 border-t border-gray-100 flex flex-wrap items-center justify-between gap-4">
          <a href="{{ url('/used-case') }}" class="inline-flex items-center gap-2 font-semibold text-brand-blue hover:underline text-sm">
            &larr; Back to all Use Cases
          </a>
          <a href="{{ localized_url('/free-trial') }}" class="btn-primary px-6 py-3 rounded-xl text-sm font-bold shadow-md">
            Request Free Trial
          </a>
        </div>
      </div>
    </section>
@endsection
