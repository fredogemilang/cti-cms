<?php

namespace App\Http\Controllers;

use App\Services\Sitemap\SitemapBuilder;
use App\Services\Sitemap\SitemapRenderer;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;

class SitemapController extends Controller
{
    public function index(SitemapBuilder $builder, SitemapRenderer $renderer): Response
    {
        abort_unless(setting('seo_sitemap_enabled', true), 404);

        $xml = $this->withCanonicalRootUrl(function () use ($builder, $renderer) {
            return Cache::remember('sitemap.xml_index_v2', now()->addHour(), function () use ($builder, $renderer) {
                $indexSitemaps = $builder->getIndexSitemaps();

                return $renderer->renderIndex($indexSitemaps);
            });
        });

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'X-Robots-Tag' => 'noindex',
        ]);
    }

    public function showType(string $type, SitemapBuilder $builder, SitemapRenderer $renderer): Response
    {
        abort_unless(setting('seo_sitemap_enabled', true), 404);

        $cleanType = str_replace('-sitemap.xml', '', $type);
        $cleanType = str_replace('.xml', '', $cleanType);
        $cacheKey = "sitemap_type_{$cleanType}_v2";

        $xml = $this->withCanonicalRootUrl(function () use ($cleanType, $cacheKey, $builder, $renderer) {
            $cached = Cache::get($cacheKey);
            if (is_string($cached) && $cached !== '') {
                return $cached;
            }

            $urls = match ($cleanType) {
                'page', 'pages' => $builder->getPageUrls(),
                'post', 'posts' => $builder->getPostUrls(),
                'taxonomy', 'taxonomies' => $builder->getTaxonomyUrls(),
                default => $builder->getCptUrls($cleanType),
            };

            if (empty($urls) && $cleanType === 'all') {
                $urls = $builder->getAllUrls();
            }

            abort_if(empty($urls), 404);

            $rendered = $renderer->renderUrlSet($urls);
            Cache::put($cacheKey, $rendered, now()->addHour());

            return $rendered;
        });

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'X-Robots-Tag' => 'noindex',
        ]);
    }

    /**
     * Force canonical APP_URL root while generating/caching sitemap XML
     * so spoofed Host headers can never poison cached sitemap links.
     *
     * @template T
     *
     * @param  callable(): T  $callback
     * @return T
     */
    protected function withCanonicalRootUrl(callable $callback): mixed
    {
        $appUrl = rtrim((string) config('app.url'), '/');
        if ($appUrl !== '') {
            URL::forceRootUrl($appUrl);
        }

        try {
            return $callback();
        } finally {
            if ($appUrl !== '') {
                URL::forceRootUrl(null);
            }
        }
    }
}
