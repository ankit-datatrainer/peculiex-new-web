<?php

namespace App\Support;

/**
 * Copy and structured content for the public pages.
 *
 * Everything the marketing pages render (services, client work, talent,
 * testimonials, process, FAQs) lives here, so a wording change is one edit
 * in one file. Contact details, socials, footer and blog copy stay editable
 * from Admin > Site settings.
 */
class SiteContent
{
    /** @return array<string, array<string, mixed>> */
    public static function services(): array
    {
        return [
            'branding' => [
                'title' => 'Branding', 'eyebrow' => 'Brand Identity & Strategy', 'tag' => 'Identity', 'icon' => 'gem',
                'route' => 'case.branding', 'image' => 'services/branding.webp', 'h1' => 'Branding Case Study',
                'desc' => "A logo isn't a brand. It's how people remember you, trust you, and talk about you when you're not in the room. We help businesses build a brand identity that feels authentic, stands out naturally, and gives people a reason to choose you over everyone else.",
                'highlights' => [
                    'Redefined core visual identity, increasing brand recognition metrics by 40%.',
                    'Established comprehensive brand guidelines applied seamlessly across 50+ touchpoints.',
                ],
                'chart' => null,
                'projects' => ['dias', 'logan-college', 'gratification-consultants'],
            ],
            'web' => [
                'title' => 'Web Experiences', 'eyebrow' => 'Web Design & Development', 'tag' => 'Development', 'icon' => 'code-xml',
                'route' => 'case.web', 'image' => 'services/web.webp', 'h1' => 'Web Development Case Study',
                'desc' => "Your website shouldn't just look beautiful; it should help your business grow. We create fast, modern websites that are easy to use, build trust instantly, and quietly guide visitors toward becoming customers.",
                'highlights' => [
                    'Optimized architecture reducing average page load times to under 1.2 seconds.',
                    'Revamped UX flows leading to a 35% increase in user session duration.',
                ],
                'chart' => ['type' => 'line', 'title' => 'Conversion rate over time', 'unit' => '%', 'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'], 'values' => [1.2, 1.5, 2.1, 2.8, 3.4, 4.1]],
                'projects' => ['belle-homes-real-estate', 'person-to-personality', 'dist', 'abiir'],
            ],
            'seo' => [
                'title' => 'SEO', 'eyebrow' => 'Search Engine Optimization', 'tag' => 'Growth', 'icon' => 'search',
                'route' => 'case.seo', 'image' => 'services/seo.webp', 'h1' => 'SEO Case Study',
                'desc' => 'The best customers are often the ones already searching for what you offer. We help your business show up where it matters, bringing in consistent organic traffic that keeps working long after the ads stop.',
                'highlights' => [
                    'Secured sustained page 1 rankings for 15+ high-intent industry keywords.',
                    'Scaled organic monthly traffic by 250% within the first two quarters.',
                ],
                'chart' => ['type' => 'bar', 'title' => 'Quarterly organic traffic', 'unit' => '', 'labels' => ['Q1', 'Q2', 'Q3', 'Q4'], 'values' => [12000, 25000, 48000, 85000]],
                'projects' => ['dias', 'dist', 'sagar-maps'],
            ],
            'performance' => [
                'title' => 'Performance Marketing', 'eyebrow' => 'Paid Media', 'tag' => 'Acquisition', 'icon' => 'chart-line',
                'route' => 'case.performance', 'image' => 'services/performance.webp', 'h1' => 'Performance Marketing Case Study',
                'desc' => 'Running ads is easy. Making them profitable is the real challenge. Every campaign we create is built around results, better leads, smarter spending, and steady growth backed by real data, not assumptions.',
                'highlights' => [
                    'Scaled ad spend profitably across channels, achieving an average 4.2x ROAS.',
                    'Decreased cost-per-lead (CPL) by 28% through rigorous, continuous A/B testing.',
                ],
                'chart' => ['type' => 'line', 'title' => 'ROAS over time', 'unit' => 'x', 'labels' => ['Month 1', 'Month 2', 'Month 3', 'Month 4', 'Month 5', 'Month 6'], 'values' => [1.2, 1.8, 2.5, 3.2, 3.8, 4.2]],
                'projects' => ['ioe-healthcare', 'dist', 'kanak-cargo'],
            ],
            'video' => [
                'title' => 'Video Editing', 'eyebrow' => 'Motion & Story', 'tag' => 'Motion', 'icon' => 'clapperboard',
                'route' => 'case.video', 'image' => 'services/video.webp', 'h1' => 'Video Editing Case Study',
                'desc' => 'People decide in seconds whether to keep watching or keep scrolling. We turn raw footage into videos that capture attention, tell your story naturally, and leave a lasting impression.',
                'highlights' => [
                    'Produced cinematic brand stories resulting in 65% higher video completion rates.',
                    'Delivered 30+ short-form assets optimized specifically for TikTok and Reels algorithms.',
                ],
                'chart' => ['type' => 'bar', 'title' => 'Audience retention by platform', 'unit' => '%', 'labels' => ['YouTube', 'TikTok', 'Instagram', 'LinkedIn'], 'values' => [55, 78, 65, 45]],
                'projects' => ['logan-college', 'gratification-consultants', 'abiir'],
            ],
            'social' => [
                'title' => 'Social Media Management', 'eyebrow' => 'Social & Content', 'tag' => 'Content', 'icon' => 'share-2',
                'route' => 'case.social', 'image' => 'work/logan-g2.webp', 'h1' => 'Social Media Management',
                'desc' => 'Showing up consistently matters more than posting constantly. We help your brand stay active with meaningful content, thoughtful strategy, and visuals that keep your audience engaged and your business top of mind.',
                'highlights' => [
                    'Grew community following by 12,000+ through organic, value-driven content series.',
                    'Boosted average engagement rate to 6.5%, significantly outperforming industry standards.',
                ],
                'chart' => null,
                'projects' => ['logan-college', 'dias', 'gratification-consultants'],
            ],
            'app' => [
                'title' => 'App Development', 'eyebrow' => 'Mobile & Product', 'tag' => 'Product', 'icon' => 'smartphone',
                'route' => 'case.app', 'image' => 'services/app.webp', 'h1' => 'App Development Case Study',
                'desc' => 'Engineering pixel-perfect, high-performance digital products with obsessive craft. No shortcuts, no compromises — only polished execution.',
                'highlights' => [], 'chart' => null,
                'projects' => ['person-to-personality', 'abiir', 'indraini'],
            ],
            'graphic' => [
                'title' => 'Graphic Design', 'eyebrow' => 'Creative & Collateral', 'tag' => 'Creative', 'icon' => 'pen-tool',
                'route' => 'case.graphic', 'image' => 'services/graphic.webp', 'h1' => 'Graphic Design Case Study',
                'desc' => 'Good work tells a story before anyone reads a word. We design experiences that stand out, feel great and connect.',
                'highlights' => [], 'chart' => null,
                'projects' => ['kanak-cargo', 'gratification-consultants', 'logan-college'],
            ],
        ];
    }

    /** The six services featured on the home and services pages. */
    public static function coreServices(): array
    {
        return array_intersect_key(self::services(), array_flip(['branding', 'web', 'seo', 'performance', 'video', 'social']));
    }

    /** Header mega menu. */
    public static function megaMenu(): array
    {
        return [
            ['title' => 'Growth', 'links' => [
                ['SEO & Organic Growth', route('case.seo')],
                ['Performance Marketing', route('case.performance')],
            ]],
            ['title' => 'Web & Product', 'links' => [
                ['Web Development', route('case.web')],
                ['App Development', route('case.app')],
            ]],
            ['title' => 'Brand & Creative', 'links' => [
                ['Brand Identity & Strategy', route('case.branding')],
                ['Graphic Design', route('case.graphic')],
                ['Video & Motion Production', route('case.video')],
            ]],
            ['title' => 'Social & Creators', 'links' => [
                ['Influencer Marketing', route('influencer')],
                ['Social Media Management', route('case.social')],
            ]],
        ];
    }

    /** @return array<string, array<string, mixed>> */
    public static function projects(): array
    {
        return [
            'belle-homes-real-estate' => [
                'name' => 'Belle Homes Real Estate', 'sector' => 'Real Estate', 'category' => 'Website Development', 'filter' => ['web'],
                'image' => 'work/belle-homes.webp', 'square' => 'work/belle-homes-sq.webp', 'logo' => 'logos/belle-homes.png',
                'url' => 'https://bellehomesrealestate.com/',
                'desc' => 'A Dubai property website where buyers, tenants and investors can compare homes by community, budget and number of bedrooms.',
                'gallery' => [],
                'pillars' => [
                    ['search', 'Property search', 'Start with a community or building, then narrow the list by price, property type and bedrooms.'],
                    ['video', 'Project films', 'Watch a development tour before shortlisting an off-plan home.'],
                    ['globe', 'Language and currency', 'Read in Arabic or English and compare prices in a familiar currency.'],
                ],
                'services' => ['Real estate website development', 'Property search and filters', 'Developer and community pages', 'Advisor enquiry forms'],
                'impact' => ['Buyers can compare completed homes with off-plan projects.', 'Tenants can search by building and budget without browsing sales listings.', 'Owners can reach the team directly for leasing and property management.'],
                'stats' => [],
            ],
            'logan-college' => [
                'name' => 'Logan College', 'sector' => 'Education', 'category' => 'Education Branding', 'filter' => ['branding', 'social'],
                'image' => 'work/logan.webp', 'square' => 'work/logan.webp', 'logo' => 'logos/logan.jpg',
                'desc' => 'Strategic branding and digital solutions that drive enrollment and build lasting impact.',
                'gallery' => ['work/logan-g1.webp', 'work/logan-g2.webp'],
                'pillars' => [
                    ['trending-up', 'Growth', 'Driving enrollment and expanding student reach.'],
                    ['video', 'Videos', 'Engaging AI-powered videos that inform and inspire.'],
                    ['pen-tool', 'Branding', 'Building a consistent brand that stands out.'],
                ],
                'services' => ['Social Media Management', 'AI-Based Video Creation', 'Graphic Designing', 'Social Media Creatives', 'Banners, Flags & Branding Collateral'],
                'impact' => ['Maintained a professional social media presence.', 'Produced AI-powered promotional videos.', 'Delivered consistent branding.', 'Supported admission campaigns with impactful creatives.'],
                'stats' => [['+35%', 'Increase in Admissions'], ['2M+', 'Video Views Generated']],
            ],
            'kanak-cargo' => [
                'name' => 'Kanak Cargo', 'sector' => 'Logistics', 'category' => 'Logistics', 'filter' => ['branding', 'performance'],
                'image' => 'work/kanak.webp', 'square' => 'work/kanak-sq.webp', 'logo' => 'logos/kanak.jpg',
                'desc' => 'Unified visual identity and direct client outreach systems driving agile B2B freight growth.',
                'gallery' => ['work/kanak-g1.webp'],
                'pillars' => [
                    ['image', 'Creatives', 'High-impact visual assets tailored for B2B logistics.'],
                    ['message-circle', 'WhatsApp', 'Direct client engagement and lead capture funnels.'],
                    ['eye', 'Visuals', 'Unified brand communication across all verticals.'],
                ],
                'services' => ['Graphic Designing', 'Social Media Creatives', 'Promotional Graphics', 'WhatsApp Marketing Designs'],
                'impact' => ['Delivered professionally branded creatives.', 'Improved visual consistency across freight marketing collateral.', 'Created reusable templates for client communication.', 'Enhanced client brand authority in B2B logistics.'],
                'stats' => [['+48%', 'Lead Inquiries'], ['85K+', 'WhatsApp Reach']],
            ],
            'dias' => [
                'name' => 'Delhi Institute of Advanced Studies', 'sector' => 'Education', 'category' => 'Brand Identity', 'filter' => ['branding', 'seo', 'social'],
                'image' => 'work/dias.webp', 'square' => 'work/dias-sq.webp', 'logo' => 'logos/dias.jpg',
                'desc' => 'Transforming institutional presence with award-winning design, integrated SEO, and comprehensive media assets.',
                'gallery' => [],
                'pillars' => [
                    ['globe', '360° Hub', 'Full digital marketing management under one agency.'],
                    ['search', 'SEO', 'Search authority and rankings across key programs.'],
                    ['pen-tool', 'Branding', 'Consistent online and offline collateral suite.'],
                ],
                'services' => ['360° Digital Marketing Management', 'Website Maintenance & Optimization', 'SEO Implementation', 'Social Media Management', 'AI-Based Video Content', 'Brochure & Collateral Design'],
                'impact' => ["Managed the institute's complete digital marketing ecosystem under one agency.", 'Maintained consistent brand identity across 20+ marketing touchpoints.', 'Improved website performance through continuous maintenance and optimization.', 'Strengthened search visibility with ongoing SEO implementation.', 'Delivered high-quality creative assets supporting admissions.'],
                'stats' => [['+42%', 'Student Admissions'], ['3.4M', 'Brand Impressions']],
            ],
            'gratification-consultants' => [
                'name' => 'Gratification Consultants', 'sector' => 'Consulting', 'category' => 'Aviation & Aerospace', 'filter' => ['branding', 'social'],
                'image' => 'work/gratification.webp', 'square' => 'work/gratification.webp', 'logo' => 'logos/gratification.jpg',
                'desc' => 'High-flying brand elevation, bespoke editorial motion graphics, and executive thought leadership.',
                'gallery' => ['work/gratification-g1.webp'],
                'pillars' => [
                    ['layers', 'Content', 'Tailored content systems for aviation leadership.'],
                    ['image', 'Carousels', 'Deep-dive technical carousels with high shareability.'],
                    ['play', 'Reels', 'Short-form video assets engineered for maximum reach.'],
                ],
                'services' => ['Social Media Graphic Designing', 'Carousel Design', 'Canva Reel Creation', 'Marketing Collateral Design', 'Client Branding Support'],
                'impact' => ['Delivered engaging content for Alberta Aviation.', 'Improved storytelling through reels and carousels.', 'Maintained consistent branding across touchpoints.', 'Supported client marketing with quality creatives.'],
                'stats' => [['+60%', 'Engagement Rate'], ['500K+', 'Total Interactions']],
            ],
            'dist' => [
                'name' => 'DIST Science & Tech', 'sector' => 'Education', 'category' => 'Web Platform', 'filter' => ['web', 'performance'],
                'image' => 'work/dist.webp', 'square' => 'work/dist.webp', 'logo' => 'logos/dist.jpg',
                'desc' => 'Modern web architecture coupled with hyper-targeted student acquisition funnels and digital campaigns.',
                'gallery' => ['work/dist-g1.webp'],
                'pillars' => [
                    ['globe', 'Website', 'High-speed, responsive campus digital portal.'],
                    ['users', 'Leads', 'Targeted Meta & Instagram acquisition funnels.'],
                    ['megaphone', 'Admissions', 'Performance creatives driving active applicants.'],
                ],
                'services' => ['Website Management', 'Website Updates & Maintenance', 'Social Media Management', 'Facebook & Instagram Lead Gen', 'Graphic Design for Admissions'],
                'impact' => ['Generated qualified student enquiries through Meta lead generation campaigns.', 'Improved online visibility during admission seasons.', 'Maintained an updated and professionally managed institutional website.', 'Delivered consistent branding across digital platforms.', 'Supported student admissions with performance-focused marketing campaigns.'],
                'stats' => [['3,200+', 'Verified Inquiries'], ['4.8x', 'Campaign ROAS']],
            ],
            'person-to-personality' => [
                'name' => 'Person to Personality', 'sector' => 'Coaching', 'category' => 'Personal Branding', 'filter' => ['web'],
                'image' => 'work/person.webp', 'square' => 'work/person-sq.webp', 'logo' => 'logos/person.jpg',
                'desc' => 'Scalable course architecture, dynamic LMS integration, and influential digital positioning.',
                'gallery' => ['work/person-g1.webp', 'work/person-g2.webp'],
                'pillars' => [
                    ['monitor', 'Platform', 'Bespoke digital portal with streamlined course flow.'],
                    ['graduation-cap', 'Courses', 'Smooth user onboarding and video content delivery.'],
                    ['zap', 'Scalable', 'Built with cutting-edge responsive web stack.'],
                ],
                'services' => ['Website Development', 'Course Integration', 'Website Content Management', 'Responsive Website Optimization'],
                'impact' => ['Built a professional learning platform.', 'Improved course accessibility and user engagement.', 'Organized educational content seamlessly.', 'Developed a scalable, mobile-first website.'],
                'stats' => [['10K+', 'Active Students'], ['4.9/5', 'Student Rating']],
            ],
            'abiir' => [
                'name' => 'Abiir', 'sector' => 'Retail', 'category' => 'E-commerce', 'filter' => ['web', 'social'],
                'image' => null, 'square' => null, 'logo' => 'logos/abiir.svg',
                'desc' => 'Product catalogue, brand storytelling & store UX.',
                'gallery' => [], 'pillars' => [],
                'services' => ['Shopify E-commerce Website Development', 'Website Maintenance', 'Razorpay Integration', 'Product Listing & Catalogue Management', 'Social Media Management', 'Graphic Designing', 'AI-Based Promotional Videos'],
                'impact' => ['Built a complete e-commerce ecosystem for online sales.', 'Enabled secure online payments.', 'Improved product presentation through structured catalogue management.', 'Established a premium digital brand identity.', 'Delivered continuous website support.'],
                'stats' => [],
            ],
            'indraini' => [
                'name' => 'Indraini', 'sector' => 'Lifestyle', 'category' => 'E-commerce', 'filter' => ['web', 'branding'],
                'image' => null, 'square' => null, 'logo' => 'logos/indraini.jpg',
                'desc' => 'E-commerce store & bespoke visual identity.',
                'gallery' => [], 'pillars' => [],
                'services' => ['Website UI/UX Design', 'Responsive Website Development', 'Product Showcase Design', 'Mobile Optimization'],
                'impact' => ['Created a modern online shopping experience.', 'Enhanced user experience with responsive design.', "Strengthened the brand's digital presence.", 'Optimized across desktop and mobile devices.'],
                'stats' => [],
            ],
            'ioe-healthcare' => [
                'name' => 'IOE Health Care', 'sector' => 'Healthcare', 'category' => 'Lead Generation', 'filter' => ['performance'],
                'image' => null, 'square' => null, 'logo' => 'logos/ioe.jpg',
                'desc' => 'Facebook and Instagram campaigns that bring qualified paramedical students to the Institute of Eminence.',
                'gallery' => [], 'pillars' => [],
                'services' => ['Facebook Lead Generation Campaigns', 'Instagram Advertisement Campaigns', 'Meta Ads Management', 'Student Acquisition Strategy'],
                'impact' => ['Generated qualified admission enquiries.', 'Reached prospective paramedical students.', 'Optimized campaigns for lead quality.', 'Supported institutional growth.'],
                'stats' => [],
            ],
            'sagar-maps' => [
                'name' => 'Sagar Maps', 'sector' => 'GeoTech', 'category' => 'Web Platform', 'filter' => ['web', 'seo'],
                'image' => null, 'square' => null, 'logo' => 'logos/sagarmaps.jpg',
                'desc' => 'Mapping product UI & interactive web platform.',
                'gallery' => [], 'pillars' => [],
                'services' => ['Website Design & Development', 'Website Content Management', 'Website Updates', 'Website Maintenance', 'Responsive Website Optimization'],
                'impact' => ['Built a professional online presence.', 'Developed a responsive website.', 'Improved client accessibility.', 'Ensured reliable website performance.'],
                'stats' => [],
            ],
        ];
    }

    /** Projects with artwork, used where a picture is needed. */
    public static function featuredProjects(): array
    {
        return array_filter(self::projects(), fn (array $p) => filled($p['image']));
    }

    public static function projectFilters(): array
    {
        return ['branding' => 'Branding', 'web' => 'Web Experiences', 'performance' => 'Performance Marketing', 'seo' => 'SEO', 'social' => 'Social Media'];
    }

    public static function impactStats(): array
    {
        return [
            ['value' => 120, 'suffix' => '+', 'label' => 'Projects Delivered', 'icon' => 'layers'],
            ['value' => 50, 'suffix' => '+', 'label' => 'Happy Clients', 'icon' => 'users'],
            ['value' => 8, 'suffix' => '+', 'label' => 'Years Experience', 'icon' => 'clock'],
            ['value' => 15, 'suffix' => '+', 'label' => 'Awards Won', 'icon' => 'trophy'],
        ];
    }

    public static function trackRecord(): array
    {
        return [
            ['value' => 50, 'suffix' => '+', 'title' => 'Ecommerce Brands', 'text' => 'We craft identities that feel right — not just good-looking, but meaningful, memorable and built to last.', 'icon' => 'shopping-bag'],
            ['value' => 150, 'suffix' => '+', 'title' => 'Brand Identity Projects', 'text' => 'A brand is more than a logo. We help you show up the same way everywhere — online, offline, everywhere between.', 'icon' => 'gem'],
            ['value' => 300, 'suffix' => '+', 'title' => 'Projects Completed', 'text' => 'Good work tells a story before anyone reads a word. We design experiences that stand out, feel great and connect.', 'icon' => 'layers'],
            ['value' => 100, 'suffix' => '+', 'title' => 'Web Experiences', 'text' => 'Your website should work hard and look good. We build sites that are easy to use and ready to grow with you.', 'icon' => 'monitor'],
        ];
    }

    public static function process(): array
    {
        return [
            ['icon' => 'compass', 'title' => 'Discovery', 'text' => 'We immerse ourselves in your brand DNA, mapping market landscapes and user psychologies to unearth the white space where opportunity lives.'],
            ['icon' => 'lightbulb', 'title' => 'Strategy', 'text' => 'Translating raw insight into decisive direction — from technical architecture to visual identity systems — every move calibrated for maximum impact.'],
            ['icon' => 'rocket', 'title' => 'Execution', 'text' => 'Engineering pixel-perfect, high-performance digital products with obsessive craft. No shortcuts, no compromises — only polished execution.'],
        ];
    }

    public static function testimonials(): array
    {
        return [
            ['name' => 'Karan Patel', 'photo' => 'people/karan.webp', 'topic' => 'Website design', 'text' => 'The new website design is sleek, incredibly fast, and has drastically improved our conversion rates.'],
            ['name' => 'Sneha Desai', 'photo' => 'people/sneha.webp', 'topic' => 'App development', 'text' => 'Rank Metric Media built an intuitive, high-performance app for us that our users absolutely love. Truly outstanding work!'],
            ['name' => 'Aditya Verma', 'photo' => 'people/aditya.webp', 'topic' => 'Ad campaigns', 'text' => 'Their ad campaigns are brilliant. We saw a huge spike in quality leads and our ROI skyrocketed within weeks.'],
        ];
    }

    public static function leadTestimonial(): string
    {
        return 'Rank Metric Media completely transformed our business. From building a flawless website and intuitive app to running highly profitable ad campaigns, they delivered beyond our expectations.';
    }

    public static function faqs(): array
    {
        return [
            ['q' => 'What does Rank Metric Media do?', 'a' => 'We are a creative digital agency. We build growth systems for ambitious brands across branding, web experiences, app development, SEO, performance marketing, video editing, social media management and influencer campaigns.'],
            ['q' => 'How does a project with you work?', 'a' => 'Every engagement moves through three stages: Discovery, where we map your market and audience; Strategy, where insight becomes an actionable roadmap; and Execution, where we design, build and launch.'],
            ['q' => 'Can you connect my brand with creators and celebrities?', 'a' => 'Yes. Our influencer team books digital creators and celebrity talent and runs the campaign end to end. You can browse the roster on the Influencer Marketing page.'],
            ['q' => 'How quickly will I hear back after I send an enquiry?', 'a' => 'Share a few details through the contact form and the right strategist will reply within one business day.'],
        ];
    }

    /** @return array{influencers: array, celebrities: array} */
    public static function talent(): array
    {
        return [
            'influencers' => [
                ['Chandrika Dixit', 'chandrika.dixit', 'Viral Food Creator', 'chandrika-dixit'],
                ['Munawar Faruqui', 'munawar.faruqui', 'Comedian & Artist', 'munawar-faruqui'],
                ['Anjali Arora', 'anjimaxuofficially', 'Top Digital Creator', 'anjali-arora'],
                ['Elnaaz Norouzi', '_elnaaz_', 'Global Icon & Model', 'elnaaz-norouzi'],
                ['Elvish Yadav', 'elvish_yadav', 'YouTuber & Reality Star', 'elvish-yadav'],
                ['Dolly Chaiwala', 'dolly_ki_tapri_nagpur', 'Viral Lifestyle Creator', 'dolly-chaiwala'],
                ['Armaan Malik', 'armaan__malik9', 'Top YouTuber & Creator', 'armaan-malik'],
                ['Aarush Bhola', 'aarushbhola17', 'Fitness & Lifestyle', 'aarush-bhola'],
                ['Varun Yadav', 'varunyadav', 'Fitness Creator', 'varun-yadav'],
                ['Tejaswini Prakash', 'tejaswiniprakash', 'Digital Creator & Actress', 'tejaswini-prakash'],
            ],
            'celebrities' => [
                ['Yo Yo Honey Singh', 'yoyohoneysingh', 'Global Music Icon', 'yo-yo-honey-singh'],
                ['Badshah', 'badboyshah', 'Music Superstar & Rapper', 'badshah'],
                ['Nora Fatehi', 'norafatehi', 'Global Dance Icon & Actress', 'nora-fatehi'],
                ['Tamannaah Bhatia', 'tamannaahspeaks', 'Bollywood & Pan-India Star', 'tamannaah-bhatia'],
                ['Sonu Sood', 'sonu_sood', 'Humanitarian & Actor', 'sonu-sood'],
                ['Riteish Deshmukh', 'riteishd', 'Bollywood Star & Director', 'riteish-deshmukh'],
                ['Vivek Oberoi', 'vivekoberoi', 'Actor & Entrepreneur', 'vivek-oberoi'],
                ['Jubin Nautiyal', 'jubin_nautiyal', 'Playback Singer & Music Star', 'jubin-nautiyal'],
                ['Zareen Khan', 'zareenkhan', 'Bollywood Actress', 'zareen-khan'],
            ],
        ];
    }
}
