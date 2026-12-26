<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Support\Seo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    protected const PER_PAGE = 9;

    public function index(Request $request): View
    {
        $posts = Post::query()
            ->published()
            ->with(['category', 'author'])
            ->search($request->query('q'))
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('blog.index', [
            'seo' => $this->archiveSeo(Seo::forPage('blog', [
                'page_type' => 'CollectionPage',
                'crumbs' => [['Blog', route('blog.index')]],
            ]), $posts, filled($request->query('q'))),
            'posts' => $posts,
            'categories' => $this->categories(),
            'activeCategory' => null,
            'search' => $request->query('q'),
            'heading' => setting('blog_heading', 'The Journal'),
            'lead' => setting('blog_lead', 'Field notes on marketing, media and the systems that compound brand trust.'),
        ]);
    }

    public function category(Category $category, Request $request): View
    {
        abort_unless($category->is_active, 404);

        $posts = $category->posts()
            ->published()
            ->with(['category', 'author'])
            ->search($request->query('q'))
            ->orderByDesc('published_at')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        $seo = Seo::withDefaults([
            'title' => $category->meta_title ?: $category->name,
            'description' => $category->meta_description ?: Str::limit((string) $category->description, 160),
            'keywords' => $category->meta_keywords,
            'canonical' => route('blog.category', $category->slug),
            'og_image' => asset('assets/og/blog.jpg'),
            'page_type' => 'CollectionPage',
            'crumbs' => [['Blog', route('blog.index')], [$category->name, route('blog.category', $category->slug)]],
        ]);

        return view('blog.index', [
            'seo' => $this->archiveSeo($seo, $posts, filled($request->query('q')) || $posts->total() === 0),
            'posts' => $posts,
            'categories' => $this->categories(),
            'activeCategory' => $category,
            'search' => $request->query('q'),
            'heading' => $category->name,
            'lead' => $category->description ?: 'Every story filed under '.$category->name.'.',
        ]);
    }

    public function tag(Tag $tag, Request $request): View
    {
        $posts = $tag->posts()
            ->published()
            ->with(['category', 'author'])
            ->orderByDesc('published_at')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('blog.index', [
            // A tag with one or two posts only repeats them, so it stays out of
            // search results until it has enough articles to be useful.
            'seo' => $this->archiveSeo(Seo::withDefaults([
                'title' => (Str::length($tag->name) <= 3 ? Str::upper($tag->name) : Str::headline($tag->name)).' Articles',
                'description' => 'Read every Rank Metric Media article about '.$tag->name.': practical notes on marketing, media and growth from our Delhi team, updated as we publish.',
                'canonical' => route('blog.tag', $tag->slug),
                'og_image' => asset('assets/og/blog.jpg'),
                'page_type' => 'CollectionPage',
                'crumbs' => [['Blog', route('blog.index')], [$tag->name, route('blog.tag', $tag->slug)]],
            ]), $posts, $posts->total() < 3),
            'posts' => $posts,
            'categories' => $this->categories(),
            'activeCategory' => null,
            'search' => null,
            'heading' => '#'.$tag->name,
            'lead' => 'Every story tagged '.$tag->name.'.',
        ]);
    }

    public function show(Post $post): View
    {
        abort_unless(
            $post->status === 'published' && $post->published_at && $post->published_at->isPast(),
            404
        );

        $post->load(['category', 'author', 'tags']);

        // One view per visitor per post per session.
        $seen = session()->get('viewed_posts', []);
        if (! in_array($post->id, $seen, true)) {
            $post->registerView();
            session()->put('viewed_posts', array_merge($seen, [$post->id]));
        }

        $related = Post::query()
            ->published()
            ->with(['category', 'author'])
            ->whereKeyNot($post->id)
            ->when($post->category_id, fn ($q) => $q->where('category_id', $post->category_id))
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        if ($related->count() < 3) {
            $related = $related->merge(
                Post::query()->published()->with(['category', 'author'])
                    ->whereKeyNot($post->id)
                    ->whereNotIn('id', $related->pluck('id'))
                    ->orderByDesc('published_at')
                    ->take(3 - $related->count())
                    ->get()
            );
        }

        return view('blog.show', [
            'seo' => Seo::forPost($post),
            'post' => $post,
            'related' => $related,
            'toc' => $this->tableOfContents($post->content),
        ]);
    }

    /**
     * RSS feed so the blog is syndicatable and discoverable.
     */
    public function feed(): Response
    {
        $posts = Post::query()->published()->with('author')->orderByDesc('published_at')->take(30)->get();

        return response()
            ->view('blog.feed', ['posts' => $posts])
            ->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }

    /**
     * Give page 2+ its own title and canonical, and keep thin or search-result
     * pages out of the index while still letting crawlers follow their links.
     */
    protected function archiveSeo(array $seo, LengthAwarePaginator $posts, bool $noindex = false): array
    {
        if ($posts->currentPage() > 1) {
            $seo['title'] = 'Page '.$posts->currentPage().': '.$seo['title'];
            $seo['og_title'] = $seo['title'];
            $seo['canonical'] .= '?page='.$posts->currentPage();
        }

        if ($noindex) {
            $seo['robots'] = 'noindex, follow';
        }

        return $seo;
    }

    protected function categories()
    {
        return Category::query()
            ->where('is_active', true)
            ->withCount(['posts' => fn ($q) => $q->published()])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    /**
     * Pull <h2>/<h3> out of the post body to build an anchored table of contents.
     *
     * @return array<int, array{id: string, text: string, level: int}>
     */
    protected function tableOfContents(?string $html): array
    {
        if (blank($html)) {
            return [];
        }

        preg_match_all('/<h([23])[^>]*>(.*?)<\/h\1>/is', $html, $matches, PREG_SET_ORDER);

        $items = [];
        foreach ($matches as $m) {
            $text = trim(html_entity_decode(strip_tags($m[2])));
            if ($text === '') {
                continue;
            }
            $items[] = [
                'id' => Str::slug($text),
                'text' => $text,
                'level' => (int) $m[1],
            ];
        }

        return $items;
    }
}
