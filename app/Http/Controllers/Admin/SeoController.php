<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\SeoPage;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SeoController extends Controller
{
    public function index(): View
    {
        $pages = SeoPage::orderBy('id')->get();

        return view('admin.seo.index', [
            'pages' => $pages,
            'averageScore' => $pages->isEmpty() ? 0 : (int) round($pages->avg(fn ($p) => $p->seoScore())),
            'postStats' => [
                'total' => Post::published()->count(),
                'missingMeta' => Post::published()->where(
                    fn ($q) => $q->whereNull('meta_description')->orWhere('meta_description', '')
                )->count(),
                'missingKeyword' => Post::published()->where(
                    fn ($q) => $q->whereNull('focus_keyword')->orWhere('focus_keyword', '')
                )->count(),
                'noindex' => Post::published()->where('index_follow', false)->count(),
            ],
            'weakestPosts' => Post::published()->get()
                ->sortBy(fn (Post $p) => $p->seoScore())
                ->take(5)
                ->values(),
        ]);
    }

    public function edit(SeoPage $seoPage): View
    {
        return view('admin.seo.edit', ['page' => $seoPage]);
    }

    public function update(Request $request, SeoPage $seoPage): RedirectResponse
    {
        $data = $request->validate([
            'meta_title' => ['nullable', 'string', 'max:190'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'focus_keyword' => ['nullable', 'string', 'max:120'],
            'canonical_url' => ['nullable', 'url', 'max:500'],
            'og_title' => ['nullable', 'string', 'max:190'],
            'og_description' => ['nullable', 'string', 'max:320'],
            'index_follow' => ['nullable', 'boolean'],
            'sitemap_priority' => ['required', 'numeric', 'between:0,1'],
            'sitemap_frequency' => ['required', 'in:always,hourly,daily,weekly,monthly,yearly,never'],
            'schema_markup' => ['nullable', 'string'],
            'og_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $data['index_follow'] = $request->boolean('index_follow');

        if ($request->hasFile('og_image_file')) {
            if ($seoPage->og_image && ! str_starts_with($seoPage->og_image, 'http')) {
                Storage::disk('public')->delete($seoPage->og_image);
            }
            $data['og_image'] = $request->file('og_image_file')->store('seo', 'public');
        }

        unset($data['og_image_file']);

        if (filled($data['schema_markup'] ?? null)) {
            json_decode($data['schema_markup']);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return back()->withInput()->withErrors(['schema_markup' => 'Schema markup must be valid JSON.']);
            }
        }

        $seoPage->update($data);

        return redirect()
            ->route('admin.seo.index')
            ->with('success', $seoPage->label.' SEO updated.');
    }

    public function globals(): View
    {
        return view('admin.seo.globals');
    }

    public function updateGlobals(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'seo_default_title' => ['nullable', 'string', 'max:190'],
            'seo_title_suffix' => ['nullable', 'string', 'max:80'],
            'seo_default_description' => ['nullable', 'string', 'max:320'],
            'seo_default_keywords' => ['nullable', 'string', 'max:500'],
            'seo_google_verification' => ['nullable', 'string', 'max:190'],
            'seo_bing_verification' => ['nullable', 'string', 'max:190'],
            'analytics_ga4_id' => ['nullable', 'string', 'max:60'],
            'analytics_gtm_id' => ['nullable', 'string', 'max:60'],
            'analytics_pixel_id' => ['nullable', 'string', 'max:60'],
            'social_twitter_handle' => ['nullable', 'string', 'max:60'],
            'seo_robots_txt' => ['nullable', 'string', 'max:4000'],
            'seo_head_scripts' => ['nullable', 'string', 'max:8000'],
            'seo_body_scripts' => ['nullable', 'string', 'max:8000'],
            'seo_default_og_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if ($request->hasFile('seo_default_og_image_file')) {
            $path = $request->file('seo_default_og_image_file')->store('seo', 'public');
            Setting::put('seo_default_og_image', $path, 'seo', 'image');
        }

        unset($data['seo_default_og_image_file']);

        Setting::putMany($data, 'seo');

        return back()->with('success', 'Global SEO settings saved.');
    }
}
