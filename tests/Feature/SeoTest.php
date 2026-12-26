<?php

namespace Tests\Feature;

use App\Models\SeoPage;
use App\Models\Setting;
use App\Support\SeoContent;
use App\Support\SiteContent;
use Database\Seeders\BlogSeeder;
use Database\Seeders\SeoPageSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([SettingsSeeder::class, SeoPageSeeder::class, BlogSeeder::class]);
    }

    /** @return array<string, mixed> schema types on the page => node */
    protected function graph(string $path): array
    {
        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $this->get($path)->assertOk()->getContent(), $m);

        return collect(json_decode($m[1], true, 512, JSON_THROW_ON_ERROR)['@graph'])->keyBy('@type')->all();
    }

    public function test_every_managed_page_passes_the_admin_seo_checks(): void
    {
        foreach (SeoPage::query()->where('index_follow', true)->get() as $page) {
            $this->assertSame(100, $page->seoScore(), $page->page_key.' does not pass every SEO check.');
            $this->assertFileExists(public_path(ltrim($page->og_image, '/')));
        }
    }

    public function test_project_pages_have_search_copy_and_a_share_image(): void
    {
        $this->assertSame(array_keys(SiteContent::projects()), array_keys(SeoContent::projects()));

        foreach (SeoContent::projects() as $slug => [$title, $description]) {
            $this->assertLessThanOrEqual(60, mb_strlen($title.' | '.SeoContent::BRAND), $slug);
            $this->assertTrue(mb_strlen($description) >= 120 && mb_strlen($description) <= 160, $slug);
            $this->assertFileExists(public_path("assets/og/work-{$slug}.jpg"));
        }
    }

    public function test_belle_homes_is_discoverable_and_links_to_the_live_website(): void
    {
        $path = '/work/belle-homes-real-estate';

        foreach (['/', '/work', '/case-study/web-development', '/sitemap.xml'] as $listing) {
            $this->get($listing)->assertOk()->assertSee(url($path), false);
        }

        $this->get($path)->assertOk()
            ->assertSee('href="https://bellehomesrealestate.com/"', false)
            ->assertSee('<link rel="canonical" href="'.url($path).'"', false)
            ->assertSee('work-belle-homes-real-estate.jpg');

        $this->assertSame('https://bellehomesrealestate.com/', $this->graph($path)['CreativeWork']['url']);
    }

    public function test_custom_canonicals_match_the_sitemap_and_social_metadata(): void
    {
        $page = SeoPage::forKey('about');
        $page->update(['canonical_url' => '/studio']);

        $this->get('/about?utm_source=referral')->assertOk()
            ->assertSee('<link rel="canonical" href="'.url('/studio').'"', false)
            ->assertSee('property="og:url" content="'.url('/studio').'"', false);

        $this->get('/sitemap.xml')->assertOk()
            ->assertSee('<loc>'.url('/studio').'</loc>', false)
            ->assertDontSee('<loc>'.url('/about').'</loc>', false);
    }

    public function test_service_pages_show_and_mark_up_the_same_faqs(): void
    {
        foreach (SeoContent::services() as $service) {
            $path = '/case-study/'.$service['slug'];
            $graph = $this->graph($path);

            $this->assertArrayHasKey('Service', $graph);
            $this->assertArrayHasKey('BreadcrumbList', $graph);
            $this->assertCount(count($service['faqs']), $graph['FAQPage']['mainEntity']);

            foreach ($service['faqs'] as [$question]) {
                $this->get($path)->assertSee($question);
            }
        }
    }

    public function test_thin_pages_stay_out_of_the_index_and_the_sitemap(): void
    {
        foreach (['/blog/tag/seo', '/blog?q=creator', '/service-details'] as $path) {
            $this->get($path)->assertSee('<meta name="robots" content="noindex', false);
        }

        $this->get('/sitemap.xml')
            ->assertDontSee('/service-details', false)
            ->assertDontSee('/blog/tag/', false)
            ->assertSee('/case-study/social-media-management', false);
    }

    public function test_the_update_keeps_titles_edited_in_the_admin(): void
    {
        SeoPage::forKey('home')->update(['meta_title' => 'My own title']);
        SeoPage::forKey('services')->update(['meta_title' => 'Digital Marketing Services | Rank Metric Media']);
        SeoPage::forKey('case-study-social-media-management')->delete();
        Setting::query()->where('key', 'seo_default_description')->update(['value' => 'My own description']);

        (require database_path('migrations/2026_12_26_000001_refresh_seo_defaults.php'))->up();

        $this->assertSame('My own title', SeoPage::forKey('home')->meta_title);
        $this->assertSame('Digital Marketing Services in Delhi | Rank Metric Media', SeoPage::forKey('services')->meta_title);
        $this->assertNotNull(SeoPage::forKey('case-study-social-media-management'));
        $this->assertSame('My own description', Setting::query()->where('key', 'seo_default_description')->value('value'));
    }
}
