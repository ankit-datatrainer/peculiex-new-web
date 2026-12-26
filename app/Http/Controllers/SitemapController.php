<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\SeoPage;
use App\Support\Seo;
use App\Support\SiteContent;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * XML sitemap assembled from the SEO pages managed in the admin panel
     * plus every published post and active category.
     */
    public function index(): Response
    {
        $urls = [];

        foreach (SeoPage::query()->where('index_follow', true)->get() as $page) {
            if (blank($page->path)) {
                continue;
            }

            $urls[] = [
                'loc' => Seo::absolute($page->canonical_url ?: $page->path),
                'lastmod' => $page->updated_at?->toAtomString(),
                'changefreq' => $page->sitemap_frequency,
                'priority' => number_format((float) $page->sitemap_priority, 1),
                'image' => Seo::absolute($page->og_image_url),
            ];
        }

        foreach (array_keys(SiteContent::projects()) as $slug) {
            $urls[] = [
                'loc' => route('work.show', $slug),
                'changefreq' => 'monthly',
                'priority' => '0.6',
                'image' => asset('assets/og/work-'.$slug.'.jpg'),
            ];
        }

        $categories = Category::query()->where('is_active', true)
            ->whereHas('posts', fn ($q) => $q->published());

        foreach ($categories->get() as $category) {
            $urls[] = [
                'loc' => route('blog.category', $category->slug),
                'lastmod' => $category->updated_at?->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.6',
            ];
        }

        foreach (Post::query()->published()->where('index_follow', true)->get() as $post) {
            $urls[] = [
                'loc' => Seo::absolute($post->canonical_url) ?: route('blog.show', $post->slug),
                'lastmod' => $post->updated_at?->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => $post->is_featured ? '0.9' : '0.7',
                'image' => Seo::absolute($post->og_image_url),
            ];
        }

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $custom = setting('seo_robots_txt');

        $body = filled($custom)
            ? $custom
            : implode("\n", [
                'User-agent: *',
                'Allow: /',
                'Disallow: /admin',
                '',
                'Sitemap: '.route('sitemap'),
            ]);

        return response($body, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
