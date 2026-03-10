<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\Store;
use App\Models\StoreDeposit;
use App\Models\TopupRequest;
use App\Models\User;
use App\Models\WithdrawalRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    // ─── Dashboard ───
    public function dashboard()
    {
        $stats = [
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'total_revenue' => Order::where('payment_status', 'paid')->sum('total_amount'),
            'total_customers' => User::where('role', 'customer')->count(),
            'total_menus' => Menu::count(),
            'total_categories' => Category::count(),
            'pending_topups' => TopupRequest::where('status', 'pending')->count(),
            'total_stores' => Store::count(),
            'total_sellers' => User::where('role', 'seller')->count(),
        ];

        $recentOrders = Order::with(['user', 'payment'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders'));
    }

    // ─── Category Management ───
    public function categories()
    {
        $categories = Category::withCount('menus')->orderBy('name')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function createCategory()
    {
        return view('admin.categories.form');
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image_url' => 'nullable|url|max:2000',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active');
        unset($validated['image_url']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('categories', 'public');
        } elseif ($request->filled('image_url')) {
            $validated['image'] = $this->resolveImageUrl($request->image_url);
        }

        Category::create($validated);

        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function editCategory(Category $category)
    {
        return view('admin.categories.form', compact('category'));
    }

    public function updateCategory(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image_url' => 'nullable|url|max:2000',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active');
        unset($validated['image_url']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('categories', 'public');
        } elseif ($request->filled('image_url')) {
            $validated['image'] = $this->resolveImageUrl($request->image_url);
        }

        $category->update($validated);

        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function deleteCategory(Category $category)
    {
        $category->delete();
        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil dihapus.');
    }

    public function uploadCategoryImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        ]);

        $path = $request->file('image')->store('categories', 'public');

        return response()->json([
            'success' => true,
            'url' => asset('storage/' . $path),
            'path' => $path,
        ]);
    }

    // ─── Menu Management ───
    public function menus()
    {
        $menus = Menu::with(['category', 'store'])->orderBy('name')->get();
        return view('admin.menus.index', compact('menus'));
    }

    public function createMenu()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $stores = Store::where('is_active', true)->orderBy('name')->get();
        return view('admin.menus.form', compact('categories', 'stores'));
    }

    public function storeMenu(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'store_id' => 'nullable|exists:stores,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image_url' => 'nullable|url|max:2000',
            'is_available' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_available'] = $request->boolean('is_available');
        unset($validated['image_url']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('menus', 'public');
        } elseif ($request->filled('image_url')) {
            $validated['image'] = $this->resolveImageUrl($request->image_url);
        }

        Menu::create($validated);

        return redirect()->route('admin.menus')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function editMenu(Menu $menu)
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $stores = Store::where('is_active', true)->orderBy('name')->get();
        return view('admin.menus.form', compact('menu', 'categories', 'stores'));
    }

    public function updateMenu(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'store_id' => 'nullable|exists:stores,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image_url' => 'nullable|url|max:2000',
            'is_available' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_available'] = $request->boolean('is_available');
        unset($validated['image_url']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('menus', 'public');
        } elseif ($request->filled('image_url')) {
            $validated['image'] = $this->resolveImageUrl($request->image_url);
        }

        $menu->update($validated);

        return redirect()->route('admin.menus')->with('success', 'Menu berhasil diperbarui.');
    }

    /**
     * Resolve image URL: if it's a local storage URL, extract the relative path.
     */
    private function resolveImageUrl(string $url): string
    {
        $storageBase = asset('storage/');
        if (str_starts_with($url, $storageBase)) {
            return str_replace($storageBase, '', $url);
        }

        return $url;
    }

    public function deleteMenu(Menu $menu)
    {
        $menu->delete();
        return redirect()->route('admin.menus')->with('success', 'Menu berhasil dihapus.');
    }

    public function uploadMenuImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        ]);

        $path = $request->file('image')->store('menus', 'public');

        return response()->json([
            'success' => true,
            'url' => asset('storage/' . $path),
            'path' => $path,
        ]);
    }

    // ─── Order Management ───
    public function orders(Request $request)
    {
        $query = Order::with(['user', 'payment']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.orders.index', compact('orders'));
    }

    public function showOrder(Order $order)
    {
        $order->load(['user', 'items.menu.store', 'payment']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,preparing,ready,completed,cancelled',
        ]);

        // Admin updates all items + the order itself
        $order->items()->update(['status' => $request->status]);
        $order->update(['status' => $request->status]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'status' => $order->status]);
        }

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function updatePaymentStatus(Request $request, Order $order)
    {
        $request->validate([
            'payment_status' => 'required|in:unpaid,paid',
        ]);

        $order->update(['payment_status' => $request->payment_status]);

        if ($request->payment_status === 'paid' && $order->payment) {
            $order->payment->update(['status' => 'confirmed']);
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'payment_status' => $order->payment_status]);
        }

        return redirect()->back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }

    // ─── Pickup Verification (Admin) ───
    public function pickupLookup(Request $request)
    {
        $request->validate([
            'pickup_token' => 'required|string|size:4',
        ]);

        $order = Order::where('pickup_token', $request->pickup_token)
            ->whereNotIn('status', ['cancelled'])
            ->with(['user', 'items.menu.store'])
            ->first();

        if (!$order) {
            return response()->json(['found' => false, 'message' => 'Pesanan tidak ditemukan dengan kode tersebut.']);
        }

        $statusLabels = ['pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'preparing' => 'Diproses', 'ready' => 'Siap Diambil', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'];

        return response()->json([
            'found' => true,
            'order' => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'customer_name' => $order->user->name,
                'class_name' => $order->class_name,
                'pickup_time' => $order->pickup_time,
                'payment_status' => $order->payment_status,
                'status' => $order->status,
                'status_label' => $statusLabels[$order->status] ?? $order->status,
                'already_picked_up' => $order->status === 'completed',
            ],
            'items' => $order->items->map(fn($item) => [
                'name' => $item->menu->name ?? 'Menu dihapus',
                'store_name' => $item->menu->store->name ?? '-',
                'image_url' => $item->menu && $item->menu->image ? $item->menu->image_url : null,
                'quantity' => $item->quantity,
                'price' => $item->price,
                'subtotal' => $item->subtotal,
                'status' => $item->status,
                'status_label' => $statusLabels[$item->status] ?? $item->status,
            ])->values(),
            'total' => $order->total_amount,
        ]);
    }

    public function pickupConfirm(Request $request, Order $order)
    {
        $request->validate([
            'pickup_token' => 'required|string|size:4',
        ]);

        if ($order->pickup_token !== $request->pickup_token) {
            return response()->json(['success' => false, 'message' => 'Kode pengambilan tidak cocok.'], 422);
        }

        if ($order->status === 'completed') {
            return response()->json(['success' => false, 'message' => 'Pesanan sudah dikonfirmasi sebelumnya.'], 422);
        }

        if ($order->status === 'cancelled') {
            return response()->json(['success' => false, 'message' => 'Pesanan sudah dibatalkan.'], 422);
        }

        // Admin marks ALL items as completed
        $order->items()->where('status', '!=', 'cancelled')->update(['status' => 'completed']);
        $order->update(['status' => 'completed']);

        return response()->json(['success' => true, 'message' => 'Pengambilan berhasil dikonfirmasi!']);
    }

    // ─── Reports ───
    public function reports(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        $orders = Order::whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->where('payment_status', 'paid')
            ->get();

        $totalRevenue = $orders->sum('total_amount');
        $totalOrders = $orders->count();

        $topMenus = \DB::table('order_items')
            ->join('menus', 'order_items.menu_id', '=', 'menus.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.payment_status', 'paid')
            ->whereBetween('orders.created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->select('menus.name', \DB::raw('SUM(order_items.quantity) as total_qty'), \DB::raw('SUM(order_items.subtotal) as total_sales'))
            ->groupBy('menus.id', 'menus.name')
            ->orderByDesc('total_qty')
            ->limit(10)
            ->get();

        return view('admin.reports', compact('startDate', 'endDate', 'totalRevenue', 'totalOrders', 'topMenus'));
    }

    // ─── Top-Up Request Management ───
    public function topupRequests(Request $request)
    {
        $query = TopupRequest::with('user', 'admin');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $topupRequests = $query->orderByRaw("FIELD(status, 'pending', 'approved', 'rejected')")
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $stats = [
            'pending' => TopupRequest::where('status', 'pending')->count(),
            'approved' => TopupRequest::where('status', 'approved')->count(),
            'rejected' => TopupRequest::where('status', 'rejected')->count(),
            'total_approved' => TopupRequest::where('status', 'approved')->sum('amount'),
        ];

        return view('admin.topups.index', compact('topupRequests', 'stats'));
    }

    public function approveTopup(TopupRequest $topupRequest)
    {
        if (!$topupRequest->isPending()) {
            return redirect()->back()->with('error', 'Permintaan ini sudah diproses sebelumnya.');
        }

        DB::beginTransaction();
        try {
            $topupRequest->update([
                'status' => 'approved',
                'admin_id' => auth()->id(),
                'processed_at' => now(),
            ]);

            $topupRequest->user->addBalance($topupRequest->amount);

            DB::commit();

            return redirect()->back()->with('success', 'Top-up Rp ' . number_format($topupRequest->amount, 0, ',', '.') . ' untuk ' . $topupRequest->user->name . ' berhasil disetujui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memproses top-up.');
        }
    }

    public function rejectTopup(Request $request, TopupRequest $topupRequest)
    {
        if (!$topupRequest->isPending()) {
            return redirect()->back()->with('error', 'Permintaan ini sudah diproses sebelumnya.');
        }

        $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        $topupRequest->update([
            'status' => 'rejected',
            'notes' => $request->notes,
            'admin_id' => auth()->id(),
            'processed_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Permintaan top-up dari ' . $topupRequest->user->name . ' ditolak.');
    }

    // ─── Store Management ───
    public function stores()
    {
        $stores = Store::withCount(['menus', 'sellers'])->orderBy('name')->get();
        return view('admin.stores.index', compact('stores'));
    }

    public function createStore()
    {
        return view('admin.stores.form');
    }

    public function storeStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'location' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image_url' => 'nullable|url|max:2000',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active');
        unset($validated['image_url']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('stores', 'public');
        } elseif ($request->filled('image_url')) {
            $validated['image'] = $this->resolveImageUrl($request->image_url);
        }

        Store::create($validated);

        return redirect()->route('admin.stores')->with('success', 'Toko/Kantin berhasil ditambahkan.');
    }

    public function editStore(Store $store)
    {
        $store->load(['sellers', 'menus']);
        return view('admin.stores.form', compact('store'));
    }

    public function updateStore(Request $request, Store $store)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'location' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image_url' => 'nullable|url|max:2000',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active');
        unset($validated['image_url']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('stores', 'public');
        } elseif ($request->filled('image_url')) {
            $validated['image'] = $this->resolveImageUrl($request->image_url);
        }

        $store->update($validated);

        return redirect()->route('admin.stores')->with('success', 'Toko/Kantin berhasil diperbarui.');
    }

    public function deleteStore(Store $store)
    {
        $store->delete();
        return redirect()->route('admin.stores')->with('success', 'Toko/Kantin berhasil dihapus.');
    }

    public function showStore(Store $store)
    {
        $store->load(['sellers', 'menus.category']);
        return view('admin.stores.show', compact('store'));
    }

    // ─── Seller Management ───
    public function sellers()
    {
        $sellers = User::where('role', 'seller')->with('store')->orderBy('name')->get();
        $stores = Store::where('is_active', true)->orderBy('name')->get();
        return view('admin.sellers.index', compact('sellers', 'stores'));
    }

    public function createSeller()
    {
        $stores = Store::where('is_active', true)->orderBy('name')->get();
        return view('admin.sellers.form', compact('stores'));
    }

    public function storeSeller(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'phone' => 'nullable|string|max:20',
            'store_id' => 'required|exists:stores,id',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'role' => 'seller',
            'store_id' => $validated['store_id'],
        ]);

        return redirect()->route('admin.sellers')->with('success', 'Penjual berhasil ditambahkan.');
    }

    public function editSeller(User $user)
    {
        if ($user->role !== 'seller') {
            abort(404);
        }
        $stores = Store::where('is_active', true)->orderBy('name')->get();
        return view('admin.sellers.form', compact('user', 'stores'));
    }

    public function updateSeller(Request $request, User $user)
    {
        if ($user->role !== 'seller') {
            abort(404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
            'phone' => 'nullable|string|max:20',
            'store_id' => 'required|exists:stores,id',
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'store_id' => $validated['store_id'],
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('admin.sellers')->with('success', 'Penjual berhasil diperbarui.');
    }

    public function deleteSeller(User $user)
    {
        if ($user->role !== 'seller') {
            abort(404);
        }
        $user->delete();
        return redirect()->route('admin.sellers')->with('success', 'Penjual berhasil dihapus.');
    }

    // ─── Buyer/Pembeli Management ───
    public function buyers()
    {
        $buyers = User::where('role', 'customer')->orderBy('name')->get();
        return view('admin.buyers.index', compact('buyers'));
    }

    public function createBuyer()
    {
        return view('admin.buyers.form');
    }

    public function storeBuyer(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'role' => 'customer',
        ]);

        return redirect()->route('admin.buyers')->with('success', 'Pembeli berhasil ditambahkan.');
    }

    public function editBuyer(User $user)
    {
        if ($user->role !== 'customer') {
            abort(404);
        }
        return view('admin.buyers.form', compact('user'));
    }

    public function updateBuyer(Request $request, User $user)
    {
        if ($user->role !== 'customer') {
            abort(404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('admin.buyers')->with('success', 'Pembeli berhasil diperbarui.');
    }

    public function deleteBuyer(User $user)
    {
        if ($user->role !== 'customer') {
            abort(404);
        }
        $user->delete();
        return redirect()->route('admin.buyers')->with('success', 'Pembeli berhasil dihapus.');
    }

    // ─── Store Finance ───
    public function storeFinance(Store $store, Request $request)
    {
        $store->load(['sellers', 'menus']);
        $storeMenuIds = $store->menus->pluck('id');

        $date = $request->input('date', today()->toDateString());

        // Daily sold items
        $dailySold = OrderItem::whereIn('menu_id', $storeMenuIds)
            ->whereHas('order', fn($q) => $q->where('payment_status', 'paid')->whereDate('created_at', $date))
            ->with('menu')
            ->get();

        $dailyGross = $dailySold->sum('subtotal');
        $dailyItemsCount = $dailySold->sum('quantity');

        // Group by menu
        $dailyByMenu = $dailySold->groupBy('menu_id')->map(function ($items) {
            return [
                'name' => $items->first()->menu->name ?? 'Deleted',
                'quantity' => $items->sum('quantity'),
                'subtotal' => $items->sum('subtotal'),
            ];
        })->values();

        // Tax rate
        $taxPercent = (float) Setting::getValue('admin_tax_percent', 12);

        // All deposits for this store
        $deposits = StoreDeposit::where('store_id', $store->id)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        // All withdrawals
        $withdrawals = WithdrawalRequest::where('store_id', $store->id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        // Balance calculation: total net from confirmed deposits - total approved withdrawals
        $totalNetDeposits = StoreDeposit::where('store_id', $store->id)->where('status', 'confirmed')->sum('net_amount');
        $totalWithdrawn = WithdrawalRequest::where('store_id', $store->id)->where('status', 'approved')->sum('amount');
        $storeBalance = $totalNetDeposits - $totalWithdrawn;

        // Total gross ever (for admin revenue reference)
        $totalGross = StoreDeposit::where('store_id', $store->id)->where('status', 'confirmed')->sum('gross_amount');
        $totalTax = StoreDeposit::where('store_id', $store->id)->where('status', 'confirmed')->sum('tax_amount');

        return view('admin.stores.finance', compact(
            'store', 'date', 'dailyByMenu', 'dailyGross', 'dailyItemsCount',
            'taxPercent', 'deposits', 'withdrawals', 'storeBalance',
            'totalGross', 'totalTax', 'totalNetDeposits', 'totalWithdrawn'
        ));
    }

    public function createDeposit(Request $request, Store $store)
    {
        $validated = $request->validate([
            'period_start' => 'required|date',
            'period_end' => 'required|date|after_or_equal:period_start',
            'notes' => 'nullable|string|max:500',
        ]);

        $storeMenuIds = Menu::where('store_id', $store->id)->pluck('id');

        // Calculate gross from orders in the period
        $grossAmount = OrderItem::whereIn('menu_id', $storeMenuIds)
            ->whereHas('order', function ($q) use ($validated) {
                $q->where('payment_status', 'paid')
                    ->whereBetween('created_at', [$validated['period_start'] . ' 00:00:00', $validated['period_end'] . ' 23:59:59']);
            })->sum('subtotal');

        $itemsSold = OrderItem::whereIn('menu_id', $storeMenuIds)
            ->whereHas('order', function ($q) use ($validated) {
                $q->where('payment_status', 'paid')
                    ->whereBetween('created_at', [$validated['period_start'] . ' 00:00:00', $validated['period_end'] . ' 23:59:59']);
            })->sum('quantity');

        $taxPercent = (float) Setting::getValue('admin_tax_percent', 12);
        $taxAmount = round($grossAmount * $taxPercent / 100, 2);
        $netAmount = $grossAmount - $taxAmount;

        StoreDeposit::create([
            'store_id' => $store->id,
            'admin_id' => auth()->id(),
            'gross_amount' => $grossAmount,
            'tax_percent' => $taxPercent,
            'tax_amount' => $taxAmount,
            'net_amount' => $netAmount,
            'period_start' => $validated['period_start'],
            'period_end' => $validated['period_end'],
            'items_sold' => $itemsSold,
            'notes' => $validated['notes'],
            'status' => 'confirmed',
            'confirmed_at' => now(),
        ]);

        return redirect()->route('admin.stores.finance', $store)->with('success',
            'Setoran berhasil dibuat. Gross: Rp ' . number_format($grossAmount, 0, ',', '.') .
            ' | Pajak ' . $taxPercent . '%: Rp ' . number_format($taxAmount, 0, ',', '.') .
            ' | Net: Rp ' . number_format($netAmount, 0, ',', '.')
        );
    }

    public function approveWithdrawal(WithdrawalRequest $withdrawal)
    {
        if ($withdrawal->status !== 'pending') {
            return redirect()->back()->with('error', 'Permintaan sudah diproses.');
        }

        $withdrawal->update([
            'status' => 'approved',
            'admin_id' => auth()->id(),
            'processed_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Penarikan Rp ' . number_format($withdrawal->amount, 0, ',', '.') . ' telah disetujui.');
    }

    public function rejectWithdrawal(Request $request, WithdrawalRequest $withdrawal)
    {
        if ($withdrawal->status !== 'pending') {
            return redirect()->back()->with('error', 'Permintaan sudah diproses.');
        }

        $request->validate(['admin_notes' => 'nullable|string|max:500']);

        $withdrawal->update([
            'status' => 'rejected',
            'admin_id' => auth()->id(),
            'admin_notes' => $request->admin_notes,
            'processed_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Penarikan ditolak.');
    }

    public function updateTaxRate(Request $request)
    {
        $request->validate([
            'tax_percent' => 'required|numeric|min:0|max:100',
        ]);

        Setting::setValue('admin_tax_percent', $request->tax_percent, 'Persentase Pajak/Layanan Admin (%)');

        return redirect()->back()->with('success', 'Tarif pajak berhasil diperbarui menjadi ' . $request->tax_percent . '%.');
    }
}
