<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\CptEntryResource;
use App\Models\CptEntry;
use App\Models\CustomPostType;
use Illuminate\Http\Request;

class CptController extends Controller
{
    public function index(Request $request, string $type)
    {
        $postType = $this->resolvePublicPostType($type);
        $perPage = min(100, max(1, (int) $request->query('per_page', 20)));

        $q = CptEntry::where('post_type_id', $postType->id)->published();

        if (($search = trim((string) $request->query('q', ''))) !== '') {
            $search = mb_substr($search, 0, 100);
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
            $q->where('title', 'like', "%{$escaped}%");
        }

        return CptEntryResource::collection($q->latest('published_at')->paginate($perPage));
    }

    public function show(string $type, string $slug)
    {
        $postType = $this->resolvePublicPostType($type);
        $entry = CptEntry::where('post_type_id', $postType->id)
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        return (new CptEntryResource($entry->load('postType')))->response();
    }

    protected function resolvePublicPostType(string $type): CustomPostType
    {
        return CustomPostType::where('slug', $type)
            ->where('is_active', true)
            ->where('publicly_queryable', true)
            ->where('show_in_rest', true)
            ->firstOrFail();
    }
}
