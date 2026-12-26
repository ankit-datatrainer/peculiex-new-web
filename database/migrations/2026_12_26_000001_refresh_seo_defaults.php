<?php

use App\Models\SeoPage;
use App\Models\Setting;
use App\Support\SeoContent;
use Illuminate\Database\Migrations\Migration;

/**
 * Moves an existing database to the new SEO copy. A field is only replaced
 * while it still holds the original starter text, so anything edited in
 * Admin > SEO is left alone. New installs get the same copy from the seeder.
 */
return new class extends Migration
{
    protected const FIELDS = ['label', 'meta_title', 'meta_description', 'meta_keywords', 'focus_keyword', 'og_image', 'sitemap_priority', 'sitemap_frequency'];

    public function up(): void
    {
        if (SeoPage::query()->doesntExist()) {
            return;
        }

        $starter = $this->starter();

        foreach (SeoContent::pages() as $key => $new) {
            $page = SeoPage::forKey($key);

            if (! $page) {
                SeoPage::create($new);

                continue;
            }

            foreach (self::FIELDS as $i => $field) {
                $old = $starter[$key][$i] ?? null;

                // Loose comparison: decimals come back from MySQL as strings or floats.
                if (blank($page->{$field}) || (isset($starter[$key]) && $page->{$field} == $old)) {
                    $page->{$field} = $new[$field];
                }
            }

            if ($key === 'service-details') {
                $page->index_follow = false;
            }

            $page->save();
        }

        $settings = [
            'seo_default_title' => ['Rank Metric Media | Creative Digital Solutions', 'Digital Marketing Agency in Delhi | Rank Metric Media'],
            'seo_default_description' => [
                'Rank Metric Media is an award-winning creative digital agency driving results with bold, prismatic design and technical precision.',
                'Rank Metric Media is a digital marketing agency in Delhi for SEO, performance ads, websites, branding, video, social media and influencer campaigns.',
            ],
        ];

        foreach ($settings as $key => [$old, $new]) {
            Setting::query()->where('key', $key)->where('value', $old)->update(['value' => $new]);
        }

        Setting::flush();
    }

    public function down(): void
    {
        // Copy only; nothing structural to undo.
    }

    /** @return array<string, array<int, mixed>> starter values in FIELDS order */
    protected function starter(): array
    {
        return [
            'home' => ['Home', 'Rank Metric Media | Creative Digital Agency', 'Rank Metric Media builds growth systems for ambitious brands — performance marketing, SEO, influencer campaigns and design that earns trust and revenue.', 'digital marketing agency, creative agency delhi, growth marketing, brand strategy', 'creative digital agency', '/assets/perf_marketing_bg.png', 1, 'weekly'],
            'services' => ['Services', 'Digital Marketing Services | Rank Metric Media', 'Branding, web design, SEO, performance marketing and video editing — a full suite of services engineered to turn attention into measurable revenue.', 'digital marketing services, seo services, branding services, performance marketing', 'digital marketing services', '/assets/graphic_design_project_1779235785632.png', 0.9, 'monthly'],
            'work' => ['Work', 'Marketing Case Studies & Selected Work', 'Explore our portfolio of award-winning digital projects — immersive web experiences, bold brand identities and campaigns with measurable outcomes.', 'marketing case studies, digital agency portfolio, branding work', 'marketing case studies', '/assets/web_dev_project_1779235767420.png', 0.9, 'weekly'],
            'about' => ['About', 'About Rank Metric Media | Our Studio & Approach', 'We blend high-end editorial aesthetics with functional rawness to craft digital experiences that matter. Meet the team behind Rank Metric Media.', 'about rank metric media, digital agency team, agency culture', 'rank metric media', '/assets/perf_marketing_bg.png', 0.7, 'monthly'],
            'contact' => ['Contact', 'Contact Rank Metric Media | Start a Project', 'Ready to build something bold? Book a call or send us the brief — our strategists reply to every enquiry within one business day.', 'contact digital agency, hire marketing agency, start a project', 'contact rank metric media', '/assets/perf_marketing_bg.png', 0.8, 'monthly'],
            'influencer-marketing' => ['Influencer Marketing', 'Influencer Marketing Agency | Rank Metric Media', 'Influencer marketing drives 11x higher ROI than traditional advertising. We connect visionary brands with 50,000+ creators for measurable, compounding growth.', 'influencer marketing agency, creator marketing, celebrity endorsement, ugc campaigns', 'influencer marketing agency', '/assets/influ_banner.png', 0.9, 'weekly'],
            'blog' => ['Blog', 'Marketing Insights, Media & Growth Notes', 'Field notes on marketing, media and the systems that compound brand trust — strategy, creative and performance thinking you can apply this week.', 'marketing blog, media insights, growth marketing strategy, seo tips', 'marketing insights', '/assets/seo_project_1779237509656.png', 0.9, 'daily'],
            'service-details' => ['Service Details', 'Service Details | Rank Metric Media Case Study', 'A detailed look at how we scope, build and measure a single engagement from first workshop through to reported outcomes.', null, 'service details', '/assets/app_dev_project_1779235802659.png', 0.5, 'monthly'],
            'case-study-seo' => ['Case study · SEO', 'SEO Case Study | Rank Metric Media', 'A detailed look at our seo work — the brief, the approach we took and the measurable results it delivered for the client.', 'seo case study, seo agency', 'seo case study', '/assets/seo_project_1779237509656.png', 0.6, 'monthly'],
            'case-study-web-development' => ['Case study · Web Development', 'Web Development Case Study | Rank Metric Media', 'A detailed look at our web development work — the brief, the approach we took and the measurable results it delivered for the client.', 'web development case study, web development agency', 'web development case study', '/assets/seo_project_1779237509656.png', 0.6, 'monthly'],
            'case-study-app-development' => ['Case study · App Development', 'App Development Case Study | Rank Metric Media', 'A detailed look at our app development work — the brief, the approach we took and the measurable results it delivered for the client.', 'app development case study, app development agency', 'app development case study', '/assets/seo_project_1779237509656.png', 0.6, 'monthly'],
            'case-study-branding' => ['Case study · Branding', 'Branding Case Study | Rank Metric Media', 'A detailed look at our branding work — the brief, the approach we took and the measurable results it delivered for the client.', 'branding case study, branding agency', 'branding case study', '/assets/seo_project_1779237509656.png', 0.6, 'monthly'],
            'case-study-graphic-design' => ['Case study · Graphic Design', 'Graphic Design Case Study | Rank Metric Media', 'A detailed look at our graphic design work — the brief, the approach we took and the measurable results it delivered for the client.', 'graphic design case study, graphic design agency', 'graphic design case study', '/assets/seo_project_1779237509656.png', 0.6, 'monthly'],
            'case-study-performance-marketing' => ['Case study · Performance Marketing', 'Performance Marketing Case Study | Rank Metric Media', 'A detailed look at our performance marketing work — the brief, the approach we took and the measurable results it delivered for the client.', 'performance marketing case study, performance marketing agency', 'performance marketing case study', '/assets/seo_project_1779237509656.png', 0.6, 'monthly'],
            'case-study-video-editing' => ['Case study · Video Editing', 'Video Editing Case Study | Rank Metric Media', 'A detailed look at our video editing work — the brief, the approach we took and the measurable results it delivered for the client.', 'video editing case study, video editing agency', 'video editing case study', '/assets/seo_project_1779237509656.png', 0.6, 'monthly'],
        ];
    }
};
