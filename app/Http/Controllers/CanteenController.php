<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Store;

class CanteenController extends Controller
{
    public function index()
    {
        $stores = Store::where('is_active', true)
            ->withCount(['menus' => fn($q) => $q->where('is_available', true)])
            ->orderBy('name')
            ->get();

        return view('canteen.index', compact('stores'));
    }

    public function show(Store $store)
    {
        if (!$store->is_active) {
            abort(404);
        }

        $menus = Menu::where('store_id', $store->id)
            ->where('is_available', true)
            ->with('category')
            ->orderBy('name')
            ->paginate(12);

        return view('canteen.show', compact('store', 'menus'));
    }
}
