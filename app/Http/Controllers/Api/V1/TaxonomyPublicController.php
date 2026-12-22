<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\CustomTaxonomy;
use App\Models\TaxonomyTerm;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;

class TaxonomyPublicController extends Controller
{
    /**
     * List all public taxonomies
     */
    public function index()
    {
        $taxonomies = $this->publicTaxonomiesQuery()->get();

        return response()->json([
            'success' => true,
            'data' => $taxonomies,
        ]);
    }

    /**
     * List terms for a specific taxonomy slug
     */
    public function listTerms(string $slug)
    {
        $taxonomy = $this->publicTaxonomiesQuery()
            ->where('slug', $slug)
            ->firstOrFail();

        $terms = TaxonomyTerm::where('taxonomy_id', $taxonomy->id)
            ->withCount('entries')
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'taxonomy' => $taxonomy,
            'data' => $terms,
        ]);
    }

    /**
     * @return Builder<CustomTaxonomy>
     */
    protected function publicTaxonomiesQuery(): Builder
    {
        $query = CustomTaxonomy::query()
            ->where('is_active', true)
            ->where('show_in_rest', true);

        if (Schema::hasColumn('custom_taxonomies', 'publicly_queryable')) {
            $query->where('publicly_queryable', true);
        }

        return $query;
    }
}
