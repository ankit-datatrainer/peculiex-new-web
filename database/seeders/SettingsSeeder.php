<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $groups = [
            'general' => [
                'site_name' => 'Rank Metric Media',
                'site_tagline' => 'Creative Digital Agency',
                'nav_cta_label' => 'Talk',
            ],
            'contact' => [
                'contact_email' => 'support@rankmetricmedia.com',
                'contact_phone' => '+91 70423 44523',
                'contact_location' => 'Based in Delhi, India, Asia',
                'contact_address' => '',
                'contact_city' => 'Delhi',
                'contact_country' => 'India',
                'contact_form_heading' => 'Tell us what you are building.',
                'contact_form_sub' => 'Share a few details and the right strategist will reply within one business day.',
            ],
            'social' => [
                'social_instagram' => '',
                'social_facebook' => '',
                'social_linkedin' => '',
                'social_whatsapp' => 'https://api.whatsapp.com/send/?phone=917042344523&text&type=phone_number&app_absent=0',
                'social_youtube' => '',
                'social_twitter' => '',
                'social_twitter_handle' => '',
            ],
            'copy' => [
                'footer_heading' => "Let's Talk",
                'footer_blurb' => 'We help brands stand out through powerful design, strategy and storytelling.',
                'footer_tagline' => 'Built with Passion',
                'home_blog_heading' => 'Ideas that move metrics',
                'home_blog_sub' => 'Strategy, creative and performance thinking from the team building growth systems every day.',
                'blog_heading' => 'The Journal',
                'blog_lead' => 'Field notes on marketing, media and the systems that compound brand trust.',
                'newsletter_heading' => 'Marketing intelligence, monthly.',
                'newsletter_lead' => 'One email a month with the campaigns, creative and data worth stealing. No noise, unsubscribe anytime.',
            ],
            'seo' => [
                'seo_default_title' => 'Digital Marketing Agency in Delhi | Rank Metric Media',
                'seo_title_suffix' => 'Rank Metric Media',
                'seo_default_description' => 'Rank Metric Media is a digital marketing agency in Delhi for SEO, performance ads, websites, branding, video, social media and influencer campaigns.',
                'seo_default_keywords' => 'digital marketing agency, performance marketing, influencer marketing, seo agency, branding agency, delhi',
                'seo_google_verification' => '',
                'seo_bing_verification' => '',
                'seo_robots_txt' => '',
                'seo_head_scripts' => '',
                'seo_body_scripts' => '',
            ],
            'analytics' => [
                'analytics_ga4_id' => '',
                'analytics_gtm_id' => '',
                'analytics_pixel_id' => '',
            ],
        ];

        foreach ($groups as $group => $values) {
            foreach ($values as $key => $value) {
                // firstOrCreate so re-seeding never overwrites the client's edits
                Setting::firstOrCreate(
                    ['key' => $key],
                    ['value' => $value, 'group' => $group, 'type' => 'text']
                );
            }
        }

        Setting::flush();
    }
}
