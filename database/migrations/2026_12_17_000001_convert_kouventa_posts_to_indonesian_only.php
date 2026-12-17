<?php

use App\Services\Sitemap\SitemapBuilder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('posts')) {
            return;
        }

        $posts = DB::table('posts')->get();
        if ($posts->isEmpty()) {
            return;
        }

        $convertedPostIds = [];

        foreach ($posts as $post) {
            $translations = [];
            if (! empty($post->translations)) {
                $decoded = is_string($post->translations)
                    ? json_decode($post->translations, true)
                    : (array) $post->translations;
                if (is_array($decoded)) {
                    $translations = $decoded;
                }
            }

            $rawTitle = trim((string) ($post->title ?? ''));
            $rawSlug = trim((string) ($post->slug ?? ''));
            $rawExcerpt = $post->excerpt;
            $rawContent = $post->content;

            $idFields = is_array($translations['id'] ?? null) ? $translations['id'] : [];
            $idTitle = trim((string) ($idFields['title'] ?? ''));

            // Already converted to ID-only
            if ($rawTitle === '' && $idTitle !== '') {
                $convertedPostIds[] = $post->id;

                continue;
            }

            // Convert Indonesian posts (where ID translation matches raw column or was only saved in default tab)
            if ($rawTitle !== '' && ($idTitle === '' || $idTitle === $rawTitle)) {
                $translations['id'] = array_merge($idFields, [
                    'title' => $idTitle !== '' ? $idTitle : $rawTitle,
                    'slug' => trim((string) ($idFields['slug'] ?? '')) ?: $rawSlug,
                    'excerpt' => ($idFields['excerpt'] ?? null) !== null && trim((string) $idFields['excerpt']) !== ''
                        ? $idFields['excerpt']
                        : $rawExcerpt,
                    'content' => ($idFields['content'] ?? null) !== null && trim((string) $idFields['content']) !== ''
                        ? $idFields['content']
                        : $rawContent,
                ]);

                // Remove any duplicate 'en' key inside translations JSON if it matches Indonesian title
                if (isset($translations['en']) && is_array($translations['en'])) {
                    $enJsonTitle = trim((string) ($translations['en']['title'] ?? ''));
                    if ($enJsonTitle === '' || $enJsonTitle === $translations['id']['title']) {
                        unset($translations['en']);
                    }
                }

                DB::table('posts')
                    ->where('id', $post->id)
                    ->update([
                        'title' => '',
                        'excerpt' => null,
                        'content' => null,
                        'translations' => json_encode($translations, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                    ]);

                $convertedPostIds[] = $post->id;
            }
        }

        if (! empty($convertedPostIds) && Schema::hasTable('seo_meta')) {
            foreach ($convertedPostIds as $postId) {
                $rows = DB::table('seo_meta')
                    ->where('seoable_type', 'Plugins\\Posts\\Models\\Post')
                    ->where('seoable_id', $postId)
                    ->get();

                if ($rows->isEmpty()) {
                    continue;
                }

                $idRow = $rows->firstWhere('locale', 'id');
                $otherRows = $rows->filter(fn ($r) => $r->locale !== 'id');

                $mergeFields = [
                    'title',
                    'description',
                    'og_title',
                    'og_description',
                    'og_image_id',
                    'focus_keyword',
                    'ai_summary',
                    'schema_type',
                    'schema_data',
                ];

                if (! $idRow) {
                    $donor = $otherRows->first(fn ($r) => trim((string) ($r->title ?? '')) !== '' || trim((string) ($r->description ?? '')) !== '')
                        ?? $otherRows->first();

                    if ($donor) {
                        $canonical = $donor->canonical_url;
                        if (is_string($canonical) && str_contains($canonical, '/blog/') && ! str_contains($canonical, '/id/blog/')) {
                            $canonical = null;
                        }

                        DB::table('seo_meta')
                            ->where('id', $donor->id)
                            ->update([
                                'locale' => 'id',
                                'canonical_url' => $canonical,
                                'updated_at' => now(),
                            ]);

                        $otherRows = $otherRows->reject(fn ($r) => $r->id === $donor->id);
                    }
                } else {
                    $updates = [];
                    foreach ($otherRows as $donor) {
                        foreach ($mergeFields as $field) {
                            $currentVal = $idRow->{$field} ?? null;
                            $donorVal = $donor->{$field} ?? null;
                            if (($currentVal === null || trim((string) $currentVal) === '') && $donorVal !== null && trim((string) $donorVal) !== '') {
                                $updates[$field] = $donorVal;
                            }
                        }
                    }

                    $canonical = $idRow->canonical_url;
                    if (is_string($canonical) && str_contains($canonical, '/blog/') && ! str_contains($canonical, '/id/blog/')) {
                        $updates['canonical_url'] = null;
                    }

                    if (! empty($updates)) {
                        $updates['updated_at'] = now();
                        DB::table('seo_meta')
                            ->where('id', $idRow->id)
                            ->update($updates);
                    }
                }

                $deleteIds = $otherRows->pluck('id')->all();
                if (! empty($deleteIds)) {
                    DB::table('seo_meta')->whereIn('id', $deleteIds)->delete();
                }
            }
        }

        try {
            if (class_exists(SitemapBuilder::class)) {
                SitemapBuilder::clearCache();
            }
        } catch (\Throwable) {
            // Ignore cache clear failures during CLI bootstrap
        }
    }

    public function down(): void
    {
        // Non-destructive one-way locale normalization
    }
};
