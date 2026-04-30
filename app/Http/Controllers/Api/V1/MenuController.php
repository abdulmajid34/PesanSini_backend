<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Http\Resources\Api\V1\MenuItemResource;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    /**
     * Daftar menu dengan filter dan paginasi
     */
    public function index(Request $request)
    {
        $query = MenuItem::with('category')
            ->where('is_available', true);

        // Filter by category
        if ($request->has('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->category . '%');
            });
        }

        // Search by name
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Order by
        $sortBy = $request->get('sort_by', 'name');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $menus = $query->paginate($request->get('per_page', 20));

        return MenuItemResource::collection($menus);
    }

    /**
     * Detail satu menu
     */
    public function show($id)
    {
        $menu = MenuItem::with('category')->findOrFail($id);
        return new MenuItemResource($menu);
    }
}
