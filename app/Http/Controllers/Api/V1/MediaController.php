<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\MediaResource;
use App\Models\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $perPage = min(100, max(1, (int) $request->query('per_page', 20)));
        $q = $this->publicMediaQuery();

        if (($mime = trim((string) $request->query('mime', ''))) !== '') {
            $mime = mb_substr($mime, 0, 100);
            $escapedMime = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $mime);
            $q->where('mime_type', 'like', $escapedMime.'%');
        }

        if (($search = trim((string) $request->query('q', ''))) !== '') {
            $search = mb_substr($search, 0, 100);
            $escapedSearch = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
            $q->where(function (Builder $sub) use ($escapedSearch) {
                $sub->where('title', 'like', "%{$escapedSearch}%")
                    ->orWhere('original_filename', 'like', "%{$escapedSearch}%");
            });
        }

        return MediaResource::collection($q->latest()->paginate($perPage));
    }

    public function show(int $id)
    {
        $media = $this->publicMediaQuery()->findOrFail($id);

        return (new MediaResource($media))->response();
    }

    /**
     * Exclude private form-submission file uploads from unauthenticated public endpoints.
     *
     * @return Builder<Media>
     */
    protected function publicMediaQuery(): Builder
    {
        return Media::query()
            ->where(function (Builder $q) {
                $q->whereNull('title')
                    ->orWhere('title', 'not like', 'Form Upload - %');
            })
            ->where(function (Builder $q) {
                $q->whereNull('path')
                    ->orWhere(function (Builder $sub) {
                        $sub->where('path', 'not like', 'form-submissions/%')
                            ->where('path', 'not like', '%/form-submissions/%');
                    });
            });
    }
}
