<?php

namespace Plugins\Posts\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Plugins\Posts\Models\Post;

class PostAdminController extends Controller
{
    /**
     * List all posts for admin management
     */
    public function index(Request $request)
    {
        if (! $request->user()?->hasPermission('posts.view')) {
            return response()->json(['error' => 'Forbidden. Missing required permission.'], 403);
        }

        $perPage = min(100, max(1, (int) $request->query('per_page', 20)));
        $posts = Post::with(['categories', 'author'])->latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $posts,
        ]);
    }

    /**
     * Create a new post
     */
    public function store(Request $request)
    {
        if (! $request->user()?->hasPermission('posts.create')) {
            return response()->json(['error' => 'Forbidden. Missing required permission.'], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:posts,slug',
            'content' => 'nullable|string',
            'excerpt' => 'nullable|string',
            'featured_image' => 'nullable|string',
            'category_id' => 'nullable|integer|exists:categories,id',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'integer|exists:categories,id',
            'status' => 'nullable|string|in:draft,published,scheduled,archived',
            'published_at' => 'nullable|date',
        ]);

        $categoryIds = $this->extractCategoryIds($validated);
        unset($validated['category_id'], $validated['category_ids']);

        $validated['slug'] = ! empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']);
        $validated['status'] = $validated['status'] ?? 'published';
        $validated['published_at'] = $validated['published_at'] ?? now();

        $post = Post::create($validated);

        if ($categoryIds !== null) {
            $post->categories()->sync($categoryIds);
        }

        return response()->json([
            'success' => true,
            'message' => 'Post created successfully.',
            'data' => $post->load(['categories', 'author']),
        ], 201);
    }

    /**
     * Update an existing post
     */
    public function update(Request $request, int $id)
    {
        if (! $request->user()?->hasPermission('posts.edit')) {
            return response()->json(['error' => 'Forbidden. Missing required permission.'], 403);
        }

        $post = Post::findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'slug' => 'sometimes|required|string|max:255|unique:posts,slug,'.$post->id,
            'content' => 'nullable|string',
            'excerpt' => 'nullable|string',
            'featured_image' => 'nullable|string',
            'category_id' => 'nullable|integer|exists:categories,id',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'integer|exists:categories,id',
            'status' => 'nullable|string|in:draft,published,scheduled,archived',
            'published_at' => 'nullable|date',
        ]);

        $categoryIds = $this->extractCategoryIds($validated);
        unset($validated['category_id'], $validated['category_ids']);

        if (isset($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['slug']);
        }

        $post->update($validated);

        if ($categoryIds !== null) {
            $post->categories()->sync($categoryIds);
        }

        return response()->json([
            'success' => true,
            'message' => 'Post updated successfully.',
            'data' => $post->load(['categories', 'author']),
        ]);
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<int, int>|null
     */
    protected function extractCategoryIds(array $validated): ?array
    {
        if (array_key_exists('category_ids', $validated)) {
            return array_values(array_map('intval', (array) $validated['category_ids']));
        }

        if (array_key_exists('category_id', $validated)) {
            return $validated['category_id'] !== null ? [(int) $validated['category_id']] : [];
        }

        return null;
    }

    /**
     * Delete a post
     */
    public function destroy(Request $request, int $id)
    {
        if (! $request->user()?->hasPermission('posts.delete')) {
            return response()->json(['error' => 'Forbidden. Missing required permission.'], 403);
        }

        $post = Post::findOrFail($id);
        $post->delete();

        return response()->json([
            'success' => true,
            'message' => 'Post deleted successfully.',
        ]);
    }
}
