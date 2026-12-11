<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', setting('site_name', 'Helios Mobility Suite | Enterprise Mobile Device Management Tools'))</title>
    <meta name="description" content="@yield('meta_description', setting('site_description', 'Helios Mobility Suite (HMS) is an enterprise mobility platform designed to address the real-world challenges businesses face in mobile device management and enterprise mobility adoption.'))">

    {{-- Open Graph / Social --}}
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', setting('site_name', 'Helios Mobility Suite | Enterprise Mobile Device Management Tools'))">
    <meta property="og:description" content="@yield('meta_description', setting('site_description', 'Helios Mobility Suite (HMS) is an enterprise mobility platform designed to address the real-world challenges businesses face in mobile device management and enterprise mobility adoption.'))">
    <meta property="og:image" content="{{ asset('wp-content/uploads/2024/09/Landing-page-design-bg-jpg.webp') }}">

    {{-- Twitter Card --}}
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('title', setting('site_name', 'Helios Mobility Suite | Enterprise Mobile Device Management Tools'))">
    <meta property="twitter:description" content="@yield('meta_description', setting('site_description', 'Helios Mobility Suite (HMS) is an enterprise mobility platform designed to address the real-world challenges businesses face in mobile device management and enterprise mobility adoption.'))">
    <meta property="twitter:image" content="{{ asset('wp-content/uploads/2024/09/Landing-page-design-bg-jpg.webp') }}">

    {{-- Favicons --}}
    <link rel="icon" href="{{ asset('wp-content/uploads/2024/09/HMS-favicon.webp') }}" sizes="192x192" />
    <link rel="apple-touch-icon" href="{{ asset('wp-content/uploads/2024/09/HMS-favicon.webp') }}" />

    {{-- DataLayer & Gtag Initialization --}}
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
    </script>

    {{-- SEO & Analytics Hook --}}
    @stack('meta')
    @if(view()->exists('google-site-kit::partials.tracking-snippet'))
        @include('google-site-kit::partials.tracking-snippet')
    @endif

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Theme CSS --}}
    <link rel="stylesheet" href="{{ asset('themes/default/assets/css/theme.css') }}">

    @livewireStyles
    @stack('styles')
</head>
<body class="bg-white text-brand-dark antialiased selection:bg-brand-blue selection:text-white @yield('body-class')">
    {{-- Google Tag Manager (noscript) --}}
    @if(setting('gsk_enabled', true) && ($gtmId = setting('gsk_gtm_id')))
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtmId }}"
        height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif

    {{-- Header & Navigation --}}
    @include('default::partials.header')

    {{-- Main Content --}}
    <main id="content">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('default::partials.footer')

    {{-- Modals & Floating Tools --}}
    @include('default::partials.whatsapp-modal')
    @include('default::partials.video-modal')
    @include('default::partials.back-to-top')
    @include('default::partials.referral-banner')

    @livewireScripts

    {{-- Theme JS --}}
    <script src="{{ asset('themes/default/assets/js/theme.js') }}"></script>

    @stack('scripts')
</body>
</html>
