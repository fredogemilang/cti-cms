<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CaptchaService
{
    /**
     * Supported CAPTCHA providers.
     */
    public const PROVIDERS = [
        'none' => 'No CAPTCHA',
        'recaptcha_v2' => 'Google reCAPTCHA v2',
        'recaptcha_v3' => 'Google reCAPTCHA v3',
        'turnstile' => 'Cloudflare Turnstile',
    ];

    private const GOOGLE_TEST_SITE_KEY = '6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI';

    private const GOOGLE_TEST_SECRET_KEY = '6LeIxAcTAAAAAGG-vFI1TnRWxMZNFuojJ4WifJWe';

    private const TURNSTILE_TEST_SITE_KEYS = [
        '1x00000000000000000000AA',
        '3x00000000000000000000FF',
    ];

    private const TURNSTILE_TEST_SECRET_KEY = '1x0000000000000000000000000000000AA';

    /**
     * Verify CAPTCHA response.
     */
    public function verify(string $provider, string $response, ?string $ip = null): bool
    {
        if (empty($response)) {
            return false;
        }

        return match ($provider) {
            'recaptcha_v2', 'recaptcha_v3' => $this->verifyRecaptcha($response, $ip),
            'turnstile' => $this->verifyTurnstile($response, $ip),
            default => true, // No captcha = always pass
        };
    }

    /**
     * Verify Google reCAPTCHA.
     */
    protected function verifyRecaptcha(string $response, ?string $ip = null): bool
    {
        $secretKey = trim((string) config('services.recaptcha.secret_key'));
        $siteKey = trim((string) config('services.recaptcha.site_key'));

        if ($secretKey === '') {
            Log::error('reCAPTCHA verification rejected: secret key is not configured.');

            return false;
        }

        if (app()->environment('production') && ($secretKey === self::GOOGLE_TEST_SECRET_KEY || $siteKey === self::GOOGLE_TEST_SITE_KEY)) {
            Log::error('reCAPTCHA verification rejected: Google public test key cannot be used in production.');

            return false;
        }

        try {
            $result = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $secretKey,
                'response' => $response,
                'remoteip' => $ip,
            ]);

            $data = $result->json();

            // For v3, also check score
            if (isset($data['score'])) {
                $minScore = config('services.recaptcha.min_score', 0.5);

                return ($data['success'] ?? false) && $data['score'] >= $minScore;
            }

            return $data['success'] ?? false;
        } catch (\Exception $e) {
            Log::error('reCAPTCHA verification failed: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Verify Cloudflare Turnstile.
     */
    protected function verifyTurnstile(string $response, ?string $ip = null): bool
    {
        $secretKey = trim((string) config('services.turnstile.secret_key'));
        $siteKey = trim((string) config('services.turnstile.site_key'));

        if ($secretKey === '') {
            Log::error('Turnstile verification rejected: secret key is not configured.');

            return false;
        }

        if (app()->environment('production') && ($secretKey === self::TURNSTILE_TEST_SECRET_KEY || in_array($siteKey, self::TURNSTILE_TEST_SITE_KEYS, true))) {
            Log::error('Turnstile verification rejected: Turnstile dummy test key cannot be used in production.');

            return false;
        }

        try {
            $result = Http::asForm()->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                'secret' => $secretKey,
                'response' => $response,
                'remoteip' => $ip,
            ]);

            $data = $result->json();

            return $data['success'] ?? false;
        } catch (\Exception $e) {
            Log::error('Turnstile verification failed: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Render CAPTCHA widget HTML.
     */
    public function renderWidget(string $provider): string
    {
        return match ($provider) {
            'recaptcha_v2' => $this->renderRecaptchaV2(),
            'recaptcha_v3' => $this->renderRecaptchaV3(),
            'turnstile' => $this->renderTurnstile(),
            default => '',
        };
    }

    /**
     * Render reCAPTCHA v2 widget.
     */
    protected function renderRecaptchaV2(): string
    {
        $siteKey = config('services.recaptcha.site_key');
        if (empty($siteKey)) {
            return '';
        }

        return '
        <div class="mb-3">
            <div class="g-recaptcha" data-sitekey="'.e($siteKey).'" style="min-height:78px"></div>
        </div>
        <script>
        (function(){
            if(window.__ctiRecaptchaLazyInit){return;}
            window.__ctiRecaptchaLazyInit=true;
            var loaded=false;
            function loadRecaptcha(){
                if(loaded){return;}
                loaded=true;
                if(document.querySelector(\'script[src*="google.com/recaptcha/api.js"]\')){return;}
                var s=document.createElement("script");
                s.src="https://www.google.com/recaptcha/api.js";
                s.async=true;
                s.defer=true;
                document.head.appendChild(s);
            }
            function init(){
                var els=document.querySelectorAll(".g-recaptcha");
                if(!els.length){return;}
                var obs=("IntersectionObserver" in window)?new IntersectionObserver(function(entries){
                    for(var i=0;i<entries.length;i++){
                        if(entries[i].isIntersecting){obs.disconnect();loadRecaptcha();break;}
                    }
                },{rootMargin:"250px 0px"}):null;
                if(!obs){loadRecaptcha();return;}
                for(var i=0;i<els.length;i++){
                    obs.observe(els[i]);
                    var form=els[i].closest("form");
                    if(form){
                        form.addEventListener("focusin",loadRecaptcha,{once:true,passive:true});
                        form.addEventListener("pointerenter",loadRecaptcha,{once:true,passive:true});
                        form.addEventListener("touchstart",loadRecaptcha,{once:true,passive:true});
                    }
                }
            }
            if(document.readyState==="loading"){
                document.addEventListener("DOMContentLoaded",init,{once:true});
            }else{
                init();
            }
        })();
        </script>';
    }

    /**
     * Render reCAPTCHA v3 widget (invisible).
     */
    protected function renderRecaptchaV3(): string
    {
        $siteKey = config('services.recaptcha.site_key');
        if (empty($siteKey)) {
            return '';
        }

        return '
        <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">
        <script src="https://www.google.com/recaptcha/api.js?render='.e($siteKey).'"></script>
        <script>
            grecaptcha.ready(function() {
                document.querySelectorAll("form.form-dynamic").forEach(function(form) {
                    form.addEventListener("submit", function(e) {
                        e.preventDefault();
                        grecaptcha.execute("'.e($siteKey).'", {action: "submit"}).then(function(token) {
                            document.getElementById("g-recaptcha-response").value = token;
                            form.submit();
                        });
                    });
                });
            });
        </script>';
    }

    /**
     * Render Cloudflare Turnstile widget.
     */
    protected function renderTurnstile(): string
    {
        $siteKey = config('services.turnstile.site_key');
        if (empty($siteKey)) {
            return '';
        }

        return '
        <div class="mb-3">
            <div class="cf-turnstile" data-sitekey="'.e($siteKey).'" data-theme="auto"></div>
        </div>
        <script>
            if (!window.turnstile && !document.querySelector("script[src*=\"turnstile/v0/api.js\"]")) {
                const s = document.createElement("script");
                s.src = "https://challenges.cloudflare.com/turnstile/v0/api.js";
                s.async = true; s.defer = true;
                document.head.appendChild(s);
            }
        </script>';
    }

    /**
     * Get the response field name for a provider.
     */
    public function getResponseFieldName(string $provider): string
    {
        return match ($provider) {
            'recaptcha_v2', 'recaptcha_v3' => 'g-recaptcha-response',
            'turnstile' => 'cf-turnstile-response',
            default => '',
        };
    }
}
