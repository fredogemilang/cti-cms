<?php

use App\Http\Middleware\ApiAuth;
use App\Http\Middleware\ApiCors;
use App\Http\Middleware\CheckPermission;
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\CompressResponse;
use App\Http\Middleware\EnforceTwoFactor;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\HandleRedirects;
use App\Http\Middleware\InjectSeoTags;
use App\Http\Middleware\Log404;
use App\Http\Middleware\LSCacheHeaders;
use App\Http\Middleware\OptimizeHtml;
use App\Http\Middleware\PageCache;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetLocale;
use App\Http\Middleware\VerifyCsrfToken;
use App\Models\NotFoundLog;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        apiPrefix: 'api',
        commands: __DIR__.'/../routes/console.php',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'permission' => CheckPermission::class,
            'role' => CheckRole::class,
            'enforce-2fa' => EnforceTwoFactor::class,
            'api.auth' => ApiAuth::class,
            'api.cors' => ApiCors::class,
        ]);

        // Raw cookies so web servers (LiteSpeed) can inspect them directly:
        // - XSRF-TOKEN: CSRF token for full-page cache forms
        // - cms_logged_in: Tells LiteSpeed to bypass cache for logged-in admins
        $middleware->encryptCookies(['XSRF-TOKEN', 'cms_logged_in']);

        if ($trustedProxies = env('TRUSTED_PROXIES')) {
            $middleware->trustProxies(at: $trustedProxies);
        }

        // Run redirect rules before route matching (so 404 paths can still redirect).
        $middleware->prepend(HandleRedirects::class);

        // Apply defensive HTTP headers globally so 404/405/302 responses also carry CSP & HSTS.
        $middleware->append(SecurityHeaders::class);

        // Set app locale from query → session → cookie → setting.
        $middleware->web(
            append: [
                SetLocale::class,
                EnsureUserIsActive::class,
                CompressResponse::class,
                LSCacheHeaders::class,
                PageCache::class,
                OptimizeHtml::class,
                InjectSeoTags::class,
                Log404::class,
            ],
            replace: [
                PreventRequestForgery::class => VerifyCsrfToken::class,
            ],
        );

        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
    })
    ->withSchedule(function (Schedule $schedule): void {
        // Auto-complete events that have ended.
        // The Events plugin was removed as client-specific (commit a5bf328) — the
        // command no-ops safely when the plugin is absent, so the schedule never
        // crashes if a client installs/uninstalls it.
        $schedule->command('events:complete-expired')->dailyAt('00:01')->onOneServer();

        // Prune old audit log entries (default 90 days, configurable via setting)
        $schedule->command('activity:prune')->dailyAt('03:00')->onOneServer();

        // Prune resolved 404 logs older than 90 days
        $schedule->call(fn () => NotFoundLog::prune(90))
            ->name('prune-404-logs')->dailyAt('03:15')->onOneServer();

        // Flip scheduled content to published once published_at arrives.
        $schedule->command('content:publish-scheduled')->everyMinute()->withoutOverlapping();

        // Purge trash older than retention window (default 30 days).
        $schedule->command('content:purge-trash')->dailyAt('02:30')->onOneServer();

        // Preload and warm full-page cache before morning traffic peaks.
        $schedule->command('page-cache:warm')->dailyAt('03:30')->onOneServer();

        // Cron-driven queue worker for shared hosting (no daemon allowed).
        // Each minute we drain pending jobs and exit before the next tick.
        // --stop-when-empty: exit as soon as the queue is empty
        // --max-time=55:     hard cap so we never collide with the next minute
        // --max-jobs=100:    safety cap per run
        // --tries=3 / --backoff=10: retry transient failures
        // withoutOverlapping(): RateLimiter-backed mutex so two ticks never race
        $schedule->command('queue:work', [
            '--stop-when-empty',
            '--max-time=55',
            '--max-jobs=100',
            '--tries=3',
            '--backoff=10',
        ])->everyMinute()->withoutOverlapping(60)->runInBackground();

        // Prune failed jobs older than 14 days to keep the table small.
        $schedule->command('queue:prune-failed', ['--hours=336'])->dailyAt('03:30')->onOneServer();
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (MethodNotAllowedHttpException $e, Request $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['message' => 'Method Not Allowed.'], 405, $e->getHeaders());
            }
        });

        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['message' => 'Not Found.'], 404, $e->getHeaders());
            }
        });
    })->create();
