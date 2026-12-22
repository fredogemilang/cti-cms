@php
    $siteName = config('app.name', 'Website');
    $faviconUrl = null;
    $homeUrl = '/';
    $pageTitle = 'Server Error';
    $heading = 'Internal Server Error';
    $message = 'Something went wrong on our server. Our team has been notified.';
    $backLabel = 'Back to Home';
    $themeSlug = isset($activeTheme) ? $activeTheme->slug : 'default';
    $localeCode = 'en';

    try {
        $localeCode = str_replace('_', '-', app()->getLocale());
        if (! isset($activeTheme) && function_exists('setting')) {
            $themeSlug = (string) setting('active_theme', 'default');
        }
        if (function_exists('setting')) {
            $siteName = (string) (setting('site_name', $siteName) ?: $siteName);
            $rawFavicon = setting('site_favicon');
            if ($rawFavicon && function_exists('resolve_block_asset')) {
                $faviconUrl = resolve_block_asset($rawFavicon);
            }
        }
        if (function_exists('t')) {
            $pageTitle = t('errors.500_title', $pageTitle);
            $heading = t('errors.500_heading', $heading);
            $message = t('errors.500_message', $message);
            $backLabel = t('errors.back_to_home', $backLabel);
        }
        if (function_exists('localized_url')) {
            $homeUrl = localized_url('/');
        }
    } catch (\Throwable) {
        // Fallback safely if DB is down so rendering 500 never causes a secondary crash
    }

    $themeManifestPath = base_path('themes/'.basename((string) $themeSlug).'/theme.json');
    $themeManifest = is_file($themeManifestPath) ? (json_decode((string) file_get_contents($themeManifestPath), true) ?: []) : [];
    $primaryColor = data_get($themeManifest, 'colors.primary', '#2563eb');
    $primaryHover = data_get($themeManifest, 'colors.primary_hover', '#1d4ed8');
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
    @if(isset($activeTheme) && file_exists(public_path('themes/' . $activeTheme->slug . '/assets/css/theme.css')))
        <link rel="stylesheet" href="{{ asset('themes/' . $activeTheme->slug . '/assets/css/theme.css') }}">
    @endif
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --color-primary: {{ $primaryColor }};
            --color-primary-hover: {{ $primaryHover }};
        }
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
        .err-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 5rem;
            height: 5rem;
            border-radius: 1rem;
            margin-bottom: 1.5rem;
            border: 1px solid color-mix(in srgb, var(--color-primary, {{ $primaryColor }}) 25%, transparent);
            background-color: color-mix(in srgb, var(--color-primary, {{ $primaryColor }}) 10%, transparent);
            color: var(--color-primary, {{ $primaryColor }});
        }
        .err-code {
            font-size: 1.875rem;
            line-height: 2.25rem;
            font-weight: 800;
            letter-spacing: -0.025em;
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
        .err-actions {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }
        @media (min-width: 640px) {
            .err-actions { flex-direction: row; }
        }
        .btn-theme-primary {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            background-color: var(--color-primary, {{ $primaryColor }});
            color: #ffffff;
            font-weight: 600;
            font-size: 0.875rem;
            line-height: 1.25rem;
            text-decoration: none;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            transition: background-color 150ms ease-in-out;
        }
        @media (min-width: 640px) {
            .btn-theme-primary { width: auto; }
        }
        .btn-theme-primary:hover {
            background-color: var(--color-primary-hover, {{ $primaryHover }});
        }
        .err-footer {
            font-size: 0.75rem;
            line-height: 1rem;
            color: #a1a1aa;
            border-top: 1px solid #f4f4f5;
            padding-top: 1.5rem;
            margin-top: 2rem;
        }
    </style>
</head>
<body class="err-body">
    <div class="err-card">
        <div class="err-badge">
            <span class="err-code">500</span>
        </div>
        <h1 class="err-heading">{{ $heading }}</h1>
        <p class="err-message">{{ $message }}</p>
        <div class="err-actions">
            <a href="{{ $homeUrl }}" class="btn-theme-primary">{{ $backLabel }}</a>
        </div>
        <div class="err-footer">
            &copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.
        </div>
    </div>
</body>
</html>
