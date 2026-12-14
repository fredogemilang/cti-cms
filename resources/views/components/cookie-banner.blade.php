@props([
    'accent' => null,
    'accentHover' => null,
    'privacyUrl' => null,
    'mobileBottom' => null,
])
@if(filter_var(setting('enable_cookie_consent', false), FILTER_VALIDATE_BOOLEAN))
@php
    $currentLocale = app()->getLocale();
    $isIdLocale = str_starts_with(strtolower($currentLocale), 'id');

    $resolvedAccent = $accent ?: '#0f172a';
    $resolvedAccentHover = $accentHover ?: ($accent ? '#0398ac' : '#1e293b');
    $resolvedMobileBottom = $mobileBottom ?: '16px';

    $resolvedPrivacyUrl = $privacyUrl;
    if ($resolvedPrivacyUrl === null) {
        try {
            $privacyPage = \App\Models\Page::query()
                ->where('status', 'published')
                ->whereIn('slug', ['privacy-policy', 'kebijakan-privasi', 'privacy'])
                ->first();
            if ($privacyPage) {
                $localizedSlug = method_exists($privacyPage, 'translate')
                    ? ($privacyPage->translate('slug', $currentLocale) ?: $privacyPage->slug)
                    : $privacyPage->slug;
                $resolvedPrivacyUrl = function_exists('localized_url')
                    ? localized_url('/' . ltrim((string) $localizedSlug, '/'))
                    : url('/' . ltrim((string) $localizedSlug, '/'));
            }
        } catch (\Throwable $e) {
            $resolvedPrivacyUrl = null;
        }
    }

    $bannerTitle = function_exists('t')
        ? t('cookie_consent.title', $isIdLocale ? 'Kami menghargai privasi Anda' : 'We value your privacy')
        : ($isIdLocale ? 'Kami menghargai privasi Anda' : 'We value your privacy');

    $bannerMessage = function_exists('t')
        ? t('cookie_consent.message', $isIdLocale
            ? 'Kami menggunakan cookie untuk memastikan situs web berfungsi optimal serta meningkatkan pengalaman penelusuran Anda.'
            : 'We use cookies to ensure our website functions properly and to enhance your browsing experience.')
        : ($isIdLocale
            ? 'Kami menggunakan cookie untuk memastikan situs web berfungsi optimal serta meningkatkan pengalaman penelusuran Anda.'
            : 'We use cookies to ensure our website functions properly and to enhance your browsing experience.');

    $privacyLinkLabel = function_exists('t')
        ? t('cookie_consent.privacy_link', $isIdLocale ? 'Kebijakan Privasi' : 'Privacy Policy')
        : ($isIdLocale ? 'Kebijakan Privasi' : 'Privacy Policy');

    $acceptAllLabel = function_exists('t')
        ? t('cookie_consent.accept_all', $isIdLocale ? 'Terima Semua' : 'Accept All')
        : ($isIdLocale ? 'Terima Semua' : 'Accept All');

    $essentialOnlyLabel = function_exists('t')
        ? t('cookie_consent.essential_only', $isIdLocale ? 'Hanya Esensial' : 'Essential Only')
        : ($isIdLocale ? 'Hanya Esensial' : 'Essential Only');

    $closeLabel = function_exists('t')
        ? t('cookie_consent.close', $isIdLocale ? 'Tutup' : 'Close')
        : ($isIdLocale ? 'Tutup' : 'Close');
@endphp
<style>
#cms-cookie-banner {
    --cms-cookie-accent: {{ $resolvedAccent }};
    --cms-cookie-accent-hover: {{ $resolvedAccentHover }};
    --cms-cookie-mobile-bottom: {{ $resolvedMobileBottom }};
    box-sizing: border-box !important;
    position: fixed !important;
    bottom: 24px !important;
    right: 24px !important;
    left: auto !important;
    max-width: 430px !important;
    width: calc(100% - 48px) !important;
    z-index: 99998 !important;
    background: rgba(255, 255, 255, 0.97) !important;
    backdrop-filter: blur(16px) !important;
    -webkit-backdrop-filter: blur(16px) !important;
    border: 1px solid rgba(226, 232, 240, 0.95) !important;
    border-radius: 18px !important;
    box-shadow: 0 22px 54px -12px rgba(15, 23, 42, 0.2), 0 6px 18px -4px rgba(15, 23, 42, 0.08) !important;
    padding: 20px !important;
    color: #1e293b !important;
    font-family: inherit !important;
    display: none;
    opacity: 0;
    transform: translateY(16px) scale(0.98);
    transition: opacity 0.28s cubic-bezier(0.16, 1, 0.3, 1), transform 0.28s cubic-bezier(0.16, 1, 0.3, 1);
}
#cms-cookie-banner *,
#cms-cookie-banner *::before,
#cms-cookie-banner *::after {
    box-sizing: border-box !important;
}
#cms-cookie-banner.is-mounted {
    display: block !important;
}
#cms-cookie-banner.is-visible {
    opacity: 1 !important;
    transform: translateY(0) scale(1) !important;
}
#cms-cookie-banner .cms-cb-row {
    display: flex !important;
    align-items: flex-start !important;
    gap: 14px !important;
}
#cms-cookie-banner .cms-cb-icon {
    width: 40px !important;
    height: 40px !important;
    min-width: 40px !important;
    border-radius: 12px !important;
    background: color-mix(in srgb, var(--cms-cookie-accent) 12%, #ffffff) !important;
    color: var(--cms-cookie-accent) !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
}
#cms-cookie-banner .cms-cb-body {
    flex: 1 1 0% !important;
    min-width: 0 !important;
}
#cms-cookie-banner .cms-cb-head {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 8px !important;
    margin-bottom: 6px !important;
}
#cms-cookie-banner .cms-cb-title {
    margin: 0 !important;
    font-size: 15px !important;
    font-weight: 700 !important;
    line-height: 1.35 !important;
    letter-spacing: -0.01em !important;
    color: #0f172a !important;
}
#cms-cookie-banner .cms-cb-close {
    background: transparent !important;
    border: none !important;
    color: #94a3b8 !important;
    padding: 4px !important;
    margin: -4px -4px -4px 0 !important;
    border-radius: 8px !important;
    cursor: pointer !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    transition: background-color 0.15s ease, color 0.15s ease !important;
}
#cms-cookie-banner .cms-cb-close:hover {
    background: #f1f5f9 !important;
    color: #334155 !important;
}
#cms-cookie-banner .cms-cb-text {
    margin: 0 !important;
    font-size: 12.5px !important;
    line-height: 1.55 !important;
    color: #475569 !important;
}
#cms-cookie-banner .cms-cb-link {
    color: var(--cms-cookie-accent) !important;
    font-weight: 600 !important;
    text-decoration: underline !important;
    text-underline-offset: 2px !important;
    margin-left: 4px !important;
}
#cms-cookie-banner .cms-cb-link:hover {
    color: var(--cms-cookie-accent-hover) !important;
}
#cms-cookie-banner .cms-cb-actions {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    margin-top: 14px !important;
}
#cms-cookie-banner .cms-cb-btn-primary,
#cms-cookie-banner .cms-cb-btn-secondary {
    flex: 1 1 0% !important;
    padding: 10px 14px !important;
    border-radius: 11px !important;
    font-size: 12.5px !important;
    line-height: 1.25 !important;
    cursor: pointer !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    text-align: center !important;
    text-decoration: none !important;
    transition: all 0.18s ease !important;
}
#cms-cookie-banner .cms-cb-btn-primary {
    background-color: var(--cms-cookie-accent) !important;
    color: #ffffff !important;
    font-weight: 700 !important;
    border: 1px solid var(--cms-cookie-accent) !important;
    box-shadow: 0 6px 16px -4px color-mix(in srgb, var(--cms-cookie-accent) 45%, transparent) !important;
}
#cms-cookie-banner .cms-cb-btn-primary:hover {
    background-color: var(--cms-cookie-accent-hover) !important;
    border-color: var(--cms-cookie-accent-hover) !important;
    transform: translateY(-1px) !important;
}
#cms-cookie-banner .cms-cb-btn-secondary {
    background-color: #f1f5f9 !important;
    color: #334155 !important;
    font-weight: 600 !important;
    border: 1px solid #e2e8f0 !important;
}
#cms-cookie-banner .cms-cb-btn-secondary:hover {
    background-color: #e2e8f0 !important;
    color: #0f172a !important;
}
@media (max-width: 1023px) {
    #cms-cookie-banner {
        bottom: var(--cms-cookie-mobile-bottom) !important;
    }
}
@media (max-width: 640px) {
    #cms-cookie-banner {
        left: 14px !important;
        right: 14px !important;
        max-width: none !important;
        width: auto !important;
        padding: 16px !important;
    }
}
</style>

<div id="cms-cookie-banner" role="region" aria-label="{{ $bannerTitle }}">
    <div class="cms-cb-row">
        <div class="cms-cb-icon" aria-hidden="true">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21a9 9 0 1 0-9-9c0 4.97 4.03 9 9 9Z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M8.5 8.5h.01M15.5 8.5h.01M12 12.5h.01M9.5 16h.01M14.5 15.5h.01"></path>
            </svg>
        </div>

        <div class="cms-cb-body">
            <div class="cms-cb-head">
                <h4 class="cms-cb-title">{{ $bannerTitle }}</h4>
                <button type="button" class="cms-cb-close" data-cookie-consent="essential" aria-label="{{ $closeLabel }}" title="{{ $closeLabel }}">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <p class="cms-cb-text">
                {{ $bannerMessage }}
                @if(!empty($resolvedPrivacyUrl))
                    <a href="{{ $resolvedPrivacyUrl }}" class="cms-cb-link">{{ $privacyLinkLabel }}</a>
                @endif
            </p>

            <div class="cms-cb-actions">
                <button type="button" class="cms-cb-btn-primary" data-cookie-consent="all">
                    {{ $acceptAllLabel }}
                </button>
                <button type="button" class="cms-cb-btn-secondary" data-cookie-consent="essential">
                    {{ $essentialOnlyLabel }}
                </button>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var banner = document.getElementById('cms-cookie-banner');
    if (!banner) return;

    var saved = null;
    try {
        saved = window.localStorage.getItem('cookie_consent');
    } catch (e) {}

    if (saved === 'accepted' || saved === 'all' || saved === 'essential') {
        return;
    }

    banner.classList.add('is-mounted');
    window.requestAnimationFrame(function () {
        window.requestAnimationFrame(function () {
            banner.classList.add('is-visible');
        });
    });

    function saveChoice(level) {
        try {
            window.localStorage.setItem('cookie_consent', level);
        } catch (e) {}

        if (typeof window.gtag === 'function') {
            var granted = level === 'all' ? 'granted' : 'denied';
            window.gtag('consent', 'update', {
                analytics_storage: granted,
                ad_storage: granted,
                ad_user_data: granted,
                ad_personalization: granted
            });
        }

        try {
            window.dispatchEvent(new CustomEvent('cms:cookie-consent', { detail: { consent: level } }));
        } catch (e) {}

        banner.classList.remove('is-visible');
        window.setTimeout(function () {
            banner.classList.remove('is-mounted');
        }, 300);
    }

    var buttons = banner.querySelectorAll('[data-cookie-consent]');
    for (var i = 0; i < buttons.length; i++) {
        buttons[i].addEventListener('click', function () {
            saveChoice(this.getAttribute('data-cookie-consent') || 'essential');
        });
    }
})();
</script>
@endif
