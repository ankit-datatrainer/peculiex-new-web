<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\SeoPage;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\BlogSeeder;
use Database\Seeders\SeoPageSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Rank Metric Media',
            'email' => 'support@rankmetricmedia.com',
            'password' => 'test-only-passphrase',
            'role' => User::ROLE_SUPER_ADMIN,
            'is_active' => true,
        ]);

        $this->seed([SettingsSeeder::class, SeoPageSeeder::class, BlogSeeder::class]);
    }

    /* ------------------------------ Auth ------------------------------ */

    public function test_admin_area_requires_authentication(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/posts')->assertRedirect(route('admin.login'));
        $this->get('/admin/seo')->assertRedirect(route('admin.login'));
    }

    public function test_super_admin_can_sign_in_with_the_provided_credentials(): void
    {
        $response = $this->post(route('admin.login.attempt'), [
            'email' => 'support@rankmetricmedia.com',
            'password' => 'test-only-passphrase',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->admin);
        $this->assertNotNull($this->admin->fresh()->last_login_at);
    }

    public function test_sign_in_fails_with_a_wrong_password(): void
    {
        $this->post(route('admin.login.attempt'), [
            'email' => 'support@rankmetricmedia.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_a_deactivated_account_cannot_sign_in(): void
    {
        $this->admin->update(['is_active' => false]);

        $this->post(route('admin.login.attempt'), [
            'email' => 'support@rankmetricmedia.com',
            'password' => 'test-only-passphrase',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    /* ---------------------------- Screens ----------------------------- */

    public function test_every_admin_screen_loads(): void
    {
        $this->actingAs($this->admin);

        $post = Post::firstOrFail();
        $category = Category::firstOrFail();
        $seoPage = SeoPage::firstOrFail();

        $paths = [
            '/admin',
            '/admin/analytics.json',
            '/admin/posts',
            '/admin/posts/create',
            "/admin/posts/{$post->id}/edit",
            '/admin/categories',
            '/admin/categories/create',
            "/admin/categories/{$category->id}/edit",
            '/admin/seo',
            "/admin/seo/{$seoPage->id}/edit",
            '/admin/seo/settings',
            '/admin/contacts',
            '/admin/subscribers',
            '/admin/settings',
            '/admin/users',
            '/admin/users/create',
            '/admin/profile',
        ];

        foreach ($paths as $path) {
            $this->get($path)->assertOk();
        }
    }

    /* ------------------------------ Blog ------------------------------ */

    public function test_admin_can_publish_a_post_with_a_featured_image(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin);

        $response = $this->post(route('admin.posts.store'), [
            'title' => 'How Media Budgets Should Flex Every Week',
            'slug' => '',
            'subtitle' => 'Weekly pacing beats quarterly planning.',
            'content' => '<h2>Why weekly</h2><p>'.str_repeat('Budget pacing matters. ', 60).'</p>',
            'excerpt' => '',
            'category_id' => Category::firstOrFail()->id,
            'status' => 'published',
            'is_featured' => '1',
            'tags' => 'media buying, pacing',
            'featured_image' => UploadedFile::fake()->image('cover.jpg', 1200, 630),
            'featured_image_alt' => 'A media plan on a whiteboard',
            'meta_title' => 'How Media Budgets Should Flex Every Week',
            'meta_description' => str_pad('Weekly budget pacing outperforms quarterly planning. ', 140, 'Here is the process we use. '),
            'meta_keywords' => 'media budget, pacing',
            'focus_keyword' => 'media budget',
            'twitter_card' => 'summary_large_image',
            'index_follow' => '1',
        ]);

        $post = Post::where('slug', 'how-media-budgets-should-flex-every-week')->firstOrFail();

        $response->assertRedirect(route('admin.posts.edit', $post));

        // slug, excerpt, reading time and tags are all derived automatically
        $this->assertNotEmpty($post->excerpt);
        $this->assertGreaterThanOrEqual(1, $post->reading_time);
        $this->assertCount(2, $post->tags);
        $this->assertNotNull($post->published_at);

        Storage::disk('public')->assertExists($post->featured_image);

        // ...and it is immediately live on the public site
        $this->get('/blog/'.$post->slug)->assertOk()->assertSee($post->title, false);
        $this->get('/blog')->assertOk()->assertSee($post->title, false);
        $this->get('/')->assertOk()->assertSee($post->title, false);
        $this->get('/sitemap.xml')->assertOk()->assertSee('/blog/'.$post->slug, false);
    }

    public function test_slugs_are_unique(): void
    {
        $this->actingAs($this->admin);

        $existing = Post::firstOrFail();

        $this->post(route('admin.posts.store'), [
            'title' => 'Another article',
            'slug' => $existing->slug,
            'status' => 'draft',
            'content' => '<p>Body copy.</p>',
        ]);

        $this->assertDatabaseHas('posts', ['slug' => $existing->slug.'-2']);
    }

    public function test_admin_can_toggle_and_trash_a_post(): void
    {
        $this->actingAs($this->admin);
        $post = Post::published()->firstOrFail();

        $this->patch(route('admin.posts.toggle-status', $post->id));
        $this->assertSame('draft', $post->fresh()->status);
        $this->get('/blog/'.$post->slug)->assertNotFound();

        $this->delete(route('admin.posts.destroy', $post->id));
        $this->assertSoftDeleted('posts', ['id' => $post->id]);

        $this->patch(route('admin.posts.restore', $post->id));
        $this->assertNotSoftDeleted('posts', ['id' => $post->id]);
    }

    public function test_slug_availability_endpoint(): void
    {
        $this->actingAs($this->admin);
        $existing = Post::firstOrFail();

        $this->getJson(route('admin.posts.slug-check', ['slug' => 'a-brand-new-slug']))
            ->assertOk()
            ->assertJson(['available' => true]);

        $this->getJson(route('admin.posts.slug-check', ['slug' => $existing->slug]))
            ->assertOk()
            ->assertJson(['available' => false]);
    }

    /* ------------------------------- SEO ------------------------------ */

    public function test_admin_can_edit_page_seo_and_it_renders(): void
    {
        $this->actingAs($this->admin);
        $page = SeoPage::where('page_key', 'about')->firstOrFail();

        $this->put(route('admin.seo.update', $page->id), [
            'meta_title' => 'A Brand New About Title For Our Studio',
            'meta_description' => str_pad('We are a studio that builds growth systems. ', 140, 'Here is our story. '),
            'meta_keywords' => 'about, studio',
            'focus_keyword' => 'about',
            'index_follow' => '1',
            'sitemap_priority' => '0.7',
            'sitemap_frequency' => 'monthly',
        ])->assertRedirect(route('admin.seo.index'));

        $this->get('/about')
            ->assertOk()
            ->assertSee('A Brand New About Title For Our Studio', false);
    }

    public function test_noindex_pages_are_excluded_from_the_sitemap(): void
    {
        $this->actingAs($this->admin);
        $page = SeoPage::where('page_key', 'about')->firstOrFail();

        $page->update(['index_follow' => false]);

        $this->get('/sitemap.xml')->assertOk()->assertDontSee(url('/about'), false);
        $this->get('/about')->assertOk()->assertSee('noindex, nofollow', false);
    }

    public function test_global_seo_settings_render_on_the_site(): void
    {
        $this->actingAs($this->admin);

        $this->put(route('admin.seo.globals.update'), [
            'seo_default_title' => 'Default title',
            'seo_title_suffix' => 'Rank Metric Media',
            'seo_default_description' => 'Default description',
            'seo_google_verification' => 'google-token-123',
            'analytics_ga4_id' => 'G-TEST12345',
        ])->assertRedirect();

        $html = $this->get('/')->getContent();

        $this->assertStringContainsString('google-site-verification" content="google-token-123"', $html);
        $this->assertStringContainsString('G-TEST12345', $html);
    }

    /* ---------------------------- Settings ---------------------------- */

    public function test_site_settings_drive_the_front_end(): void
    {
        $this->actingAs($this->admin);

        $this->put(route('admin.settings.update'), [
            'site_name' => 'Rank Metric Media',
            'contact_email' => 'hello@rankmetricmedia.com',
            'footer_blurb' => 'A totally new footer blurb for the studio.',
            'nav_cta_label' => 'Book a call',
        ])->assertRedirect();

        Setting::flush();

        $this->get('/')
            ->assertOk()
            ->assertSee('A totally new footer blurb for the studio.', false)
            ->assertSee('hello@rankmetricmedia.com', false)
            ->assertSee('Book a call', false);
    }

    /* ------------------------------ Roles ----------------------------- */

    public function test_editors_cannot_manage_the_team(): void
    {
        $editor = User::create([
            'name' => 'Editor',
            'email' => 'editor@rankmetricmedia.com',
            'password' => 'password123',
            'role' => User::ROLE_EDITOR,
            'is_active' => true,
        ]);

        $this->actingAs($editor);

        $this->get('/admin/posts')->assertOk();
        $this->get('/admin/users')->assertForbidden();
    }

    public function test_the_last_super_admin_cannot_be_demoted(): void
    {
        $this->actingAs($this->admin);

        $this->put(route('admin.users.update', $this->admin), [
            'name' => $this->admin->name,
            'email' => $this->admin->email,
            'role' => User::ROLE_EDITOR,
            'is_active' => '1',
        ])->assertSessionHasErrors('role');

        $this->assertSame(User::ROLE_SUPER_ADMIN, $this->admin->fresh()->role);
    }

    public function test_bulk_actions_apply_to_the_selected_posts(): void
    {
        $this->actingAs($this->admin);
        $ids = Post::take(2)->pluck('id')->all();

        $this->patch(route('admin.posts.bulk'), ['action' => 'draft', 'ids' => $ids])->assertSessionHas('success');
        $this->assertSame(2, Post::whereKey($ids)->where('status', 'draft')->count());

        $this->patch(route('admin.posts.bulk'), ['action' => 'publish', 'ids' => $ids]);
        $this->assertSame(2, Post::published()->whereKey($ids)->count());

        $this->patch(route('admin.posts.bulk'), ['action' => 'trash', 'ids' => $ids]);
        $this->assertSame(0, Post::whereKey($ids)->count());

        $this->patch(route('admin.posts.bulk'), ['action' => 'restore', 'ids' => $ids]);
        $this->assertSame(2, Post::whereKey($ids)->count());

        $this->patch(route('admin.posts.bulk'), ['action' => 'trash'])->assertSessionHasErrors('ids');
    }

    public function test_quick_draft_saves_an_indexable_draft(): void
    {
        $this->actingAs($this->admin);

        $this->post(route('admin.posts.store'), ['title' => 'Quick thought', 'content' => 'Hello', 'status' => 'draft', 'index_follow' => '1'])->assertRedirect();

        $post = Post::where('title', 'Quick thought')->firstOrFail();
        $this->assertSame('draft', $post->status);
        $this->assertTrue((bool) $post->index_follow);
    }
}
