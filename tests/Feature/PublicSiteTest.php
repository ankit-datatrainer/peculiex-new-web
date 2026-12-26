<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Setting;
use App\Support\SiteContent;
use Database\Seeders\BlogSeeder;
use Database\Seeders\SeoPageSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([SettingsSeeder::class, SeoPageSeeder::class, BlogSeeder::class]);
    }

    public function test_every_public_page_responds(): void
    {
        $paths = [
            '/', '/services', '/service-details', '/work', '/about', '/contact',
            '/influencer-marketing', '/blog',
            '/case-study/seo', '/case-study/web-development', '/case-study/app-development',
            '/case-study/branding', '/case-study/graphic-design',
            '/case-study/performance-marketing', '/case-study/video-editing',
        ];

        foreach ($paths as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_the_old_brand_name_never_appears(): void
    {
        foreach (['/', '/services', '/work', '/about', '/contact', '/influencer-marketing', '/blog'] as $path) {
            $html = $this->get($path)->getContent();

            $this->assertStringNotContainsStringIgnoringCase(
                'peculiex',
                $html,
                "The retired brand name still appears on {$path}."
            );
        }
    }

    public function test_homepage_shows_the_latest_posts(): void
    {
        $response = $this->get('/');

        $response->assertOk();

        foreach (Post::published()->latest('published_at')->take(3)->get() as $post) {
            $response->assertSee($post->title, false);
        }
    }

    public function test_blog_index_lists_published_posts_only(): void
    {
        $draft = Post::factory()->create([
            'title' => 'Hidden draft article',
            'status' => 'draft',
            'published_at' => null,
        ]);

        $response = $this->get('/blog');

        $response->assertOk();
        $response->assertSee('Why Your Marketing Budget Is Buying Attention But Not Trust', false);
        $response->assertDontSee($draft->title, false);
    }

    public function test_a_post_renders_with_its_own_seo_tags(): void
    {
        $post = Post::published()->firstOrFail();

        $response = $this->get('/blog/'.$post->slug);

        $response->assertOk();
        // The brand suffix is only appended when the meta title does not
        // already carry it, so assert on the title text itself.
        $response->assertSee('<title>'.e($post->meta_title), false);
        $response->assertSee('name="description" content="'.e($post->meta_description).'"', false);
        $response->assertSee('name="keywords" content="'.e($post->meta_keywords).'"', false);
        $response->assertSee('rel="canonical"', false);
        $response->assertSee('"@type": "BlogPosting"', false);
    }

    public function test_missing_uploads_use_a_crawlable_blog_image_without_replacing_external_images(): void
    {
        $post = Post::published()->firstOrFail();
        $post->update(['featured_image' => 'posts/missing-cover.jpg', 'og_image' => 'posts/missing-card.jpg']);

        $this->get('/blog/'.$post->slug)->assertOk()
            ->assertSee('property="og:image" content="'.asset('assets/og/blog.jpg').'"', false)
            ->assertDontSee('missing-cover.jpg')
            ->assertDontSee('missing-card.jpg');

        $post->update(['og_image' => 'https://images.example.com/article.jpg']);

        $this->get('/blog/'.$post->slug)->assertOk()
            ->assertSee('property="og:image" content="https://images.example.com/article.jpg"', false);
    }

    public function test_a_draft_post_is_not_reachable(): void
    {
        $draft = Post::factory()->create(['status' => 'draft', 'published_at' => null]);

        $this->get('/blog/'.$draft->slug)->assertNotFound();
    }

    public function test_category_and_tag_archives_work(): void
    {
        $post = Post::published()->with(['category', 'tags'])->firstOrFail();

        $this->get('/blog/category/'.$post->category->slug)->assertOk()->assertSee($post->title, false);
        $this->get('/blog/tag/'.$post->tags->first()->slug)->assertOk();
    }

    public function test_blog_search_filters_results(): void
    {
        $this->get('/blog?q=creator')
            ->assertOk()
            ->assertSee('The Creator Brief That Actually Produces Performance', false)
            ->assertDontSee('Technical SEO Is Not Optional', false);
    }

    public function test_sitemap_lists_pages_and_posts(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee('<urlset', false);

        foreach (Post::published()->get() as $post) {
            $response->assertSee('/blog/'.$post->slug, false);
        }
    }

    public function test_robots_txt_points_at_the_sitemap(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Sitemap: '.route('sitemap'), false)
            ->assertSee('Disallow: /admin', false);
    }

    public function test_rss_feed_is_valid(): void
    {
        $this->get('/blog/feed')
            ->assertOk()
            ->assertSee('<rss version="2.0"', false)
            ->assertSee('Why Your Marketing Budget', false);
    }

    public function test_contact_form_stores_a_lead(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Asha Verma',
            'email' => 'asha@example.com',
            'phone' => '+91 90000 00000',
            'company' => 'Northwind',
            'service' => 'SEO',
            'budget' => '₹5L – ₹15L',
            'message' => 'We need help with organic growth.',
            'website' => '',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('contacts', [
            'email' => 'asha@example.com',
            'status' => 'new',
        ]);
    }

    public function test_contact_form_rejects_bots_via_honeypot(): void
    {
        $this->post('/contact', [
            'name' => 'Bot',
            'email' => 'bot@example.com',
            'website' => 'http://spam.example',
        ])->assertSessionHasErrors('website');

        $this->assertDatabaseMissing('contacts', ['email' => 'bot@example.com']);
    }

    public function test_newsletter_subscription_works(): void
    {
        $this->post('/subscribe', ['email' => 'reader@example.com'])
            ->assertRedirect()
            ->assertSessionHas('subscribed');

        $this->assertDatabaseHas('subscribers', ['email' => 'reader@example.com', 'is_active' => true]);
    }

    public function test_viewing_a_post_increments_its_view_count(): void
    {
        $post = Post::published()->firstOrFail();
        $before = $post->views;

        $this->get('/blog/'.$post->slug)->assertOk();

        $this->assertSame($before + 1, $post->fresh()->views);
        $this->assertDatabaseHas('post_views', ['post_id' => $post->id]);
    }

    public function test_every_client_project_has_a_page_and_a_sitemap_entry(): void
    {
        $sitemap = $this->get('/sitemap.xml')->getContent();

        foreach (SiteContent::projects() as $slug => $project) {
            $this->get('/work/'.$slug)->assertOk()->assertSee(e($project['name']), false);
            $this->assertStringContainsString('/work/'.$slug, $sitemap);

            foreach (array_filter([$project['image'], $project['square'], $project['logo'], ...$project['gallery']]) as $image) {
                $this->assertFileExists(public_path('assets/opt/'.$image));
            }
        }

        $this->get('/work/not-a-client')->assertNotFound();
    }

    public function test_analytics_ids_from_the_admin_reach_the_page(): void
    {
        Setting::put('analytics_gtm_id', 'GTM-TEST1');
        Setting::put('analytics_pixel_id', '123456');

        $this->get('/')->assertSee('GTM-TEST1', false)->assertSee("fbq('init','123456')", false);
    }
}
