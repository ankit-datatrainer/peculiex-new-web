<?php

namespace App\Support;

use App\Models\Post;
use App\Models\SeoPage;
use Illuminate\Support\Str;

/**
 * Builds the meta-tag payload for any front-end page, merging (in order of
 * precedence): explicit overrides -> per-page record from the admin SEO
 * manager -> global defaults from Site Settings.
 */
class Seo
{
    /** @var array<string, mixed> */
    protected array $data = [];

    public static function make(): self
    {
        return new self;
    }

    /**
     * Build meta for a static page managed in Admin > SEO.
     */
    public static function forPage(string $key, array $overrides = []): array
    {
        $page = SeoPage::forKey($key);

        $data = [
            'title' => $page?->meta_title,
            'description' => $page?->meta_description,
            'keywords' => $page?->meta_keywords,
            'canonical' => $page?->canonical_url ?: url()->current(),
            'og_title' => $page?->og_title ?: $page?->meta_title,
            'og_description' => $page?->og_description ?: $page?->meta_description,
            'og_image' => $page?->og_image_url,
            'og_type' => 'website',
            'robots' => ($page && ! $page->index_follow) ? 'noindex, nofollow' : 'index, follow',
            'schema' => $page?->schema_markup,
        ];

        return self::withDefaults(array_merge($data, array_filter($overrides, fn ($v) => $v !== null)));
    }

    /**
     * Build meta for a single blog post, using its own SEO fields.
     */
    public static function forPost(Post $post): array
    {
        $data = [
            'title' => $post->seo_title,
            'description' => $post->seo_description,
            'keywords' => $post->meta_keywords,
            'canonical' => $post->canonical_url ?: route('blog.show', $post->slug),
            'og_title' => $post->og_title ?: $post->seo_title,
            'og_description' => $post->og_description ?: $post->seo_description,
            'og_image' => $post->og_image_url,
            'og_type' => 'article',
            'twitter_card' => $post->twitter_card ?: 'summary_large_image',
            'robots' => $post->index_follow ? 'index, follow' : 'noindex, nofollow',
            'schema' => $post->schema_markup ?: self::articleSchema($post),
            'published_time' => optional($post->published_at)->toIso8601String(),
            'modified_time' => $post->updated_at?->toIso8601String(),
            'author' => $post->author?->name,
            'image_alt' => $post->featured_image_alt ?: $post->title,
            'crumbs' => array_values(array_filter([
                ['Blog', route('blog.index')],
                $post->category ? [$post->category->name, route('blog.category', $post->category->slug)] : null,
                [$post->title, route('blog.show', $post->slug)],
            ])),
        ];

        return self::withDefaults($data);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function withDefaults(array $data): array
    {
        $brand = setting('site_name', 'Rank Metric Media');
        $suffix = setting('seo_title_suffix', $brand);
        $defaultImage = upload_url(setting('seo_default_og_image'), asset('assets/og/default.jpg'));

        $title = $data['title'] ?? setting('seo_default_title', $brand.' | Creative Digital Solutions');

        // Skip the brand suffix when it would push the title past what Google shows.
        if (filled($suffix) && ! Str::contains($title, $suffix) && Str::length($title.' | '.$suffix) <= 60) {
            $title = $title.' | '.$suffix;
        }

        return [
            'title' => $title,
            'description' => $data['description'] ?? setting('seo_default_description', ''),
            'keywords' => $data['keywords'] ?? setting('seo_default_keywords', ''),
            'canonical' => self::absolute($data['canonical'] ?? null) ?: url()->current(),
            'og_title' => $data['og_title'] ?? $title,
            'og_description' => $data['og_description'] ?? ($data['description'] ?? setting('seo_default_description', '')),
            // Social crawlers reject relative paths, so always emit an absolute URL.
            'og_image' => self::absolute(($data['og_image'] ?? null) ?: $defaultImage),
            'og_type' => $data['og_type'] ?? 'website',
            'twitter_card' => $data['twitter_card'] ?? 'summary_large_image',
            'twitter_site' => setting('social_twitter_handle'),
            'robots' => $data['robots'] ?? 'index, follow',
            'schema' => $data['schema'] ?? null,
            'published_time' => $data['published_time'] ?? null,
            'author' => $data['author'] ?? null,
            'site_name' => $brand,
            'modified_time' => $data['modified_time'] ?? null,
            'image_alt' => $data['image_alt'] ?? $title,
            'page_type' => $data['page_type'] ?? 'WebPage',
            'crumbs' => $data['crumbs'] ?? [],
            'nodes' => $data['nodes'] ?? [],
        ];
    }

    /**
     * Promote a root-relative path to a fully qualified URL.
     */
    public static function absolute(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }

        return url($path);
    }

    protected static function articleSchema(Post $post): string
    {
        return json_encode(array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $post->title,
            'description' => $post->seo_description,
            'image' => self::absolute($post->featured_image_url),
            'datePublished' => optional($post->published_at)->toIso8601String(),
            'dateModified' => $post->updated_at?->toIso8601String(),
            'author' => [
                '@type' => 'Person',
                'name' => $post->author?->name ?? setting('site_name', 'Rank Metric Media'),
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => setting('site_name', 'Rank Metric Media'),
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => upload_url(setting('site_logo'), asset('assets/favicon.png')),
                ],
            ],
            'mainEntityOfPage' => route('blog.show', $post->slug),
            'articleSection' => $post->category?->name,
            'keywords' => $post->tags->pluck('name')->implode(', ') ?: null,
            'wordCount' => str_word_count(Post::plainText($post->content)),
            'inLanguage' => 'en-IN',
        ]), JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }

    /**
     * One linked schema.org graph per page: who we are, the site, this page,
     * its breadcrumb trail and anything page specific (services, FAQs...).
     *
     * @param  array<string, mixed>  $seo
     */
    public static function graph(array $seo): string
    {
        $url = $seo['canonical'];
        $crumbs = $seo['crumbs'] ?? [];

        $page = array_filter([
            '@type' => $seo['page_type'] ?? 'WebPage',
            '@id' => $url.'#webpage',
            'url' => $url,
            'name' => $seo['title'],
            'description' => $seo['description'],
            'isPartOf' => ['@id' => self::id('website')],
            'about' => ['@id' => self::id('organization')],
            'primaryImageOfPage' => $seo['og_image'] ? ['@type' => 'ImageObject', 'url' => $seo['og_image']] : null,
            'breadcrumb' => $crumbs ? ['@id' => $url.'#breadcrumb'] : null,
            'inLanguage' => 'en-IN',
        ]);

        $graph = [self::organization(), [
            '@type' => 'WebSite',
            '@id' => self::id('website'),
            'url' => url('/').'/',
            'name' => $seo['site_name'],
            'publisher' => ['@id' => self::id('organization')],
            'inLanguage' => 'en-IN',
        ], $page];

        if ($crumbs) {
            $items = [['Home', url('/').'/'], ...$crumbs];
            $graph[] = [
                '@type' => 'BreadcrumbList',
                '@id' => $url.'#breadcrumb',
                'itemListElement' => array_map(fn ($c, $i) => [
                    '@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1],
                ], $items, array_keys($items)),
            ];
        }

        // HEX_TAG keeps admin-entered text from closing the script element.
        return json_encode(
            ['@context' => 'https://schema.org', '@graph' => [...$graph, ...($seo['nodes'] ?? [])]],
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG
        );
    }

    public static function id(string $name): string
    {
        return url('/').'/#'.$name;
    }

    /**
     * @param  array<int, array{0: string, 1: string}>  $faqs
     * @return array<string, mixed>
     */
    public static function faqNode(array $faqs): array
    {
        return [
            '@type' => 'FAQPage',
            '@id' => url()->current().'#faq',
            'mainEntity' => array_map(fn ($f) => [
                '@type' => 'Question',
                'name' => $f[0],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]],
            ], $faqs),
        ];
    }

    /**
     * @param  array<int, array{0: string, 1: string}>  $items  [name, url]
     * @return array<string, mixed>
     */
    public static function listNode(string $name, array $items): array
    {
        return [
            '@type' => 'ItemList',
            'name' => $name,
            'itemListElement' => array_map(fn ($item, $i) => [
                '@type' => 'ListItem', 'position' => $i + 1, 'name' => $item[0], 'url' => $item[1],
            ], $items, array_keys($items)),
        ];
    }

    /**
     * Becomes a local business once a street address is saved in the admin,
     * because Google needs a full address for that type.
     *
     * @return array<string, mixed>
     */
    protected static function organization(): array
    {
        $socials = array_values(array_filter([
            setting('social_instagram'),
            setting('social_facebook'),
            setting('social_linkedin'),
            setting('social_youtube'),
            setting('social_twitter'),
        ]));
        $logo = self::absolute(upload_url(setting('site_logo'), asset('assets/favicon.png')));

        return array_filter([
            '@type' => filled(setting('contact_address')) ? 'ProfessionalService' : 'Organization',
            '@id' => self::id('organization'),
            'name' => setting('site_name', 'Rank Metric Media'),
            'url' => url('/').'/',
            'logo' => $logo,
            'image' => $logo,
            'description' => setting('seo_default_description'),
            'email' => setting('contact_email'),
            'telephone' => setting('contact_phone'),
            'address' => array_filter([
                '@type' => 'PostalAddress',
                'streetAddress' => setting('contact_address'),
                'addressLocality' => setting('contact_city'),
                'addressCountry' => setting('contact_country'),
            ]),
            'contactPoint' => filled(setting('contact_phone')) ? [
                '@type' => 'ContactPoint',
                'contactType' => 'sales',
                'telephone' => setting('contact_phone'),
                'email' => setting('contact_email'),
            ] : null,
            'areaServed' => setting('contact_country'),
            'sameAs' => $socials ?: null,
        ]);
    }
}
