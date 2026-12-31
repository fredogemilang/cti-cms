<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Content Security Policy (CSP)
    |--------------------------------------------------------------------------
    |
    | Enable CSP header injection via SecurityHeaders middleware.
    | Disabled by default to prevent breaking custom inline scripts/styles in themes.
    |
    */
    'csp_enabled' => (bool) env('SECURITY_CSP_ENABLED', false),

    'csp_policy' => (string) env('SECURITY_CSP_POLICY', ''),

    /*
    |--------------------------------------------------------------------------
    | Single Active Session Enforcement
    |--------------------------------------------------------------------------
    |
    | When enabled, signing in to the control panel invalidates any previously
    | active sessions for the same user across other browsers or devices.
    |
    */
    'single_session_enabled' => (bool) env('SECURITY_SINGLE_SESSION', true),

    /*
    |--------------------------------------------------------------------------
    | XSRF-TOKEN Cookie Emission
    |--------------------------------------------------------------------------
    |
    | Controls whether Laravel's PreventRequestForgery middleware attaches the
    | non-HttpOnly XSRF-TOKEN cookie to web responses. Themes using the
    | /_deferred/csrf endpoint can set SECURITY_XSRF_COOKIE_ENABLED=false so
    | every cookie emitted by the server carries HttpOnly.
    |
    */
    'xsrf_cookie_enabled' => (bool) env('SECURITY_XSRF_COOKIE_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Health Check Endpoint (/up) Allowed IPs
    |--------------------------------------------------------------------------
    |
    | Comma-separated list of IP addresses permitted to access the /up health
    | endpoint. Requests from any other IP receive a 404 Not Found response.
    |
    */
    'health_check_ips' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('SECURITY_HEALTH_CHECK_IPS', '127.0.0.1,::1'))
    ))),
];
