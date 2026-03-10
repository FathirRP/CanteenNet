<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('is_active', true)->get();
        $query = Menu::with(['category', 'store'])->where('is_available', true);

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $menus = $query->orderBy('name')->paginate(12);

        return view('menu.index', compact('menus', 'categories'));
    }

    public function show(Menu $menu)
    {
        $menu->load(['category', 'store']);
        $related = Menu::where('category_id', $menu->category_id)
            ->where('id', '!=', $menu->id)
            ->where('is_available', true)
            ->limit(4)
            ->get();

        return view('menu.show', compact('menu', 'related'));
    }

    public function liveSearch(Request $request)
    {
        $query = Menu::with(['category', 'store'])->where('is_available', true);

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->q . '%')
                  ->orWhere('description', 'like', '%' . $request->q . '%');
            });
        }

        $menus = $query->orderBy('name')->limit(20)->get();

        return response()->json($menus->map(function ($menu) {
            return [
                'id' => $menu->id,
                'name' => $menu->name,
                'description' => $menu->description,
                'price' => $menu->price,
                'image_url' => $menu->image ? $menu->image_url : null,
                'is_available' => $menu->is_available,
                'category' => $menu->category->name ?? '-',
                'store' => $menu->store->name ?? '-',
                'url' => route('menu.show', $menu),
            ];
        }));
    }
}
