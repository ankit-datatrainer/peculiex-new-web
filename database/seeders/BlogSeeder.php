<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::where('role', User::ROLE_SUPER_ADMIN)->first() ?? User::first();

        /* ------------------------------ Categories ------------------------------ */
        $categories = collect([
            [
                'name' => 'Performance Marketing',
                'slug' => 'performance-marketing',
                'color' => '#C2410C',
                'sort_order' => 1,
                'description' => 'Paid media, creative testing and the measurement that tells you what actually worked.',
                'meta_title' => 'Performance Marketing Insights | Rank Metric Media',
                'meta_description' => 'Paid media strategy, creative testing frameworks and attribution thinking from the team running growth campaigns every day.',
                'meta_keywords' => 'performance marketing, paid media, google ads, meta ads, roas',
            ],
            [
                'name' => 'Influencer & Creator',
                'slug' => 'influencer-creator',
                'color' => '#CD4800',
                'sort_order' => 2,
                'description' => 'Creator partnerships, UGC and the economics of borrowed trust.',
                'meta_title' => 'Influencer & Creator Marketing | Rank Metric Media',
                'meta_description' => 'How to build creator partnerships that compound — selection, briefing, usage rights and the metrics that prove influencer marketing works.',
                'meta_keywords' => 'influencer marketing, creator economy, ugc, brand partnerships',
            ],
            [
                'name' => 'SEO & Content',
                'slug' => 'seo-content',
                'color' => '#415700',
                'sort_order' => 3,
                'description' => 'Search strategy, technical foundations and content that earns links and rankings.',
                'meta_title' => 'SEO & Content Strategy | Rank Metric Media',
                'meta_description' => 'Search strategy, technical SEO foundations and content frameworks that earn rankings, links and qualified organic traffic.',
                'meta_keywords' => 'seo strategy, technical seo, content marketing, search rankings',
            ],
            [
                'name' => 'Brand & Media',
                'slug' => 'brand-media',
                'color' => '#0F1B36',
                'sort_order' => 4,
                'description' => 'Positioning, identity and the media mix that builds durable brand trust.',
                'meta_title' => 'Brand Strategy & Media | Rank Metric Media',
                'meta_description' => 'Positioning, brand identity and media planning — how to build the kind of recognition that lowers your cost of acquisition over time.',
                'meta_keywords' => 'brand strategy, media planning, brand positioning, brand trust',
            ],
        ])->mapWithKeys(function (array $data) {
            $category = Category::firstOrCreate(['slug' => $data['slug']], $data);

            return [$data['slug'] => $category];
        });

        /* -------------------------------- Posts -------------------------------- */
        $posts = [
            [
                'title' => 'Why Your Marketing Budget Is Buying Attention But Not Trust',
                'slug' => 'marketing-budget-attention-vs-trust',
                'category' => 'brand-media',
                'featured_image' => '/assets/perf_marketing_bg.png',
                'featured_image_alt' => 'Marketing team reviewing brand trust and attention metrics on a dashboard',
                'subtitle' => 'Impressions are cheap. Belief is expensive. Here is how to tell which one your spend is actually producing.',
                'focus_keyword' => 'brand trust',
                'meta_title' => 'Why Marketing Spend Buys Attention But Not Brand Trust',
                'meta_description' => 'Most brands buy attention and call it growth. Here is how to diagnose whether your budget is building real brand trust or simply renting eyeballs.',
                'meta_keywords' => 'brand trust, marketing budget, brand strategy, media mix, marketing measurement',
                'tags' => ['brand strategy', 'media planning', 'measurement'],
                'is_featured' => true,
                'days_ago' => 4,
                'views' => 412,
                'content' => <<<'HTML'
<p>Every quarter we meet a brand that has doubled its media spend and seen its cost per acquisition rise anyway. The dashboards look busy. Impressions are up. Reach is up. Yet the pipeline is flat and the sales team is fighting the same objections it fought a year ago. The diagnosis is almost always the same: the budget is buying <strong>attention</strong>, and attention without <strong>brand trust</strong> is a rented audience that leaves the moment you stop paying.</p>

<h2>Attention is a commodity. Trust is an asset.</h2>
<p>Attention can be purchased on an open market at a published price. Any competitor with a corporate card can buy the same placements, target the same audience and out-bid you tomorrow. That makes attention a cost line, not a moat.</p>
<p>Trust behaves differently. It accumulates. It is slow to build and slow to erode, which means every month of consistent, credible presence lowers the persuasion burden on every future campaign. Brands with high trust convert the same traffic at materially better rates, and their paid media works harder because the audience already recognises the name in the ad.</p>

<h2>Three symptoms that you are renting attention</h2>
<p>Before changing anything, look for these three signals in your own numbers. They are unglamorous but diagnostic.</p>
<ul>
  <li><strong>Branded search is flat while spend climbs.</strong> If more people are seeing your ads but no more people are typing your name into Google, you are generating impressions without generating memory. Branded search volume is the cheapest proxy for brand trust that exists.</li>
  <li><strong>Direct traffic is not growing.</strong> A healthy brand accumulates people who come back without being retargeted. If every session requires a paid touch, you have not built recall.</li>
  <li><strong>Your conversion rate never improves.</strong> Trust shows up as efficiency. When the same landing page converts better year over year with no design change, that is brand equity doing the work.</li>
</ul>

<h2>Rebalancing the media mix</h2>
<p>The correction is not to abandon performance marketing. Performance channels are how you harvest demand that already exists, and cutting them mid-quarter is how brands accidentally amputate their own revenue. The correction is to stop asking performance channels to do a job they were never designed for.</p>
<p>In practice we rebalance along three lines. First, a meaningful share of budget moves to media whose job is memory rather than immediate response — creator partnerships, earned coverage, long-form content and consistent organic presence. Second, creative changes: instead of twelve interchangeable offers, you run a small number of distinctive, repeatable assets so that frequency compounds into recognition instead of fatigue. Third, measurement changes, because the old dashboard will punish the new strategy.</p>

<h2>Measure the thing you actually want</h2>
<p>If your only scoreboard is last-click return on ad spend, every trust-building investment will look like a failure and every retargeting campaign will look like a genius. Add three metrics to your monthly review: branded search volume, direct and organic session growth, and blended customer acquisition cost across all spend. Watched together over two or three quarters, these tell you whether the brand is getting easier to sell — which is the only durable form of marketing leverage.</p>

<h2>What good looks like after two quarters</h2>
<p>Clients who make this shift rarely see a dramatic week-one change, and we tell them so up front. What they see by month four or five is quieter and more valuable: paid campaigns that hold efficiency at higher spend, sales conversations that start further along, and a slow, steady climb in the number of people who arrive already knowing who you are. That is the compounding curve. It only starts once you stop mistaking attention for belief.</p>
HTML,
            ],
            [
                'title' => 'The Creator Brief That Actually Produces Performance',
                'slug' => 'creator-brief-that-produces-performance',
                'category' => 'influencer-creator',
                'featured_image' => '/assets/influ_banner.png',
                'featured_image_alt' => 'Content creators filming a branded influencer marketing campaign',
                'subtitle' => 'Most influencer campaigns fail in the brief, not the casting. Here is the structure we use on every partnership.',
                'focus_keyword' => 'creator brief',
                'meta_title' => 'How to Write a Creator Brief That Drives Real Performance',
                'meta_description' => 'Influencer campaigns usually fail in the brief, not the casting. Use this six-part creator brief structure to get content that converts and scales.',
                'meta_keywords' => 'creator brief, influencer marketing, ugc, creator partnerships, whitelisting',
                'tags' => ['influencer marketing', 'creative', 'ugc'],
                'is_featured' => false,
                'days_ago' => 11,
                'views' => 286,
                'content' => <<<'HTML'
<p>Brands blame casting when influencer campaigns underperform. In our experience the casting is usually fine. The <strong>creator brief</strong> is what failed — either because it was a brand deck in disguise, or because it was so loose that ten creators produced ten unrelated messages and none of them were usable as paid media afterwards.</p>
<p>A good brief does two contradictory things at once. It protects the one idea that has to land, and it leaves everything else genuinely open. Here is the six-part structure we use on every partnership.</p>

<h2>1. One message, written as a sentence</h2>
<p>Not three pillars. Not a value matrix. One sentence that a viewer should be able to repeat after watching. If your team cannot agree on that sentence, the campaign is not ready to brief. Everything else in the document exists to protect this line.</p>

<h2>2. The proof the creator can actually verify</h2>
<p>Creators are trusted because their audiences believe they are not simply reading a script. Give them something concrete and checkable — a real statistic, a trial period, a comparison they can run on camera. Claims a creator cannot verify are the fastest way to flatten the authenticity you are paying for.</p>

<h2>3. Hard boundaries, clearly separated from preferences</h2>
<p>Split the document into <strong>must</strong> and <strong>prefer</strong>. Musts are legal, regulatory and factual: required disclosure, claims that cannot be made, the correct product name. Preferences are everything else. When brands blur the two, creators over-correct toward the safest possible execution and you get bland content that no one watches.</p>

<h2>4. Format guidance, not a shot list</h2>
<p>Tell the creator where the content will live, how long it should run and what the first three seconds need to accomplish. Do not hand them a storyboard. The reason a creator's audience watches is that the creator knows the format better than you do; a shot list converts a specialist into an expensive camera operator.</p>

<h2>5. Usage rights agreed before anything is filmed</h2>
<p>This is where most of the recoverable value sits. Decide up front whether you can run the asset as paid media, for how long, on which platforms, and whether you may whitelist it through the creator's own handle. Negotiating usage after a video performs well is expensive and slow; negotiating it in the brief is routine. Campaigns that secure paid usage from the start typically get far more total value out of the same production budget, because the best-performing organic asset becomes the top-performing ad.</p>

<h2>6. The success definition, shared with the creator</h2>
<p>Tell creators what you are measuring. A creator optimising for saves will make different content than one optimising for click-through, and most of them will happily adjust if they know which one matters. Withholding the goal is a strange way to treat a partner whose judgement you are paying for.</p>

<h2>Reviewing the output</h2>
<p>When content comes back, review it against the single message and the hard boundaries — nothing else. Every additional round of subjective feedback costs you goodwill and delivery time while making the content measurably worse. If a creator missed the message, that is a brief problem to fix for the next round, not a reason to redesign their content for them.</p>
<p>Run this structure across a cohort of creators and something useful happens: you end up with a library of on-message, rights-cleared, format-native assets that your paid team can test immediately. That is the point at which influencer marketing stops being a brand expense and starts behaving like a performance channel.</p>
HTML,
            ],
            [
                'title' => 'Technical SEO Is Not Optional When AI Is Reading Your Site',
                'slug' => 'technical-seo-when-ai-reads-your-site',
                'category' => 'seo-content',
                'featured_image' => '/assets/seo_project_1779237509656.png',
                'featured_image_alt' => 'SEO specialist analysing technical search performance and structured data',
                'subtitle' => 'Search results are increasingly assembled, not just ranked. The sites that get cited are the ones machines can parse.',
                'focus_keyword' => 'technical seo',
                'meta_title' => 'Technical SEO in the AI Search Era | Rank Metric Media',
                'meta_description' => 'AI now assembles answers instead of ranking links. Here is the technical SEO checklist that decides whether your content gets cited or skipped.',
                'meta_keywords' => 'technical seo, structured data, schema markup, core web vitals, ai search',
                'tags' => ['seo', 'structured data', 'performance'],
                'is_featured' => false,
                'days_ago' => 19,
                'views' => 534,
                'content' => <<<'HTML'
<p>For a decade <strong>technical SEO</strong> was treated as hygiene — something you fixed once, handed to a developer, and forgot about. That framing no longer survives contact with how search actually works. Results are increasingly assembled rather than merely ranked, and the systems doing the assembling have to parse your site quickly and unambiguously before they will quote it.</p>
<p>The practical consequence is blunt: content quality gets you considered, but machine readability decides whether you are cited. Here is where we start on every audit.</p>

<h2>Structured data is now the summary you control</h2>
<p>Schema markup used to be a way to win a rich snippet. Today it is the most reliable way to state, in a format that cannot be misread, what a page is and who published it. Article, Organization, Product, FAQ and Breadcrumb schema together let a machine reconstruct your page without guessing from the layout.</p>
<p>Two rules matter. First, the markup must match the visible content exactly — inflated or invented schema gets a site ignored, not promoted. Second, mark up authorship and publisher properly. When several sources say roughly the same thing, provenance is one of the few remaining tie-breakers.</p>

<h2>Render-blocked content is invisible content</h2>
<p>If your key copy only appears after client-side JavaScript executes, you are gambling that every crawler renders your page fully and patiently. Many do not. Server-render or statically generate anything that carries meaning: headings, body copy, product details, prices. The test is simple — disable JavaScript and reload. Whatever disappears is content you cannot rely on being read.</p>

<h2>Speed is a crawl-budget decision</h2>
<p>Core Web Vitals still matter for users, but the sharper argument is economic. Crawlers allocate finite time per site. A slow site gets fewer pages fetched per visit, which means new and updated content is discovered late. Compress and correctly size images, serve modern formats, defer non-critical scripts and keep the main thread free. The gain is not only a ranking factor — it is a faster feedback loop on everything you publish.</p>

<h2>Structure your content the way a machine would extract it</h2>
<ul>
  <li><strong>Answer first.</strong> Put the direct answer immediately under the heading that asks the question, then expand. Extraction systems reward proximity.</li>
  <li><strong>One idea per heading.</strong> A heading that covers three topics cannot be cleanly quoted for any of them.</li>
  <li><strong>Keep the heading hierarchy honest.</strong> Headings chosen for visual size rather than logical nesting break the outline a parser builds.</li>
  <li><strong>Use real lists and tables.</strong> Comparable data in genuine markup is dramatically easier to lift than the same data described in a paragraph.</li>
</ul>

<h2>Stop fragmenting your own authority</h2>
<p>Duplicate URLs, uncontrolled parameters, missing canonicals and competing pages on the same topic all split the signals you have spent years earning. Consolidate overlapping pages into one strong resource, canonicalise aggressively and keep a clean, current sitemap. One authoritative page beats four partial ones in both classical rankings and citation selection.</p>

<h2>What to measure now</h2>
<p>Classic rank tracking is becoming a lagging and incomplete indicator. Add three things to your reporting: how often your brand appears in AI-generated answers for your core queries, whether your organic click-through rate is holding as result layouts change, and how quickly newly published pages get indexed. Together these tell you whether your technical foundation is keeping up with how people are actually finding answers — and there is no amount of good writing that compensates for a site machines cannot read.</p>
HTML,
            ],
        ];

        foreach ($posts as $data) {
            $category = $categories[$data['category']];

            $post = Post::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'title' => $data['title'],
                    'subtitle' => $data['subtitle'],
                    'content' => $data['content'],
                    'excerpt' => Str::limit(Post::plainText($data['content']), 180),
                    'featured_image' => $data['featured_image'],
                    'featured_image_alt' => $data['featured_image_alt'],
                    'category_id' => $category->id,
                    'user_id' => $author?->id,
                    'status' => 'published',
                    'is_featured' => $data['is_featured'],
                    'published_at' => now()->subDays($data['days_ago']),
                    'views' => $data['views'],
                    'meta_title' => $data['meta_title'],
                    'meta_description' => $data['meta_description'],
                    'meta_keywords' => $data['meta_keywords'],
                    'focus_keyword' => $data['focus_keyword'],
                    'og_title' => $data['meta_title'],
                    'og_description' => $data['meta_description'],
                    'twitter_card' => 'summary_large_image',
                    'index_follow' => true,
                ]
            );

            $tagIds = collect($data['tags'])->map(
                fn (string $name) => Tag::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name])->id
            );

            $post->tags()->sync($tagIds);
        }
    }
}
