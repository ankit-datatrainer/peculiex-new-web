<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SeoPage extends Model
{
    protected $fillable = [
        'page_key', 'label', 'path', 'meta_title', 'meta_description', 'meta_keywords',
        'focus_keyword', 'canonical_url', 'og_title', 'og_description', 'og_image',
        'index_follow', 'sitemap_priority', 'sitemap_frequency', 'schema_markup',
    ];

    protected function casts(): array
    {
        return [
            'index_follow' => 'boolean',
            'sitemap_priority' => 'float',
        ];
    }

    public static function forKey(string $key): ?self
    {
        return static::query()->where('page_key', $key)->first();
    }

    public function getOgImageUrlAttribute(): ?string
    {
        if (blank($this->og_image)) {
            return null;
        }

        if (Str::startsWith($this->og_image, ['http://', 'https://', '/'])) {
            return $this->og_image;
        }

        return asset('storage/'.$this->og_image);
    }

    public function seoScore(): int
    {
        $checks = $this->seoChecks();
        $passed = count(array_filter($checks, fn ($c) => $c['passed']));

        return (int) round($passed / max(1, count($checks)) * 100);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function seoChecks(): array
    {
        $title = (string) $this->meta_title;
        $desc = (string) $this->meta_description;
        $keyword = Str::lower(trim((string) $this->focus_keyword));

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
                'hint' => 'Define the primary phrase for this page.',
            ],
            [
                'label' => 'Focus keyword appears in the title',
                'passed' => filled($keyword) && Str::contains(Str::lower($title), $keyword),
                'hint' => 'Include the keyword in the meta title.',
            ],
            [
                'label' => 'Social share image is set',
                'passed' => filled($this->og_image),
                'hint' => 'Add an Open Graph image (1200x630).',
            ],
            [
                'label' => 'Page is indexable',
                'passed' => (bool) $this->index_follow,
                'hint' => 'Search engines are currently blocked from this page.',
            ],
        ];
    }
}
