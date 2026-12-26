<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Support\Seo;
use App\Support\SeoContent;
use App\Support\SiteContent;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'seo' => Seo::forPage('home', ['nodes' => [
                Seo::faqNode(array_map(fn ($f) => [$f['q'], $f['a']], SiteContent::faqs())),
            ]]),
            'showLoader' => true,
            'latestPosts' => Post::query()
                ->published()
                ->with(['category', 'author'])
                ->orderByDesc('is_featured')
                ->orderByDesc('published_at')
                ->take(3)
                ->get(),
        ]);
    }

    public function services(): View
    {
        $services = array_map(fn ($s) => [$s['title'], route($s['route'])], array_values(SiteContent::services()));
        $services[] = ['Influencer Marketing', route('influencer')];

        return view('pages.services', ['seo' => Seo::forPage('services', [
            'page_type' => 'CollectionPage',
            'crumbs' => [['Services', route('services')]],
            'nodes' => [Seo::listNode('Digital marketing services', $services)],
        ])]);
    }

    public function serviceDetails(): View
    {
        return view('pages.service-details', ['seo' => Seo::forPage('service-details')]);
    }

    public function work(): View
    {
        return view('pages.work', [
            'seo' => Seo::forPage('work', [
                'page_type' => 'CollectionPage',
                'crumbs' => [['Work', route('work')]],
                'nodes' => [Seo::listNode('Client work', array_map(
                    fn ($slug, $p) => [$p['name'], route('work.show', $slug)],
                    array_keys(SiteContent::projects()),
                    SiteContent::projects()
                ))],
            ]),
            'projects' => SiteContent::projects(),
        ]);
    }

    /** One client project, e.g. /work/logan-college */
    public function project(string $slug): View
    {
        $projects = SiteContent::projects();
        abort_unless(isset($projects[$slug]), 404);

        $project = $projects[$slug];
        $keys = array_keys($projects);
        $next = $keys[(array_search($slug, $keys, true) + 1) % count($keys)];

        [$title, $description] = SeoContent::projects()[$slug]
            ?? [$project['name'].' '.$project['category'].' Project', $project['desc']];

        return view('pages.project', [
            'seo' => Seo::withDefaults([
                'title' => $title,
                'description' => $description,
                'canonical' => route('work.show', $slug),
                'image_alt' => $project['name'].' - '.$project['category'],
                'og_image' => asset('assets/og/work-'.$slug.'.jpg'),
                'crumbs' => [['Work', route('work')], [$project['name'], route('work.show', $slug)]],
                'nodes' => [[
                    '@type' => 'CreativeWork',
                    ...(isset($project['url']) ? ['url' => $project['url']] : []),
                    '@id' => route('work.show', $slug).'#project',
                    'name' => $title,
                    'description' => $description,
                    'image' => asset('assets/og/work-'.$slug.'.jpg'),
                    'genre' => $project['category'],
                    'keywords' => implode(', ', $project['services']),
                    'creator' => ['@id' => Seo::id('organization')],
                    'mainEntityOfPage' => ['@id' => route('work.show', $slug).'#webpage'],
                ]],
            ]),
            'slug' => $slug,
            'project' => $project,
            // Service pages this project belongs to, for internal links.
            'relatedServices' => array_filter(
                SiteContent::services(),
                fn ($s, $k) => in_array($slug, $s['projects'], true) || in_array($k, $project['filter'], true),
                ARRAY_FILTER_USE_BOTH
            ),
            'nextSlug' => $next,
            'next' => $projects[$next],
        ]);
    }

    public function about(): View
    {
        return view('pages.about', ['seo' => Seo::forPage('about', ['page_type' => 'AboutPage', 'crumbs' => [['About', route('about')]]])]);
    }

    public function contact(): View
    {
        return view('pages.contact', ['seo' => Seo::forPage('contact', ['page_type' => 'ContactPage', 'crumbs' => [['Contact', route('contact')]]])]);
    }

    public function influencer(): View
    {
        return view('pages.influencer-marketing', ['seo' => Seo::forPage('influencer-marketing', [
            'crumbs' => [['Services', route('services')], ['Influencer Marketing', route('influencer')]],
            'nodes' => [$this->serviceNode('Influencer Marketing', 'Influencer and celebrity campaigns managed from brief to report.', route('influencer'))],
        ])]);
    }

    /* ----------------------------- Case studies ----------------------------- */

    public function caseSeo(): View
    {
        return $this->caseStudy('seo', 'case-study-seo');
    }

    public function caseWeb(): View
    {
        return $this->caseStudy('web', 'case-study-web-development');
    }

    public function caseApp(): View
    {
        return $this->caseStudy('app', 'case-study-app-development');
    }

    public function caseBranding(): View
    {
        return $this->caseStudy('branding', 'case-study-branding');
    }

    public function caseGraphic(): View
    {
        return $this->caseStudy('graphic', 'case-study-graphic-design');
    }

    public function casePerformance(): View
    {
        return $this->caseStudy('performance', 'case-study-performance-marketing');
    }

    public function caseVideo(): View
    {
        return $this->caseStudy('video', 'case-study-video-editing');
    }

    public function caseSocial(): View
    {
        return $this->caseStudy('social', 'case-study-social-media-management');
    }

    /** @return array<string, mixed> */
    protected function serviceNode(string $name, string $description, string $url, array $includes = []): array
    {
        return array_filter([
            '@type' => 'Service',
            '@id' => $url.'#service',
            'name' => $name,
            'serviceType' => $name,
            'description' => $description,
            'url' => $url,
            'provider' => ['@id' => Seo::id('organization')],
            'areaServed' => [
                ['@type' => 'City', 'name' => 'Delhi'],
                ['@type' => 'Country', 'name' => 'India'],
            ],
            'hasOfferCatalog' => $includes ? [
                '@type' => 'OfferCatalog',
                'name' => $name,
                'itemListElement' => array_map(fn ($i) => [
                    '@type' => 'Offer',
                    'itemOffered' => ['@type' => 'Service', 'name' => $i[0], 'description' => $i[1]],
                ], $includes),
            ] : null,
        ]);
    }

    protected function caseStudy(string $service, string $seoKey): View
    {
        $services = SiteContent::services();
        $projects = SiteContent::projects();

        $detail = SeoContent::services()[$service];
        $url = route($services[$service]['route']);

        return view('pages.case-study', [
            'seo' => Seo::forPage($seoKey, [
                'crumbs' => [['Services', route('services')], [$detail['label'], $url]],
                'nodes' => [
                    $this->serviceNode($detail['label'], $detail['description'], $url, $detail['includes']),
                    Seo::faqNode($detail['faqs']),
                ],
            ]),
            'detail' => $detail,
            'key' => $service,
            'service' => $services[$service],
            'services' => $services,
            'related' => array_intersect_key($projects, array_flip($services[$service]['projects'])),
        ]);
    }
}
