<?php

namespace App\Services\Schema\Providers;

use App\Contracts\SchemaProviderInterface;
use App\Models\Page;
use Carbon\Carbon;

class PageSchemaProvider implements SchemaProviderInterface
{
    public function getIdentifier(): string
    {
        return 'pages';
    }

    public function getLabel(): string
    {
        return 'Published Pages';
    }

    protected function parseSinceDate(string $since): Carbon
    {
        $cleanSince = str_replace(' ', '+', urldecode($since));

        try {
            return is_numeric($cleanSince)
                ? Carbon::createFromTimestamp((int) $cleanSince)
                : Carbon::parse($cleanSince);
        } catch (\Throwable) {
            abort(422, 'Invalid since date format.');
        }
    }

    public function getNodes(?string $since = null, int $page = 1, int $perPage = 50): array
    {
        $query = Page::published()
            ->orderBy('updated_at', 'desc');

        if ($since !== null && $since !== '') {
            $query->where('updated_at', '>=', $this->parseSinceDate($since));
        }

        $pages = $query->skip(($page - 1) * $perPage)->take($perPage)->get();

        $baseUrl = rtrim((string) config('app.url', 'http://localhost'), '/');
        $orgId = $baseUrl.'/#organization';
        $websiteId = $baseUrl.'/#website';

        $nodes = [];
        foreach ($pages as $p) {
            $pageUrl = $baseUrl.'/'.ltrim((string) $p->slug, '/');
            $nodes[] = [
                '@type' => 'WebPage',
                '@id' => $pageUrl.'/#webpage',
                'url' => $pageUrl,
                'name' => $p->title,
                'description' => $p->getMetaDescription() ?: $p->title,
                'datePublished' => $p->created_at ? $p->created_at->toIso8601String() : null,
                'dateModified' => $p->updated_at ? $p->updated_at->toIso8601String() : null,
                'isPartOf' => [
                    '@id' => $websiteId,
                ],
                'publisher' => [
                    '@id' => $orgId,
                ],
            ];
        }

        return $nodes;
    }

    public function getTotalCount(?string $since = null): int
    {
        $query = Page::published();

        if ($since !== null && $since !== '') {
            $query->where('updated_at', '>=', $this->parseSinceDate($since));
        }

        return $query->count();
    }

    public function getMetadata(): array
    {
        return [
            'entity' => 'Page',
            'version' => '1.0',
        ];
    }
}
