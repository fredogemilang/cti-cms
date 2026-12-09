<?php

namespace Plugins\Posts\Models;

use App\Models\CptEntry;
use App\Traits\FindsByLocalizedSlug;
use App\Traits\HasSanitizedContent;
use App\Traits\HasSeoMeta;
use App\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string|null $excerpt
 * @property string|null $content
 * @property string|null $featured_image
 * @property string $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $published_at
 */
class Post extends Model
{
    use FindsByLocalizedSlug, HasSanitizedContent, HasSeoMeta, HasTranslations, SoftDeletes;

    protected static function baseLocalizedSlugQuery(): Builder
    {
        return static::query()
            ->where('status', 'published')
            ->where(fn ($q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'author_id',
        'status',
        'visibility',
        'password',
        'published_at',
        'is_featured',
        'views_count',
        'meta',
        'translations',
    ];

    /** Per-locale fields stored in the translations JSON column. */
    protected array $translatable = ['title', 'slug', 'excerpt', 'content'];

    protected $casts = [
        'published_at' => 'datetime',
        'is_featured' => 'boolean',
        'views_count' => 'integer',
        'meta' => 'array',
        'translations' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($post) {
            if (empty($post->slug)) {
                $post->slug = Str::slug($post->title);
            }
            if (empty($post->author_id) && auth()->check()) {
                $currentUser = auth()->user();
                $author = PostAuthor::firstOrCreate(
                    ['name' => $currentUser->name],
                    ['slug' => Str::slug($currentUser->name), 'email' => $currentUser->email]
                );
                $post->author_id = $author->id;
            }
        });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(PostAuthor::class, 'author_id');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->where('published_at', '<=', now());
    }

    public function hasTranslationForLocale(string $locale): bool
    {
        $defaultLocale = static::defaultLocale();
        if ($locale === $defaultLocale) {
            return trim((string) parent::getAttribute('title')) !== ''
                || trim((string) parent::getAttribute('content')) !== ''
                || trim((string) parent::getAttribute('excerpt')) !== '';
        }

        $fields = $this->translations[$locale] ?? null;
        if (! is_array($fields)) {
            return false;
        }

        return trim((string) ($fields['title'] ?? '')) !== ''
            || trim((string) ($fields['content'] ?? '')) !== ''
            || trim((string) ($fields['excerpt'] ?? '')) !== '';
    }

    /**
     * Locales that actually contain translated/written content on this post.
     *
     * @return array<int, string>
     */
    public function availableTranslationLocales(): array
    {
        $locales = function_exists('available_locales') ? available_locales() : [static::defaultLocale()];

        return array_values(array_filter(
            $locales,
            fn (string $loc): bool => $this->hasTranslationForLocale($loc)
        ));
    }

    /**
     * Display title with fallback to the first populated translation (useful when default locale is empty).
     */
    public function displayTitle(?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $val = trim((string) $this->getTranslation('title', $locale, fallback: false));
        if ($val !== '') {
            return $val;
        }

        foreach ($this->availableTranslationLocales() as $altLoc) {
            $altVal = trim((string) $this->getTranslation('title', $altLoc, fallback: false));
            if ($altVal !== '') {
                return $altVal;
            }
        }

        return (string) parent::getAttribute('title');
    }

    /**
     * Display excerpt with fallback to the first populated translation.
     */
    public function displayExcerpt(?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $val = trim((string) $this->getTranslation('excerpt', $locale, fallback: false));
        if ($val !== '') {
            return $val;
        }

        foreach ($this->availableTranslationLocales() as $altLoc) {
            $altVal = trim((string) $this->getTranslation('excerpt', $altLoc, fallback: false));
            if ($altVal !== '') {
                return $altVal;
            }
        }

        return (string) (parent::getAttribute('excerpt') ?? '');
    }

    /**
     * Scope published posts that have actual content in the given locale.
     */
    public function scopeForLocale(Builder $query, ?string $locale = null): Builder
    {
        $locale ??= app()->getLocale();
        $defaultLocale = static::defaultLocale();

        if ($locale === $defaultLocale) {
            return $query->whereRaw("TRIM(COALESCE(title, '')) != ''");
        }

        return $query->whereRaw(
            "TRIM(COALESCE(JSON_UNQUOTE(JSON_EXTRACT(translations, ?)), '')) != ''",
            ["$.\"{$locale}\".title"]
        );
    }

    /**
     * Check whether any published post exists for a specific locale.
     */
    public static function hasPublishedLocale(?string $locale = null): bool
    {
        $locale ??= app()->getLocale();
        $defaultLocale = static::defaultLocale();

        try {
            $q = static::published();
            if ($locale === $defaultLocale) {
                return $q->whereRaw("TRIM(COALESCE(title, '')) != ''")->exists();
            }

            return $q->whereRaw(
                "TRIM(COALESCE(JSON_UNQUOTE(JSON_EXTRACT(translations, ?)), '')) != ''",
                ["$.\"{$locale}\".title"]
            )->exists();
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     * First active locale with at least one published post (for fallback redirects/links).
     */
    public static function firstActiveArchiveLocale(): ?string
    {
        $locales = function_exists('available_locales') ? available_locales() : [static::defaultLocale()];
        foreach ($locales as $loc) {
            if (static::hasPublishedLocale($loc)) {
                return $loc;
            }
        }

        return null;
    }

    public function getUrl(?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $defaultLocale = static::defaultLocale();

        // If requested locale has no content on this post, fall back to the first populated locale
        if (! $this->hasTranslationForLocale($locale)) {
            $available = $this->availableTranslationLocales();
            $locale = ! empty($available) ? $available[0] : $defaultLocale;
        }

        $prefix = ($locale !== $defaultLocale) ? '/'.$locale : '';
        $slug = $this->getTranslation('slug', $locale, fallback: false) ?: parent::getAttribute('slug');
        $archiveSlug = 'blog-news';
        if (class_exists(Setting::class)) {
            $archiveSlug = Setting::getArchiveSlug($locale);
        }

        return trailing_slash_url(url($prefix.'/'.$archiveSlug.'/'.$slug));
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'published' => ['color' => 'green', 'label' => 'Published'],
            'draft' => ['color' => 'gray', 'label' => 'Draft'],
            'scheduled' => ['color' => 'blue', 'label' => 'Scheduled'],
            'archived' => ['color' => 'amber', 'label' => 'Archived'],
            default => ['color' => 'gray', 'label' => ucfirst($this->status)],
        };
    }

    public function cptEntries(): BelongsToMany
    {
        return $this->belongsToMany(
            CptEntry::class,
            'post_cpt_relations',
            'post_id',
            'cpt_entry_id'
        )->withPivot('cpt_slug')->withTimestamps();
    }

    public function getReadingTime(?string $locale = null, int $wpm = 200): int
    {
        $locale ??= app()->getLocale();
        $rawContent = $this->getTranslation('content', $locale) ?: ($this->content ?? '');
        $plainText = trim(strip_tags($rawContent));
        if (empty($plainText)) {
            return 1;
        }
        $wordCount = str_word_count($plainText);

        return max(1, (int) ceil($wordCount / $wpm));
    }
}
