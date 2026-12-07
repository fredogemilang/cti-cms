<?php

namespace Plugins\PartnerStories\Support;

use App\Models\Media;
use App\Models\Setting;
use App\Services\CacheManager;
use App\Services\MediaService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PartnerStoriesStore
{
    public const SETTING_KEY = 'partner_stories_items';

    public static function extractYoutubeId(string $url): ?string
    {
        $url = trim($url);
        if ($url === '') {
            return null;
        }

        if (preg_match('/^[a-zA-Z0-9_-]{11}$/', $url)) {
            return $url;
        }

        $parts = parse_url($url);
        if (! is_array($parts)) {
            return null;
        }

        $host = strtolower($parts['host'] ?? '');
        $path = trim((string) ($parts['path'] ?? ''), '/');

        if ($host === 'youtu.be' && $path !== '') {
            $candidate = explode('/', $path)[0];

            return preg_match('/^[a-zA-Z0-9_-]{11}$/', $candidate) ? $candidate : null;
        }

        if (str_contains($host, 'youtube.com') || str_contains($host, 'youtube-nocookie.com')) {
            if (! empty($parts['query'])) {
                parse_str($parts['query'], $query);
                if (! empty($query['v']) && preg_match('/^[a-zA-Z0-9_-]{11}$/', (string) $query['v'])) {
                    return (string) $query['v'];
                }
            }

            if (preg_match('#^(?:embed|shorts|live|v)/([a-zA-Z0-9_-]{11})(?:[/?]|$)#', $path, $m)) {
                return $m[1];
            }
        }

        return null;
    }

    public static function canonicalYoutubeUrl(string $youtubeId, string $fallbackUrl = ''): string
    {
        $fallbackUrl = trim($fallbackUrl);
        if ($fallbackUrl !== '' && static::extractYoutubeId($fallbackUrl) === $youtubeId) {
            return $fallbackUrl;
        }

        return 'https://youtu.be/'.$youtubeId;
    }

    public static function importThumbnailFromYoutube(string $youtubeId, ?string $titleHint = null): ?Media
    {
        $filename = "yt-{$youtubeId}.jpg";
        $disk = Storage::disk(config('media.disk', 'public'));

        $existing = Media::where('original_filename', $filename)->latest('id')->first();
        if ($existing) {
            $checkPath = ($existing->webp_path && $disk->exists($existing->webp_path))
                ? $existing->webp_path
                : $existing->path;
            if ($checkPath && $disk->exists($checkPath)) {
                return $existing;
            }
        }

        $imageBytes = null;
        foreach (['maxresdefault.jpg', 'sddefault.jpg', 'hqdefault.jpg'] as $variant) {
            try {
                $response = Http::timeout(12)->get("https://i.ytimg.com/vi/{$youtubeId}/{$variant}");
                if ($response->successful() && strlen($response->body()) > 1500) {
                    $imageBytes = $response->body();
                    break;
                }
            } catch (\Throwable $e) {
                continue;
            }
        }

        if ($imageBytes === null) {
            return null;
        }

        $tmpPath = tempnam(sys_get_temp_dir(), 'yt_thumb_');
        if ($tmpPath === false) {
            return null;
        }

        try {
            file_put_contents($tmpPath, $imageBytes);
            $uploaded = new UploadedFile($tmpPath, $filename, 'image/jpeg', null, true);

            return app(MediaService::class)->upload($uploaded, [
                'title' => $titleHint ? "{$titleHint} Thumbnail" : "YouTube {$youtubeId}",
                'alt_text' => $titleHint ?: "Partner Success Story ({$youtubeId})",
                'uploaded_by' => auth()->id() ?: 1,
            ]);
        } finally {
            @unlink($tmpPath);
        }
    }

    /**
     * Extract video ID, pull YouTube thumbnail into Media Library via MediaService, and read oEmbed title.
     *
     * @return array{youtube_id: string|null, canonical_url: string, media_id: int|null, image_path: string|null, oembed_title: string|null}
     */
    public static function fetchYoutubeMetadata(string $url, ?string $titleHint = null): array
    {
        $youtubeId = static::extractYoutubeId($url);
        if (! $youtubeId) {
            return [
                'youtube_id' => null,
                'canonical_url' => trim($url),
                'media_id' => null,
                'image_path' => null,
                'oembed_title' => null,
            ];
        }

        $oembedTitle = null;
        try {
            $resp = Http::timeout(8)->get('https://www.youtube.com/oembed', [
                'url' => "https://www.youtube.com/watch?v={$youtubeId}",
                'format' => 'json',
            ]);
            if ($resp->successful()) {
                $oembedTitle = trim((string) ($resp->json('title') ?? '')) ?: null;
            }
        } catch (\Throwable $e) {
            $oembedTitle = null;
        }

        $media = static::importThumbnailFromYoutube($youtubeId, $titleHint ?: $oembedTitle);

        return [
            'youtube_id' => $youtubeId,
            'canonical_url' => static::canonicalYoutubeUrl($youtubeId, $url),
            'media_id' => $media?->id,
            'image_path' => $media ? static::preferredMediaPath($media) : null,
            'oembed_title' => $oembedTitle,
        ];
    }

    public static function preferredMediaPath(Media $media): string
    {
        $disk = Storage::disk(config('media.disk', 'public'));

        if ($media->webp_path && $disk->exists($media->webp_path)) {
            return $media->webp_path;
        }

        return $media->path;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function allStories(): array
    {
        $raw = Setting::get(self::SETTING_KEY, []);
        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            $raw = is_array($decoded) ? $decoded : [];
        }
        if (! is_array($raw)) {
            return [];
        }

        return array_values(array_map(fn (array $item) => static::normalizeStory($item), array_filter($raw, 'is_array')));
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public static function publishedStories(?string $locale = null): Collection
    {
        $locale ??= app()->getLocale();
        $isId = $locale === 'id';

        return collect(static::allStories())
            ->filter(fn (array $item) => (bool) ($item['is_active'] ?? true))
            ->values()
            ->map(function (array $item, int $idx) use ($isId) {
                $partnerName = $isId
                    ? ($item['partner_name_id'] ?: $item['partner_name_en'])
                    : ($item['partner_name_en'] ?: $item['partner_name_id']);
                $summary = $isId
                    ? ($item['summary_id'] ?: $item['summary_en'])
                    : ($item['summary_en'] ?: $item['summary_id']);
                $linkText = $isId
                    ? ($item['link_text_id'] ?: 'Selengkapnya')
                    : ($item['link_text_en'] ?: 'Read More');

                $youtubeUrl = trim((string) ($item['youtube_url'] ?? ''));
                $youtubeId = $item['youtube_id'] ?: static::extractYoutubeId($youtubeUrl);
                $linkUrl = $youtubeUrl !== ''
                    ? $youtubeUrl
                    : ($youtubeId ? "https://youtu.be/{$youtubeId}" : '#contact');

                return [
                    'id' => $item['id'],
                    'title' => $partnerName,
                    'partner_name' => $partnerName,
                    'summary' => $summary,
                    'image' => static::resolveStoryImage($item),
                    'link_text' => $linkText,
                    'link_url' => $linkUrl,
                    'youtube_id' => $youtubeId,
                    'accent_color' => $item['accent_color'] ?: ($idx % 2 === 0 ? '#ED7F22' : '#04B1C7'),
                ];
            });
    }

    public static function resolveStoryImage(array $item): string
    {
        $disk = Storage::disk(config('media.disk', 'public'));

        if (! empty($item['image_media_id'])) {
            $media = Media::find((int) $item['image_media_id']);
            if ($media) {
                return static::preferredMediaPath($media);
            }
        }

        if (! empty($item['image_path']) && $disk->exists((string) $item['image_path'])) {
            return (string) $item['image_path'];
        }

        return (string) ($item['image_path'] ?? '');
    }

    /**
     * @param  array<int, array<string, mixed>>  $stories
     */
    public static function saveStories(array $stories): array
    {
        $normalized = array_values(array_map(fn (array $item) => static::normalizeStory($item), $stories));

        Setting::set(
            self::SETTING_KEY,
            json_encode($normalized, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'plugins',
            'json',
            false
        );

        try {
            CacheManager::purgeAll();
        } catch (\Throwable $e) {
            // Non-fatal in minimal test setups
        }

        return $normalized;
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>
     */
    public static function normalizeStory(array $item): array
    {
        $youtubeUrl = trim((string) ($item['youtube_url'] ?? ''));
        $youtubeId = trim((string) ($item['youtube_id'] ?? '')) ?: static::extractYoutubeId($youtubeUrl);

        return [
            'id' => (string) (! empty($item['id']) ? $item['id'] : Str::uuid()),
            'youtube_url' => $youtubeUrl,
            'youtube_id' => $youtubeId,
            'image_media_id' => ! empty($item['image_media_id']) ? (int) $item['image_media_id'] : null,
            'image_path' => ! empty($item['image_path']) ? (string) $item['image_path'] : null,
            'partner_name_en' => trim((string) ($item['partner_name_en'] ?? '')),
            'partner_name_id' => trim((string) ($item['partner_name_id'] ?? '')),
            'summary_en' => trim((string) ($item['summary_en'] ?? '')),
            'summary_id' => trim((string) ($item['summary_id'] ?? '')),
            'link_text_en' => trim((string) ($item['link_text_en'] ?? 'Read More')) ?: 'Read More',
            'link_text_id' => trim((string) ($item['link_text_id'] ?? 'Selengkapnya')) ?: 'Selengkapnya',
            'accent_color' => trim((string) ($item['accent_color'] ?? '#ED7F22')) ?: '#ED7F22',
            'is_active' => array_key_exists('is_active', $item) ? (bool) $item['is_active'] : true,
        ];
    }

    /**
     * Pre-seed CSI's 4 Partner Success Stories with YouTube links and pull thumbnails into Media Library.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function seedDefaultStories(bool $forceRefreshThumbnails = false): array
    {
        $seeds = [
            [
                'id' => 'desty-story',
                'youtube_url' => 'https://youtu.be/3UYj9gcR74o?si=5CCQLIfdUQnJ92hH',
                'partner_name_en' => 'Desty',
                'partner_name_id' => 'Desty',
                'summary_en' => "Desty is a SaaS-based omnichannel platform that has been using Alibaba Cloud through Converion Solution Informatica for over four years. Discover how this partnership has supported the continuous development of Desty's solutions and contributed to its business growth.",
                'summary_id' => 'Desty merupakan platform omnichannel berbasis SaaS yang telah menggunakan Alibaba Cloud melalui Converion Solution Informatica selama lebih dari empat tahun. Selama bekerja sama, Desty terus mengembangkan layanannya dan mendorong pertumbuhan bisnis dengan dukungan teknologi cloud yang andal.',
                'link_text_en' => 'Read More',
                'link_text_id' => 'Selengkapnya',
                'accent_color' => '#ED7F22',
                'is_active' => true,
            ],
            [
                'id' => 'wahyudi-multipolar-story',
                'youtube_url' => 'https://youtu.be/Qchbhwq1Tyg?si=1VzDIa8fC2AANgKp',
                'partner_name_en' => 'Mr. Wahyudi Chandra – Director of PT Multipolar Technology Tbk',
                'partner_name_id' => 'Mr. Wahyudi Chandra – Director of PT Multipolar Technology Tbk',
                'summary_en' => 'Mr. Wahyudi Chandra shares his experience working with Converion Solution Informatica, highlighting the value of their partnership, the collaborative journey they have built together, and his vision for continued growth and success in the years ahead.',
                'summary_id' => 'Wahyudi Chandra berbagi pengalamannya selama bekerja sama dengan Converion Solution Informatica. Ia juga menceritakan bagaimana kolaborasi ini memberikan nilai bagi bisnis serta harapannya untuk terus tumbuh dan meraih kesuksesan bersama.',
                'link_text_en' => 'Read More',
                'link_text_id' => 'Selengkapnya',
                'accent_color' => '#04B1C7',
                'is_active' => true,
            ],
            [
                'id' => 'agus-kurniawan-dap-story',
                'youtube_url' => 'https://youtu.be/44QKCyXchB0?si=9uzGXmsxz8715ZZo',
                'partner_name_en' => 'Mr. Agus Kurniawan – General Manager of PT Dynamic Advantage Partnerindo',
                'partner_name_id' => 'Mr. Agus Kurniawan – General Manager of PT Dynamic Advantage Partnerindo',
                'summary_en' => 'Mr. Agus Kurniawan shares his firsthand experience dealing with DDoS attacks and explains why PT Dynamic Advantage Partnerindo chose Alibaba Cloud through Converion Solution Informatica.',
                'summary_id' => 'Agus Kurniawan menceritakan pengalamannya menghadapi serangan DDoS sekaligus menjelaskan pertimbangan PT Dynamic Advantage Partnerindo dalam memilih Alibaba Cloud melalui Converion Solution Informatica.',
                'link_text_en' => 'Read More',
                'link_text_id' => 'Selengkapnya',
                'accent_color' => '#ED7F22',
                'is_active' => true,
            ],
            [
                'id' => 'aku-mitra-digital-story',
                'youtube_url' => 'https://youtu.be/fQPo3UFVVMc?si=FKdhBXWrTUlCCvJ-',
                'partner_name_en' => 'PT Aku Mitra Digital',
                'partner_name_id' => 'PT Aku Mitra Digital',
                'summary_en' => "PT Aku Mitra Digital shares how its collaboration with Converion Solution Informatica, formerly Blue Power Technology, delivers more secure, efficient, and scalable cloud solutions. Discover how this partnership accelerates customers' digital transformation, from infrastructure modernization and cost optimization to enhanced service security.",
                'summary_id' => 'Kolaborasi PT Aku Mitra Digital dengan Converion Solution Informatica, sebelumnya Blue Power Technology, menghadirkan solusi cloud yang lebih aman, efisien, dan scalable. Kerja sama ini mendukung percepatan transformasi digital customer, mulai dari modernisasi infrastruktur dan optimalisasi biaya hingga peningkatan keamanan layanan.',
                'link_text_en' => 'Read More',
                'link_text_id' => 'Selengkapnya',
                'accent_color' => '#04B1C7',
                'is_active' => true,
            ],
        ];

        $existingById = collect(static::allStories())->keyBy('id');
        $prepared = [];

        foreach ($seeds as $seed) {
            $prev = $existingById->get($seed['id'], []);
            $ytId = static::extractYoutubeId($seed['youtube_url']);
            $mediaId = $prev['image_media_id'] ?? null;
            $imagePath = $prev['image_path'] ?? null;

            if ($ytId && ($forceRefreshThumbnails || empty($imagePath))) {
                $media = static::importThumbnailFromYoutube($ytId, $seed['partner_name_en']);
                if ($media) {
                    $mediaId = $media->id;
                    $imagePath = static::preferredMediaPath($media);
                }
            }

            $prepared[] = array_merge($seed, [
                'youtube_id' => $ytId,
                'image_media_id' => $mediaId,
                'image_path' => $imagePath,
            ]);
        }

        return static::saveStories($prepared);
    }
}
