<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;

class MenuPublicController extends Controller
{
    /**
     * Get active menu tree for frontend navigation (public-safe attributes only).
     */
    public function index()
    {
        $items = MenuItem::active()
            ->ordered()
            ->whereNull('parent_id')
            ->with(['children' => fn ($q) => $q->active()->ordered()])
            ->get()
            ->map(fn (MenuItem $item) => $this->transformItem($item))
            ->values();

        return response()->json([
            'success' => true,
            'data' => $items,
        ]);
    }

    /**
     * Strip internal RBAC / routing metadata (`permission`, `route`, `source`).
     *
     * @return array<string, mixed>
     */
    protected function transformItem(MenuItem $item): array
    {
        return [
            'id' => $item->id,
            'title' => $item->title,
            'url' => $item->getAttribute('url'),
            'icon' => $item->icon,
            'parent_id' => $item->parent_id,
            'order' => $item->order,
            'children' => $item->relationLoaded('children')
                ? $item->children->map(fn (MenuItem $child) => $this->transformItem($child))->values()->all()
                : [],
        ];
    }
}
