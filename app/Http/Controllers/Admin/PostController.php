<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $posts = Post::query()
            ->with(['category', 'author'])
            ->when($request->filled('q'), fn ($q) => $q->search($request->query('q')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->query('status')))
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->query('category')))
            ->when($request->query('seo') === 'missing-meta', fn ($q) => $q->where(
                fn ($sub) => $sub->whereNull('meta_description')->orWhere('meta_description', '')
            ))
            ->when($request->query('trashed') === '1', fn ($q) => $q->onlyTrashed())
            ->latest('updated_at')
            ->paginate(12)
            ->withQueryString();

        return view('admin.posts.index', [
            'posts' => $posts,
            'categories' => Category::orderBy('name')->get(),
            'counts' => [
                'all' => Post::count(),
                'published' => Post::published()->count(),
                'draft' => Post::where('status', 'draft')->count(),
                'scheduled' => Post::where('status', 'scheduled')->count(),
                'trashed' => Post::onlyTrashed()->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.posts.form', [
            'post' => new Post(['status' => 'draft', 'index_follow' => true, 'twitter_card' => 'summary_large_image']),
            'categories' => Category::orderBy('name')->get(),
            'allTags' => Tag::orderBy('name')->pluck('name')->all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $data['user_id'] = $request->user()->id;
        $data = $this->handleUploads($request, $data);

        $post = Post::create($data);
        $this->syncTags($post, $request->input('tags'));

        return redirect()
            ->route('admin.posts.edit', $post)
            ->with('success', 'Post created. '.($post->status === 'published' ? 'It is live now.' : 'Saved as a draft.'));
    }

    public function edit(Post $post): View
    {
        $post->load('tags');

        return view('admin.posts.form', [
            'post' => $post,
            'categories' => Category::orderBy('name')->get(),
            'allTags' => Tag::orderBy('name')->pluck('name')->all(),
        ]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $data = $this->validated($request, $post);
        $data = $this->handleUploads($request, $data, $post);

        $post->update($data);
        $this->syncTags($post, $request->input('tags'));

        return redirect()
            ->route('admin.posts.edit', $post)
            ->with('success', 'Post updated.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Post moved to trash. You can restore it from the Trash filter.');
    }

    public function restore(Post $post): RedirectResponse
    {
        $post->restore();

        return back()->with('success', 'Post restored.');
    }

    public function toggleStatus(Post $post): RedirectResponse
    {
        $post->update([
            'status' => $post->status === 'published' ? 'draft' : 'published',
            'published_at' => $post->published_at ?? now(),
        ]);

        return back()->with('success', 'Post is now '.($post->status === 'published' ? 'live' : 'a draft').'.');
    }

    /**
     * Apply one action to every ticked row of the posts list.
     */
    public function bulk(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'action' => ['required', 'in:publish,draft,trash,restore'],
            'ids' => ['required', 'array'],
            'ids.*' => ['integer'],
        ], [
            'action.required' => 'Choose a bulk action first.',
            'ids.required' => 'Tick at least one post first.',
        ]);

        $posts = Post::withTrashed()->whereKey($data['ids'])->get();

        foreach ($posts as $post) {
            match ($data['action']) {
                'publish' => $post->update(['status' => 'published', 'published_at' => $post->published_at?->isPast() ? $post->published_at : now()]),
                'draft' => $post->update(['status' => 'draft']),
                'trash' => $post->delete(),
                'restore' => $post->restore(),
            };
        }

        $verb = ['publish' => 'published', 'draft' => 'switched to draft', 'trash' => 'moved to trash', 'restore' => 'restored'][$data['action']];

        return back()->with('success', $posts->count().' '.Str::plural('post', $posts->count()).' '.$verb.'.');
    }

    /**
     * Live slug availability check used by the editor.
     */
    public function slugCheck(Request $request): JsonResponse
    {
        $slug = Str::slug((string) $request->query('slug'));
        $ignore = $request->integer('ignore') ?: null;

        if ($slug === '') {
            return response()->json(['slug' => '', 'available' => false]);
        }

        $taken = Post::withTrashed()
            ->where('slug', $slug)
            ->when($ignore, fn ($q) => $q->whereKeyNot($ignore))
            ->exists();

        return response()->json([
            'slug' => $slug,
            'available' => ! $taken,
            'suggestion' => $taken ? Post::uniqueSlug($slug, $ignore) : $slug,
            'url' => url('/blog/'.$slug),
        ]);
    }

    /* --------------------------------------------------------------- */

    /**
     * @return array<string, mixed>
     */
    protected function validated(Request $request, ?Post $post = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:190'],
            'slug' => ['nullable', 'string', 'max:190', 'regex:/^[a-z0-9\-]+$/'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['nullable', 'string'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'status' => ['required', 'in:draft,published,scheduled'],
            'is_featured' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
            'featured_image_alt' => ['nullable', 'string', 'max:190'],
            'featured_image_url' => ['nullable', 'string', 'max:2000'],

            'meta_title' => ['nullable', 'string', 'max:190'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'focus_keyword' => ['nullable', 'string', 'max:120'],
            'canonical_url' => ['nullable', 'url', 'max:500'],
            'og_title' => ['nullable', 'string', 'max:190'],
            'og_description' => ['nullable', 'string', 'max:320'],
            'twitter_card' => ['nullable', 'in:summary,summary_large_image'],
            'index_follow' => ['nullable', 'boolean'],
            'schema_markup' => ['nullable', 'string'],

            'featured_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif,gif', 'max:5120'],
            'og_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'slug.regex' => 'The slug may only contain lowercase letters, numbers and hyphens.',
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['index_follow'] = $request->boolean('index_follow');

        if (blank($data['slug'] ?? null)) {
            $data['slug'] = Post::uniqueSlug($data['title'], $post?->id);
        } else {
            $data['slug'] = Post::uniqueSlug($data['slug'], $post?->id);
        }

        if (($data['status'] ?? null) === 'scheduled' && blank($data['published_at'])) {
            $data['status'] = 'draft';
        }

        // Validate any hand-written JSON-LD before it reaches the page.
        if (filled($data['schema_markup'] ?? null)) {
            json_decode($data['schema_markup']);
            if (json_last_error() !== JSON_ERROR_NONE) {
                $data['schema_markup'] = null;
                session()->flash('warning', 'The schema markup was not valid JSON and was cleared.');
            }
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function handleUploads(Request $request, array $data, ?Post $post = null): array
    {
        if ($request->boolean('remove_featured_image')) {
            if ($post?->featured_image && ! Str::startsWith($post->featured_image, ['http://', 'https://', '//', '/'])) {
                Storage::disk('public')->delete($post->featured_image);
            }
            $data['featured_image'] = null;
        } elseif ($request->hasFile('featured_image')) {
            if ($post?->featured_image && ! Str::startsWith($post->featured_image, ['http://', 'https://', '//', '/'])) {
                Storage::disk('public')->delete($post->featured_image);
            }
            $data['featured_image'] = $request->file('featured_image')->store('posts', 'public');
        } elseif (filled($data['featured_image_url'] ?? null)) {
            if ($post?->featured_image && ! Str::startsWith($post->featured_image, ['http://', 'https://', '//', '/'])) {
                Storage::disk('public')->delete($post->featured_image);
            }
            $data['featured_image'] = trim($data['featured_image_url']);
        }

        unset($data['featured_image_url']);

        if ($request->hasFile('og_image')) {
            if ($post?->og_image && ! Str::startsWith($post->og_image, ['http://', 'https://', '//', '/'])) {
                Storage::disk('public')->delete($post->og_image);
            }
            $data['og_image'] = $request->file('og_image')->store('posts/social', 'public');
        }

        return $data;
    }

    protected function syncTags(Post $post, ?string $raw): void
    {
        $names = collect(explode(',', (string) $raw))
            ->map(fn ($t) => trim($t))
            ->filter()
            ->unique()
            ->take(12);

        $ids = $names->map(function (string $name) {
            return Tag::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name])->id;
        });

        $post->tags()->sync($ids);
    }
}
