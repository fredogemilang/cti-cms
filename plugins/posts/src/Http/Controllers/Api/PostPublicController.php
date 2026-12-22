<?php

namespace Plugins\Posts\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Plugins\Posts\Models\Category;
use Plugins\Posts\Models\Post;

class PostPublicController extends Controller
{
    /**
     * Get published blog posts list
     */
    public function index(Request $request)
    {
        $perPage = min(100, max(1, (int) $request->query('per_page', 12)));

        $q = $this->publishedPostsQuery()->with(['categories', 'author']);

        if ($catSlug = $request->query('category')) {
            $q->whereHas('categories', fn ($c) => $c->where('slug', $catSlug));
        }

        if (($search = trim((string) $request->query('q', ''))) !== '') {
            $search = mb_substr($search, 0, 100);
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
            $q->where('title', 'like', "%{$escaped}%");
        }

        $posts = $q->latest('published_at')->paginate($perPage);
        $posts->getCollection()->each->makeHidden(['password']);

        return response()->json([
            'success' => true,
            'data' => $posts,
        ]);
    }

    /**
     * Get single published blog post detail
     */
    public function show(string $slug)
    {
        $post = $this->publishedPostsQuery()
            ->with(['categories', 'author'])
            ->where('slug', $slug)
            ->firstOrFail();

        $post->makeHidden(['password']);

        return response()->json([
            'success' => true,
            'data' => $post,
        ]);
    }

    /**
     * List blog categories
     */
    public function categories()
    {
        $categories = Category::withCount([
            'posts' => fn ($q) => $q->where('status', 'published')
                ->where(fn ($sub) => $sub->whereNull('published_at')->orWhere('published_at', '<=', now())),
        ])->get();

        return response()->json([
            'success' => true,
            'data' => $categories,
        ]);
    }

    /**
     * @return Builder<Post>
     */
    protected function publishedPostsQuery(): Builder
    {
        return Post::query()
            ->where('status', 'published')
            ->where(fn ($q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()))
            ->where(fn ($q) => $q->whereNull('visibility')->orWhere('visibility', 'public'));
    }
}
