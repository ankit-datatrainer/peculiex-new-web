<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title', 'slug', 'subtitle', 'excerpt', 'content', 'featured_image',
        'featured_image_alt', 'category_id', 'user_id', 'status', 'is_featured',
        'published_at', 'reading_time', 'views', 'meta_title', 'meta_description',
        'meta_keywords', 'focus_keyword', 'canonical_url', 'og_title',
        'og_description', 'og_image', 'twitter_card', 'index_follow', 'schema_markup',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'is_featured' => 'boolean',
            'index_follow' => 'boolean',
            'views' => 'integer',
            'reading_time' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Post $post) {
            if (blank($post->slug)) {
                $post->slug = static::uniqueSlug($post->title, $post->id);
            }

            if (blank($post->excerpt) && filled($post->content)) {
                $post->excerpt = Str::limit(static::plainText($post->content), 180);
            }

            $post->reading_time = static::estimateReadingTime($post->content);

            if ($post->status === 'published' && blank($post->published_at)) {
                $post->published_at = now();
            }
        });
    }

    public static function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'post';
        $slug = $base;
        $i = 2;

        while (static::withTrashed()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }

    /**
     * Strip HTML to readable text. Block tags are replaced with a space first
     * so adjacent elements do not run their words together.
     */
    public static function plainText(?string $html): string
    {
        $text = strip_tags(str_replace('<', ' <', (string) $html));
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/u', ' ', $text) ?? '');
    }

    public static function estimateReadingTime(?string $content): int
    {
        $words = str_word_count(static::plainText($content));

        return max(1, (int) ceil($words / 200));
    }

    /* ----------------------------- Relations ----------------------------- */

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    /* ------------------------------ Scopes ------------------------------- */

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('title', 'like', '%'.$term.'%')
                ->orWhere('excerpt', 'like', '%'.$term.'%')
                ->orWhere('content', 'like', '%'.$term.'%');
        });
    }

    /* ---------------------------- Accessors ------------------------------ */

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getUrlAttribute(): string
    {
        return route('blog.show', $this->slug);
    }

    public function getFeaturedImageUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->featured_image)
            ?? asset('assets/og/blog.jpg');
    }

    /** Featured image for on-page use: the light WebP copy when one exists. */
    public function getDisplayImageUrlAttribute(): string
    {
        $webp = 'assets/opt/blog/'.pathinfo((string) $this->featured_image, PATHINFO_FILENAME).'.webp';

        return Str::startsWith((string) $this->featured_image, '/assets/') && is_file(public_path($webp))
            ? asset($webp)
            : $this->featured_image_url;
    }

    public function getImageUrlAttribute(): string
    {
        return $this->featured_image_url;
    }

    public function getOgImageUrlAttribute(): string
    {
        if ($image = $this->resolveImageUrl($this->og_image)) {
            return $image;
        }

        $card = 'assets/og/blog-'.pathinfo((string) $this->featured_image, PATHINFO_FILENAME).'.jpg';

        return Str::startsWith((string) $this->featured_image, '/assets/') && is_file(public_path($card))
            ? asset($card)
            : $this->featured_image_url;
    }

    public function resolveImageUrl(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        $path = trim($path);

        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }

        $relative = ltrim($path, '/');
        if (! str_starts_with($path, '/') && ! str_starts_with($relative, 'storage/')) {
            $relative = 'storage/'.$relative;
        }

        if (str_starts_with($relative, 'storage/')) {
            $upload = substr($relative, strlen('storage/'));

            if (! is_file(storage_path('app/public/'.$upload)) && ! is_file(public_path($relative))) {
                return null;
            }
        }

        return asset($relative);
    }

    public function getSeoTitleAttribute(): string
    {
        return $this->meta_title ?: $this->title;
    }

    public function getSeoDescriptionAttribute(): string
    {
        return $this->meta_description ?: Str::limit(strip_tags((string) $this->excerpt), 160);
    }

    public function getPublishedLabelAttribute(): string
    {
        return ($this->published_at ?? $this->created_at)->format('M j, Y');
    }

    /* --------------------------- View counting --------------------------- */

    public function registerView(): void
    {
        $this->increment('views');

        $today = Carbon::today();

        $row = PostView::query()->firstOrNew([
            'post_id' => $this->id,
            'viewed_on' => $today,
        ]);

        $row->count = ($row->count ?? 0) + 1;
        $row->save();
    }

    /* ----------------------------- SEO score ----------------------------- */

    public function seoScore(): int
    {
        $checks = $this->seoChecks();

        if (empty($checks)) {
            return 0;
        }

        $passed = count(array_filter($checks, fn ($c) => $c['passed']));

        return (int) round($passed / count($checks) * 100);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function seoChecks(): array
    {
        $title = $this->meta_title ?: $this->title;
        $desc = (string) $this->meta_description;
        $keyword = Str::lower(trim((string) $this->focus_keyword));
        $content = static::plainText($this->content);
        $words = str_word_count($content);

        return [
            [
                'label' => 'Meta title length is 30-60 characters',
                'passed' => Str::length($title) >= 30 && Str::length($title) <= 60,
                'hint' => 'Currently '.Str::length($title).' characters.',
            ],
            [
                'label' => 'Meta description length is 120-160 characters',
                'passed' => Str::length($desc) >= 120 && Str::length($desc) <= 160,
                'hint' => 'Currently '.Str::length($desc).' characters.',
            ],
            [
                'label' => 'Focus keyword is set',
                'passed' => filled($keyword),
                'hint' => 'Add the primary phrase you want to rank for.',
            ],
            [
                'label' => 'Focus keyword appears in the title',
                'passed' => filled($keyword) && Str::contains(Str::lower($title), $keyword),
                'hint' => 'Work the keyword naturally into the meta title.',
            ],
            [
                'label' => 'Focus keyword appears in the content',
                'passed' => filled($keyword) && Str::contains(Str::lower($content), $keyword),
                'hint' => 'Mention the keyword in the body copy.',
            ],
            [
                'label' => 'URL slug is set and readable',
                'passed' => filled($this->slug) && Str::length($this->slug) <= 75,
                'hint' => 'Keep slugs short, lowercase and hyphenated.',
            ],
            [
                'label' => 'Featured image is set',
                'passed' => filled($this->featured_image),
                'hint' => 'Posts with images earn far more clicks.',
            ],
            [
                'label' => 'Image alt text is set',
                'passed' => filled($this->featured_image_alt),
                'hint' => 'Alt text helps image search and accessibility.',
            ],
            [
                'label' => 'Content is at least 300 words',
                'passed' => $words >= 300,
                'hint' => 'Currently '.$words.' words.',
            ],
            [
                'label' => 'Meta keywords provided',
                'passed' => filled($this->meta_keywords),
                'hint' => 'Add a few comma separated supporting terms.',
            ],
        ];
    }
}
