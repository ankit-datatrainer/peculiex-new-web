<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Post;
use App\Models\PostView;
use App\Models\SeoPage;
use App\Models\Subscriber;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(): View
    {
        $publishedPosts = Post::query()->published()->get();

        /* ---------------- headline KPIs ---------------- */
        $viewsThisMonth = PostView::query()
            ->whereBetween('viewed_on', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('count');

        $viewsLastMonth = PostView::query()
            ->whereBetween('viewed_on', [
                now()->subMonth()->startOfMonth(),
                now()->subMonth()->endOfMonth(),
            ])
            ->sum('count');

        $leadsThisMonth = Contact::query()->whereBetween('created_at', [now()->startOfMonth(), now()])->count();
        $leadsLastMonth = Contact::query()->whereBetween('created_at', [
            now()->subMonth()->startOfMonth(),
            now()->subMonth()->endOfMonth(),
        ])->count();

        $stats = [
            [
                'label' => 'Total views',
                'value' => number_format((int) Post::query()->sum('views')),
                'sub' => number_format((int) $viewsThisMonth).' this month',
                'delta' => $this->percentChange($viewsThisMonth, $viewsLastMonth),
                'icon' => 'visibility',
                'accent' => 'orange',
            ],
            [
                'label' => 'Published posts',
                'value' => number_format($publishedPosts->count()),
                'sub' => Post::query()->where('status', 'draft')->count().' drafts waiting',
                'delta' => null,
                'icon' => 'article',
                'accent' => 'blue',
            ],
            [
                'label' => 'New leads',
                'value' => number_format(Contact::query()->count()),
                'sub' => Contact::query()->unread()->count().' unread',
                'delta' => $this->percentChange($leadsThisMonth, $leadsLastMonth),
                'icon' => 'inbox',
                'accent' => 'amber',
            ],
            [
                'label' => 'Subscribers',
                'value' => number_format(Subscriber::query()->where('is_active', true)->count()),
                'sub' => 'Newsletter list',
                'delta' => null,
                'icon' => 'mail',
                'accent' => 'emerald',
            ],
        ];

        /* ---------------- SEO health ---------------- */
        $postScores = $publishedPosts->map(fn (Post $p) => $p->seoScore());
        $pageScores = SeoPage::all()->map(fn (SeoPage $p) => $p->seoScore());
        $allScores = $postScores->merge($pageScores);

        $seoHealth = $allScores->isEmpty() ? 0 : (int) round($allScores->avg());

        $seoIssues = $this->seoIssues($publishedPosts);

        /* ---------------- 30-day traffic series ---------------- */
        $series = $this->viewsSeries(30);

        return view('admin.dashboard', [
            'stats' => $stats,
            'glance' => [
                'posts' => Post::query()->count(),
                'pages' => SeoPage::query()->count(),
                'categories' => Category::query()->count(),
                'leads' => Contact::query()->count(),
                'subscribers' => Subscriber::query()->where('is_active', true)->count(),
                'team' => User::query()->count(),
            ],
            'seoHealth' => $seoHealth,
            'seoIssues' => $seoIssues,
            'series' => $series,
            'topPosts' => Post::query()->published()->orderByDesc('views')->take(5)->get(),
            'recentPosts' => Post::query()->with('category')->latest()->take(5)->get(),
            'recentLeads' => Contact::query()->latest()->take(5)->get(),
            'categoryBreakdown' => Category::query()
                ->withCount(['posts' => fn ($q) => $q->published()])
                ->orderByDesc('posts_count')
                ->take(6)
                ->get(),
        ]);
    }

    /**
     * JSON endpoint the dashboard chart polls when the range changes.
     */
    public function analytics(): JsonResponse
    {
        $days = (int) request()->integer('days', 30);
        $days = in_array($days, [7, 30, 90], true) ? $days : 30;

        return response()->json($this->viewsSeries($days));
    }

    /**
     * @return array{labels: array<int, string>, values: array<int, int>, total: int}
     */
    protected function viewsSeries(int $days): array
    {
        $start = now()->subDays($days - 1)->startOfDay();

        $rows = PostView::query()
            ->where('viewed_on', '>=', $start->toDateString())
            ->selectRaw('viewed_on, SUM(count) as total')
            ->groupBy('viewed_on')
            ->pluck('total', 'viewed_on');

        $labels = [];
        $values = [];

        for ($i = 0; $i < $days; $i++) {
            $date = $start->copy()->addDays($i);
            $key = $date->toDateString();
            $labels[] = $date->format($days > 30 ? 'M j' : 'M j');
            $values[] = (int) ($rows[$key] ?? $rows[$key.' 00:00:00'] ?? 0);
        }

        return [
            'labels' => $labels,
            'values' => $values,
            'total' => array_sum($values),
        ];
    }

    /**
     * Surface the content that is actively costing organic traffic.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function seoIssues($posts): array
    {
        $issues = [];

        $missingMeta = $posts->filter(fn (Post $p) => blank($p->meta_description));
        if ($missingMeta->isNotEmpty()) {
            $issues[] = [
                'severity' => 'high',
                'title' => $missingMeta->count().' post(s) missing a meta description',
                'detail' => 'Search engines will invent their own snippet — usually a bad one.',
                'action' => route('admin.posts.index', ['seo' => 'missing-meta']),
            ];
        }

        $missingKeyword = $posts->filter(fn (Post $p) => blank($p->focus_keyword));
        if ($missingKeyword->isNotEmpty()) {
            $issues[] = [
                'severity' => 'medium',
                'title' => $missingKeyword->count().' post(s) without a focus keyword',
                'detail' => 'Set the phrase each article should rank for so the SEO score can grade it.',
                'action' => route('admin.posts.index'),
            ];
        }

        $missingImage = $posts->filter(fn (Post $p) => blank($p->featured_image));
        if ($missingImage->isNotEmpty()) {
            $issues[] = [
                'severity' => 'medium',
                'title' => $missingImage->count().' post(s) without a featured image',
                'detail' => 'Social shares and search thumbnails will fall back to a generic image.',
                'action' => route('admin.posts.index'),
            ];
        }

        $noIndex = Post::query()->published()->where('index_follow', false)->count();
        if ($noIndex > 0) {
            $issues[] = [
                'severity' => 'high',
                'title' => $noIndex.' published post(s) set to noindex',
                'detail' => 'These are live but invisible to Google. Confirm that is intentional.',
                'action' => route('admin.posts.index'),
            ];
        }

        $pagesMissing = SeoPage::query()
            ->where(fn ($q) => $q->whereNull('meta_description')->orWhere('meta_description', ''))
            ->count();
        if ($pagesMissing > 0) {
            $issues[] = [
                'severity' => 'high',
                'title' => $pagesMissing.' core page(s) missing meta descriptions',
                'detail' => 'Home, Services and Work carry the most search weight — fill these first.',
                'action' => route('admin.seo.index'),
            ];
        }

        if (blank(setting('analytics_ga4_id'))) {
            $issues[] = [
                'severity' => 'low',
                'title' => 'Google Analytics is not connected',
                'detail' => 'Add your GA4 measurement ID to start collecting real traffic data.',
                'action' => route('admin.seo.globals'),
            ];
        }

        if (blank(setting('seo_google_verification'))) {
            $issues[] = [
                'severity' => 'low',
                'title' => 'Search Console is not verified',
                'detail' => 'Add the verification token so you can submit the sitemap.',
                'action' => route('admin.seo.globals'),
            ];
        }

        return $issues;
    }

    protected function percentChange(int|float $current, int|float $previous): ?float
    {
        if ($previous <= 0) {
            return $current > 0 ? 100.0 : null;
        }

        return round((($current - $previous) / $previous) * 100, 1);
    }
}
