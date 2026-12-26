<?php

namespace App\Support;

/**
 * Search copy for the public site: titles, descriptions, service details and
 * service FAQs. The seeder and the SEO migration both read pages() so a new
 * install and an existing database end up with the same values. After that,
 * titles and descriptions are edited from Admin > SEO.
 */
class SeoContent
{
    public const BRAND = 'Rank Metric Media';

    /** @return array<string, array<string, mixed>> keyed by seo_pages.page_key */
    public static function pages(): array
    {
        $rows = [
            // key => [label, path, title, focus keyword, description, keywords, priority, frequency]
            'home' => ['Home', '/', 'Digital Marketing Agency in Delhi', 'digital marketing agency in delhi', 'Rank Metric Media is a digital marketing agency in Delhi for SEO, performance ads, websites, branding, video and influencer campaigns that earn trust.', 'digital marketing agency in delhi, creative agency delhi, growth marketing agency', 1.0, 'weekly'],
            'services' => ['Services', '/services', 'Digital Marketing Services in Delhi', 'digital marketing services', 'Explore our digital marketing services: SEO, performance marketing, web and app development, branding, graphic design, video, social and influencer campaigns.', 'digital marketing services, digital marketing services in delhi, creative services', 0.9, 'monthly'],
            'work' => ['Work', '/work', 'Marketing Portfolio & Client Work', 'marketing portfolio', 'See our marketing portfolio: branding, websites, SEO and lead generation projects for colleges, e-commerce stores, logistics, aviation and healthcare clients.', 'marketing portfolio, digital agency portfolio, client work', 0.9, 'weekly'],
            'about' => ['About', '/about', 'About Our Creative Agency in Delhi', 'creative agency in delhi', 'Meet Rank Metric Media, a creative agency in Delhi that joins strategy, design, technology and media to build brands people remember, trust and choose.', 'creative agency in delhi, about rank metric media', 0.7, 'monthly'],
            'contact' => ['Contact', '/contact', 'Contact Our Marketing Agency', 'contact our marketing agency', 'Contact our marketing agency in Delhi by phone, email, WhatsApp or the enquiry form. Tell us your goal and the right strategist will get back to you.', 'contact marketing agency, hire digital marketing agency delhi', 0.8, 'monthly'],
            'influencer-marketing' => ['Influencer Marketing', '/influencer-marketing', 'Influencer Marketing Agency in India', 'influencer marketing agency', 'An influencer marketing agency in India that matches your brand with digital creators and celebrities, then runs the campaign from brief to final report.', 'influencer marketing agency, celebrity endorsement agency, creator marketing, ugc campaigns', 0.9, 'weekly'],
            'blog' => ['Blog', '/blog', 'Digital Marketing Blog & Insights', 'digital marketing blog', 'The Rank Metric Media digital marketing blog: practical notes on SEO, paid media, creator campaigns and brand strategy that you can put to work this week.', 'digital marketing blog, seo tips, growth marketing strategy', 0.8, 'weekly'],
        ];

        $images = ['home' => 'home', 'services' => 'services', 'work' => 'work', 'about' => 'about', 'contact' => 'contact', 'influencer-marketing' => 'influencer-marketing', 'blog' => 'blog'];
        $pages = [];

        foreach ($rows as $key => [$label, $path, $title, $focus, $description, $keywords, $priority, $frequency]) {
            $pages[$key] = self::row($key, $label, $path, $title, $focus, $description, $keywords, $priority, $frequency, $images[$key]);
        }

        foreach (self::services() as $service) {
            $key = 'case-study-'.$service['slug'];
            $pages[$key] = self::row($key, 'Service · '.$service['label'], '/case-study/'.$service['slug'], $service['title'], $service['focus'], $service['description'], $service['keywords'], 0.8, 'monthly', $service['slug']);
        }

        // Sample layout page: reachable, but kept out of search results.
        $pages['service-details'] = ['index_follow' => false] + self::row('service-details', 'Service Details', '/service-details', 'Service Details', 'service details', 'A detailed look at how we scope, build and measure a single engagement, from the first workshop through to the outcomes we report back to the client.', null, 0.3, 'yearly', 'services');

        return $pages;
    }

    /** @return array<string, mixed> */
    protected static function row(string $key, string $label, string $path, string $title, string $focus, string $description, ?string $keywords, float $priority, string $frequency, string $image): array
    {
        return [
            'page_key' => $key,
            'label' => $label,
            'path' => $path,
            'meta_title' => $title.' | '.self::BRAND,
            'meta_description' => $description,
            'meta_keywords' => $keywords,
            'focus_keyword' => $focus,
            'og_image' => '/assets/og/'.$image.'.jpg',
            'index_follow' => true,
            'sitemap_priority' => $priority,
            'sitemap_frequency' => $frequency,
        ];
    }

    /**
     * Search detail for each service, keyed like SiteContent::services().
     *
     * @return array<string, array<string, mixed>>
     */
    public static function services(): array
    {
        return [
            'seo' => [
                'slug' => 'seo', 'label' => 'SEO', 'h1' => ['SEO Services', 'in Delhi'],
                'title' => 'SEO Services in Delhi', 'focus' => 'seo services in delhi', 'keywords' => 'seo services in delhi, seo agency delhi, technical seo, local seo',
                'description' => 'SEO services in Delhi covering technical fixes, on-page content, local search and link earning, so the people already looking for you can find you.',
                'includes' => [
                    ['Technical SEO', 'Crawling, indexing, site speed, mobile usability and structured data, so search engines can read every page that matters.'],
                    ['Keyword and intent research', 'We map what your buyers type at each stage and match every important search to one clear page.'],
                    ['On-page optimisation', 'Titles, headings, copy, images and internal links tuned around the topic instead of stuffed with keywords.'],
                    ['Content planning', 'Service pages, guides and articles planned around questions your customers already ask.'],
                    ['Local SEO', 'Business profile, local pages and consistent contact details that help nearby customers choose you.'],
                    ['Reporting', 'Rankings, organic traffic and enquiries tracked together, so you see what the work brings in.'],
                ],
                'faqs' => [
                    ['How long does SEO take to show results?', 'Technical fixes can be picked up within weeks. Meaningful growth in rankings and traffic usually takes three to six months, and longer in competitive markets.'],
                    ['Can you guarantee a number one ranking?', 'No honest agency can, because search engines decide the order. What we commit to is the right work, done properly and reported clearly.'],
                    ['Do I need SEO if I already run ads?', 'They do different jobs. Ads bring traffic while you pay for them. SEO builds visibility that keeps working, and it can reduce how much you depend on paid clicks.'],
                    ['Do you work on websites you did not build?', 'Yes. We start with an audit of the site as it is, then list the fixes in order of impact.'],
                ],
            ],
            'web' => [
                'slug' => 'web-development', 'label' => 'Web Development', 'h1' => ['Web Development', 'Company in Delhi'],
                'title' => 'Web Development Company in Delhi', 'focus' => 'web development company in delhi', 'keywords' => 'web development company in delhi, website design delhi, shopify development',
                'description' => 'A web development company in Delhi building fast, mobile-first websites and online stores that are easy to use, easy to update and ready for search.',
                'includes' => [
                    ['Website design', 'Layouts built around what a visitor needs to see before they trust you and get in touch.'],
                    ['Custom development', 'Clean, responsive builds that load quickly on phones as well as desktops.'],
                    ['E-commerce stores', 'Shopify stores with catalogue setup, payment gateway integration and product pages made to sell.'],
                    ['Course and learning platforms', 'Course structure, video lessons and student onboarding inside one website.'],
                    ['Search-ready structure', 'Clear page hierarchy, metadata, redirects and structured data included in the build.'],
                    ['Maintenance', 'Updates, content changes, backups and fixes after launch, so the site stays healthy.'],
                ],
                'faqs' => [
                    ['How long does a new website take?', 'It depends on the number of pages, the features and how quickly content is ready. We give you a timeline with milestones after the discovery stage.'],
                    ['Will I be able to update the website myself?', 'Yes. We build with an admin panel, so your team can change content, publish articles and manage enquiries without a developer.'],
                    ['Can you redesign my existing website without losing rankings?', 'Yes. We record the pages that already bring traffic, keep or redirect their addresses and check indexing after launch.'],
                    ['Do you build online stores?', 'Yes. We have built e-commerce sites with product catalogues and online payments. You can see examples on our Work page.'],
                ],
            ],
            'app' => [
                'slug' => 'app-development', 'label' => 'App Development', 'h1' => ['App Development', 'Company in Delhi'],
                'title' => 'App Development Company in Delhi', 'focus' => 'app development company in delhi', 'keywords' => 'app development company in delhi, mobile app development, ui ux design',
                'description' => 'An app development company in Delhi that plans, designs and builds mobile and web apps people enjoy using, from first wireframe to launch and support.',
                'includes' => [
                    ['Product discovery', 'We agree the core problem, the users and the smallest version worth launching.'],
                    ['UI and UX design', 'User flows, wireframes and a clickable prototype you can test before any code is written.'],
                    ['Mobile and web apps', 'Interfaces that feel quick and consistent across screen sizes and devices.'],
                    ['Backend and integrations', 'Accounts, payments, notifications and connections to the tools you already use.'],
                    ['Testing', 'Checks on real devices for speed, usability and edge cases before release.'],
                    ['Launch and support', 'Help with release, then fixes and improvements based on how people use the app.'],
                ],
                'faqs' => [
                    ['What does it cost to build an app?', 'Cost follows scope: the number of screens, user roles, integrations and platforms. Share your idea and we will suggest a first version and quote for it.'],
                    ['Do I need an app or a website?', 'If people will use it often or need device features, an app can make sense. If they mainly need information or a quick purchase, a fast website is usually the better start.'],
                    ['Can you work from my existing design?', 'Yes. We review it for gaps, agree any changes with you and build from there.'],
                    ['Do you support the app after launch?', 'Yes. We can stay on for fixes, updates and new features.'],
                ],
            ],
            'branding' => [
                'slug' => 'branding', 'label' => 'Branding', 'h1' => ['Branding Agency', 'in Delhi'],
                'title' => 'Branding Agency in Delhi', 'focus' => 'branding agency in delhi', 'keywords' => 'branding agency in delhi, brand identity design, logo design, brand strategy',
                'description' => 'A branding agency in Delhi for strategy, logo design, visual identity and brand guidelines that make your business easy to recognise, trust and remember.',
                'includes' => [
                    ['Brand strategy', 'Positioning, audience and message, agreed in plain language before design begins.'],
                    ['Logo design', 'A mark that works on a phone screen, a sign board and a business card.'],
                    ['Visual identity', 'Colour, type, imagery and layout rules that make everything look like it comes from you.'],
                    ['Brand guidelines', 'A clear reference your team, printers and partners can follow.'],
                    ['Brand collateral', 'Brochures, banners, stationery and social templates produced from the same system.'],
                    ['Rebranding', 'A planned move from the old identity to the new one, without confusing existing customers.'],
                ],
                'faqs' => [
                    ['What is the difference between a logo and a brand identity?', 'A logo is one mark. A brand identity is the full system around it: colours, type, imagery, tone and the rules for using them together.'],
                    ['When should a business rebrand?', 'Usually when the business has outgrown how it looks, the audience has changed, or the brand appears differently everywhere it is used.'],
                    ['What will I receive at the end?', 'Your logo files, colour and type specifications, brand guidelines and any collateral agreed in the scope.'],
                    ['Can you refresh our brand without starting again?', 'Yes. Often the right answer is to keep what people recognise and tidy up everything around it.'],
                ],
            ],
            'graphic' => [
                'slug' => 'graphic-design', 'label' => 'Graphic Design', 'h1' => ['Graphic Design', 'Services in Delhi'],
                'title' => 'Graphic Design Services in Delhi', 'focus' => 'graphic design services', 'keywords' => 'graphic design services, graphic design agency delhi, social media creatives, brochure design',
                'description' => 'Graphic design services in Delhi for social media creatives, brochures, banners, ad creatives and presentations that stay on brand and get noticed.',
                'includes' => [
                    ['Social media creatives', 'Posts, stories and carousels designed as a set, so your feed looks planned.'],
                    ['Ad creatives', 'Static and carousel ads in several versions, ready to test against each other.'],
                    ['Brochures and print', 'Brochures, flyers, standees and banners supplied as print-ready files.'],
                    ['WhatsApp and promotional designs', 'Clear offers and announcements sized for how people receive them.'],
                    ['Presentations', 'Pitch decks and company profiles that are easy to follow and easy to present.'],
                    ['Reusable templates', 'Editable templates, so your team can make everyday designs without starting over.'],
                ],
                'faqs' => [
                    ['Can I order a single design or do I need a monthly plan?', 'Both are possible. One-off projects suit a launch or an event. A monthly plan suits brands that publish regularly.'],
                    ['Will the designs match our existing brand?', 'Yes. We work from your guidelines. If you do not have any, we set simple rules first so everything stays consistent.'],
                    ['Which file formats do you deliver?', 'Print-ready PDF for print and PNG or JPG for digital use, plus editable files where the scope includes them.'],
                    ['How do revisions work?', 'We share a first draft, collect your comments in one round and refine from there. The number of rounds is agreed before we start.'],
                ],
            ],
            'performance' => [
                'slug' => 'performance-marketing', 'label' => 'Performance Marketing', 'h1' => ['Performance Marketing', 'Agency in Delhi'],
                'title' => 'Performance Marketing Agency Delhi', 'focus' => 'performance marketing agency', 'keywords' => 'performance marketing agency, meta ads agency delhi, google ads agency, lead generation',
                'description' => 'A performance marketing agency in Delhi running Meta and Google ads built around qualified leads, sales and cost per result instead of vanity metrics.',
                'includes' => [
                    ['Meta ads', 'Facebook and Instagram campaigns for leads and sales, from audience to creative to follow-up.'],
                    ['Google ads', 'Search and remarketing campaigns that reach people when they are ready to act.'],
                    ['Lead generation funnels', 'Landing pages, forms and WhatsApp flows that turn a click into a real conversation.'],
                    ['Creative testing', 'New hooks, formats and offers tested in a steady rhythm, so results do not depend on one ad.'],
                    ['Tracking setup', 'Pixels, conversion events and analytics checked before money is spent.'],
                    ['Budget and reporting', 'Spend moved toward what works, with cost per lead and return reported in plain numbers.'],
                ],
                'faqs' => [
                    ['How much should I spend on ads?', 'Enough to collect a useful number of results each week for your goal. We work backwards from your margins and your target cost per lead or sale.'],
                    ['Which platform is best for my business?', 'Search ads suit demand that already exists. Meta ads suit products and offers people need to discover. Many brands use both with separate jobs.'],
                    ['How soon will ads bring leads?', 'Leads can start soon after launch. The first few weeks are for learning which audience, message and offer bring the right ones.'],
                    ['Who owns the ad account?', 'You do. Campaigns run in your account, so the data and history stay with your business.'],
                ],
            ],
            'video' => [
                'slug' => 'video-editing', 'label' => 'Video Editing', 'h1' => ['Video Editing', 'Services in Delhi'],
                'title' => 'Video Editing Services in Delhi', 'focus' => 'video editing services', 'keywords' => 'video editing services, reels editing, video production agency delhi, ai video',
                'description' => 'Video editing services in Delhi for Reels, Shorts, brand films, ads and AI-based videos, cut to hold attention and tell your story in the first seconds.',
                'includes' => [
                    ['Reels and Shorts', 'Vertical edits with a strong opening, captions and pacing made for the feed.'],
                    ['Brand films', 'Interviews, office footage and product shots shaped into one clear story.'],
                    ['Video ads', 'Several hooks and lengths from the same footage, ready for testing.'],
                    ['AI-based videos', 'Promotional videos made with AI tools when a full shoot is not practical.'],
                    ['Motion graphics', 'Animated titles, logos and data that make simple points easier to follow.'],
                    ['Finishing', 'Colour, sound, subtitles and exports in the right size for each platform.'],
                ],
                'faqs' => [
                    ['Do you need me to supply footage?', 'You can send raw footage, or we can plan a video around stock, product images or AI-based visuals.'],
                    ['Can one video be used on every platform?', 'The story can, but the cut should change. We export separate versions for vertical, square and widescreen placements.'],
                    ['Do you add captions?', 'Yes. Many people watch without sound, so captions are part of our short-form edits.'],
                    ['How do I send large files?', 'A shared Google Drive or similar folder works well. We set up the folder structure with you at the start.'],
                ],
            ],
            'social' => [
                'slug' => 'social-media-management', 'label' => 'Social Media Management', 'h1' => ['Social Media Management', 'in Delhi'],
                'title' => 'Social Media Management in Delhi', 'focus' => 'social media management', 'keywords' => 'social media management, social media agency delhi, instagram management, content calendar',
                'description' => 'Social media management in Delhi: strategy, content calendar, design, reels, posting and reporting that keep your brand active, useful and consistent.',
                'includes' => [
                    ['Channel strategy', 'Which platforms deserve your time, who you are talking to and what each channel is for.'],
                    ['Content calendar', 'A monthly plan you approve in advance, balanced between useful, human and promotional posts.'],
                    ['Design and reels', 'Posts, carousels and short videos made in one consistent style.'],
                    ['Captions and publishing', 'Copy in your voice, posted on schedule with the right formats and tags.'],
                    ['Community support', 'A clear process for comments and messages, so interested people get an answer.'],
                    ['Monthly reporting', 'What people saved, shared and asked about, and what we will change next.'],
                ],
                'faqs' => [
                    ['How often should a business post?', 'As often as you can keep the quality up. A steady rhythm of useful posts is better than a busy week followed by silence.'],
                    ['Which platforms do you manage?', 'Mainly Instagram, Facebook, LinkedIn and YouTube. We recommend the ones your customers use instead of all of them.'],
                    ['Do I approve posts before they go live?', 'Yes. You see the calendar and designs first, and nothing is published until you approve it.'],
                    ['Can you combine social media with ads?', 'Yes. Organic posts show which messages people respond to, and the strongest ones can be turned into ads.'],
                ],
            ],
        ];
    }

    /**
     * Title and description for each client project page.
     *
     * @return array<string, array{0: string, 1: string}>
     */
    public static function projects(): array
    {
        return [
            'belle-homes-real-estate' => ['Belle Homes Real Estate Website in Dubai', 'Explore the Belle Homes Real Estate website with property search, off-plan developments and direct access to advisors for buyers and tenants in Dubai.'],
            'logan-college' => ['Logan College Branding & Social Media', 'How Rank Metric Media handled branding, social media creatives, AI-based videos and campaign collateral to support admissions at Logan College.'],
            'kanak-cargo' => ['Kanak Cargo Logistics Branding', 'Logistics branding for Kanak Cargo: promotional graphics, social creatives, WhatsApp marketing designs and reusable templates for B2B freight clients.'],
            'dias' => ['DIAS Delhi: SEO, Web & Branding', 'Delhi Institute of Advanced Studies: one team for SEO, website maintenance, social media, AI-based video and brochure design. See the work and results.'],
            'gratification-consultants' => ['Gratification Consultants Design', 'Social media graphics, technical carousels, reels and marketing collateral for Gratification Consultants and its aviation and aerospace audience.'],
            'dist' => ['DIST Website & Student Lead Ads', 'Website management, social media and Facebook and Instagram lead generation for DIST Science & Tech, built to bring in student enquiries for admissions.'],
            'person-to-personality' => ['Person to Personality LMS Website', 'A mobile-first learning website for Person to Personality with course integration, organised lessons and smooth onboarding. See how we built it.'],
            'abiir' => ['Abiir Shopify Store Development', 'Shopify store development for Abiir with Razorpay payments, product catalogue management, social media, graphic design and AI-based promotional videos.'],
            'indraini' => ['Indraini E-commerce Website Design', 'E-commerce website design for Indraini: UI and UX design, responsive development, product showcase pages and mobile optimisation by Rank Metric Media.'],
            'ioe-healthcare' => ['IOE Health Care Meta Lead Ads', 'Facebook and Instagram lead generation for IOE Health Care, planned to reach prospective paramedical students and improve the quality of enquiries.'],
            'sagar-maps' => ['Sagar Maps Website Development', 'Website design, development, content management and maintenance for Sagar Maps, giving a mapping business a clear, responsive and reliable home online.'],
        ];
    }
}
