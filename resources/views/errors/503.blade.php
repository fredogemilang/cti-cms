@php
    $siteName = config('app.name', 'Website');
    $faviconUrl = null;
    $pageTitle = 'System Under Maintenance';
    $heading = 'System Under Maintenance';
    $message = 'We are currently performing scheduled maintenance to enhance your experience. We will be back online shortly.';
    $localeCode = 'en';

    try {
        $localeCode = str_replace('_', '-', app()->getLocale());
        if (function_exists('setting')) {
            $siteName = (string) (setting('site_name', $siteName) ?: $siteName);
            $rawFavicon = setting('site_favicon');
            if ($rawFavicon && function_exists('resolve_block_asset')) {
                $faviconUrl = resolve_block_asset($rawFavicon);
            }
        }
        if (function_exists('t')) {
            $pageTitle = t('errors.503_title', $pageTitle);
            $heading = t('errors.503_heading', $heading);
            $message = t('errors.503_message', $message);
        }
    } catch (\Throwable) {
        // Fallback safely if DB is unreachable during maintenance
    }
@endphp
<!DOCTYPE html>
<html lang="{{ $localeCode }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }} - {{ $siteName }}</title>
    @if($faviconUrl)
        <link rel="icon" href="{{ $faviconUrl }}">
    @endif
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body.err-body {
            background-color: #fafafa;
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            color: #18181b;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            -webkit-font-smoothing: antialiased;
        }
        .err-card {
            max-width: 32rem;
            width: 100%;
            background-color: #ffffff;
            border-radius: 1.5rem;
            padding: 2rem;
            border: 1px solid rgba(228, 228, 231, 0.8);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        @media (min-width: 640px) {
            .err-card { padding: 3rem; }
        }
        .err-badge-amber {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 5rem;
            height: 5rem;
            border-radius: 1rem;
            background-color: #fffbeb;
            color: #d97706;
            margin-bottom: 1.5rem;
            border: 1px solid #fef3c7;
        }
        .err-heading {
            font-size: 1.5rem;
            line-height: 2rem;
            font-weight: 800;
            letter-spacing: -0.025em;
            color: #18181b;
            margin-bottom: 0.75rem;
        }
        @media (min-width: 640px) {
            .err-heading { font-size: 1.875rem; line-height: 2.25rem; }
        }
        .err-message {
            color: #52525b;
            margin-bottom: 2rem;
            line-height: 1.625;
            font-size: 1rem;
        }
        .err-footer {
            font-size: 0.75rem;
            line-height: 1rem;
            color: #a1a1aa;
            border-top: 1px solid #f4f4f5;
            padding-top: 1.5rem;
        }
    </style>
</head>
<body class="err-body">
    <div class="err-card">
        <div class="err-badge-amber">
            <svg width="40" height="40" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
            </svg>
        </div>
        <h1 class="err-heading">{{ $heading }}</h1>
        <p class="err-message">{{ $message }}</p>
        <div class="err-footer">
            &copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.
        </div>
    </div>
</body>
</html>
