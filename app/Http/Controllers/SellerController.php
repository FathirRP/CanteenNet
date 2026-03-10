<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Setting;
use App\Models\StoreDeposit;
use App\Models\WithdrawalRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SellerController extends Controller
{
    // ─── Dashboard ───
    public function dashboard()
    {
        $store = auth()->user()->store;

        $storeMenuIds = Menu::where('store_id', $store->id)->pluck('id');

        $stats = [
            'total_products' => Menu::where('store_id', $store->id)->count(),
            'available_products' => Menu::where('store_id', $store->id)->where('is_available', true)->count(),
            'total_orders' => Order::whereHas('items', fn($q) => $q->whereIn('menu_id', $storeMenuIds))->count(),
            'pending_orders' => Order::where('status', 'pending')
                ->whereHas('items', fn($q) => $q->whereIn('menu_id', $storeMenuIds))->count(),
            'total_revenue' => OrderItem::whereIn('menu_id', $storeMenuIds)
                ->whereHas('order', fn($q) => $q->where('payment_status', 'paid'))->sum('subtotal'),
            'today_orders' => Order::whereDate('created_at', today())
                ->whereHas('items', fn($q) => $q->whereIn('menu_id', $storeMenuIds))->count(),
        ];

        $recentOrders = Order::whereHas('items', fn($q) => $q->whereIn('menu_id', $storeMenuIds))
            ->with(['user', 'payment', 'items.menu'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('seller.dashboard', compact('store', 'stats', 'recentOrders'));
    }

    // ─── Product Management ───
    public function products()
    {
        $store = auth()->user()->store;
        $menus = Menu::where('store_id', $store->id)->with('category')->orderBy('name')->get();
        return view('seller.products.index', compact('menus', 'store'));
    }

    public function createProduct()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('seller.products.form', compact('categories'));
    }

    public function storeProduct(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'image_url' => 'nullable|url|max:2000',
            'image_paste' => 'nullable|string',
            'image_source' => 'nullable|string|in:file,url,paste',
            'is_available' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_available'] = $request->boolean('is_available');
        $validated['store_id'] = auth()->user()->store_id;
        unset($validated['image_url'], $validated['image_paste'], $validated['image_source']);

        $validated['image'] = $this->resolveImage($request);

        Menu::create($validated);

        return redirect()->route('seller.products')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function editProduct(Menu $menu)
    {
        if ($menu->store_id !== auth()->user()->store_id) {
            abort(403);
        }
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('seller.products.form', compact('menu', 'categories'));
    }

    public function updateProduct(Request $request, Menu $menu)
    {
        if ($menu->store_id !== auth()->user()->store_id) {
            abort(403);
        }

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'image_url' => 'nullable|url|max:2000',
            'image_paste' => 'nullable|string',
            'image_source' => 'nullable|string|in:file,url,paste',
            'is_available' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_available'] = $request->boolean('is_available');
        unset($validated['image_url'], $validated['image_paste'], $validated['image_source']);

        $newImage = $this->resolveImage($request);
        if ($newImage !== null) {
            $validated['image'] = $newImage;
        }

        $menu->update($validated);

        return redirect()->route('seller.products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function deleteProduct(Menu $menu)
    {
        if ($menu->store_id !== auth()->user()->store_id) {
            abort(403);
        }
        $menu->delete();
        return redirect()->route('seller.products')->with('success', 'Produk berhasil dihapus.');
    }

    public function uploadProductImage(Request $request)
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

    // ─── Orders ───
    public function orders(Request $request)
    {
        $store = auth()->user()->store;
        $storeMenuIds = Menu::where('store_id', $store->id)->pluck('id');

        $query = Order::whereHas('items', fn($q) => $q->whereIn('menu_id', $storeMenuIds))
            ->with(['user', 'payment', 'items.menu']);

        if ($request->filled('status')) {
            // Filter by item-level status for this store's items
            $status = $request->status;
            $query->whereHas('items', fn($q) => $q->whereIn('menu_id', $storeMenuIds)->where('status', $status));
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(15);

        // Attach the store-level status for display in the list
        $orders->getCollection()->transform(function ($order) use ($storeMenuIds) {
            $order->store_item_status = $this->getStoreItemStatus($order, $storeMenuIds);
            return $order;
        });

        return view('seller.orders.index', compact('orders', 'store'));
    }

    public function showOrder(Order $order)
    {
        $store = auth()->user()->store;
        $storeMenuIds = Menu::where('store_id', $store->id)->pluck('id');

        // Check the order has items from this store
        $hasStoreItems = $order->items()->whereIn('menu_id', $storeMenuIds)->exists();
        if (!$hasStoreItems) {
            abort(403);
        }

        $order->load(['user', 'items.menu', 'payment']);

        // Filter items to only show this store's items
        $storeItems = $order->items->filter(fn($item) => in_array($item->menu_id, $storeMenuIds->toArray()));
        $storeSubtotal = $storeItems->sum('subtotal');

        // Determine the combined status for this store's items
        $storeStatus = $this->getStoreItemStatus($order, $storeMenuIds);

        return view('seller.orders.show', compact('order', 'storeItems', 'storeSubtotal', 'store', 'storeStatus'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $store = auth()->user()->store;
        $storeMenuIds = Menu::where('store_id', $store->id)->pluck('id');

        $hasStoreItems = $order->items()->whereIn('menu_id', $storeMenuIds)->exists();
        if (!$hasStoreItems) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
            }
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:confirmed,preparing,ready,completed',
        ]);

        // Update only this store's items, not the whole order
        $order->items()
            ->whereIn('menu_id', $storeMenuIds)
            ->where('status', '!=', 'cancelled')
            ->update(['status' => $request->status]);

        // Sync overall order status from all items
        $order->syncStatusFromItems();

        if ($request->expectsJson()) {
            $newStatus = $this->getStoreItemStatus($order->fresh(['items.menu']), $storeMenuIds);
            $labels = ['pending'=>'Menunggu','confirmed'=>'Dikonfirmasi','preparing'=>'Diproses','ready'=>'Siap','completed'=>'Selesai','cancelled'=>'Dibatalkan'];
            $colors = ['pending'=>'warning','confirmed'=>'info','preparing'=>'primary','ready'=>'success','completed'=>'success','cancelled'=>'danger'];
            return response()->json([
                'success' => true,
                'status' => $newStatus,
                'label' => $labels[$newStatus] ?? $newStatus,
                'color' => $colors[$newStatus] ?? 'secondary',
            ]);
        }

        return redirect()->back()->with('success', 'Status item toko Anda berhasil diperbarui.');
    }

    public function updatePaymentStatus(Request $request, Order $order)
    {
        $store = auth()->user()->store;
        $storeMenuIds = Menu::where('store_id', $store->id)->pluck('id');

        $hasStoreItems = $order->items()->whereIn('menu_id', $storeMenuIds)->exists();
        if (!$hasStoreItems) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $request->validate([
            'payment_status' => 'required|in:paid,unpaid',
        ]);

        $order->update(['payment_status' => $request->payment_status]);

        return response()->json([
            'success' => true,
            'payment_status' => $order->payment_status,
            'label' => $order->payment_status === 'paid' ? 'Lunas' : 'Belum',
            'color' => $order->payment_status === 'paid' ? 'success' : 'warning',
        ]);
    }

    /**
     * Get the combined status for a store's items within an order.
     * Returns the "lowest" (least progressed) status among this store's active items.
     */
    private function getStoreItemStatus(Order $order, $storeMenuIds): string
    {
        $priority = ['pending' => 0, 'confirmed' => 1, 'preparing' => 2, 'ready' => 3, 'completed' => 4, 'cancelled' => 5];
        $items = $order->items->filter(fn($i) => in_array($i->menu_id, $storeMenuIds->toArray()));
        $active = $items->where('status', '!=', 'cancelled');
        if ($active->isEmpty()) return 'cancelled';
        return $active->sortBy(fn($i) => $priority[$i->status] ?? 0)->first()->status;
    }

    // ─── Pickup Verification ───
    public function pickupLookup(Request $request)
    {
        $request->validate([
            'pickup_token' => 'required|string|size:4',
        ]);

        $store = auth()->user()->store;
        $storeMenuIds = Menu::where('store_id', $store->id)->pluck('id');

        $order = Order::where('pickup_token', $request->pickup_token)
            ->whereNotIn('status', ['cancelled'])
            ->whereHas('items', fn($q) => $q->whereIn('menu_id', $storeMenuIds))
            ->with(['user', 'items.menu'])
            ->first();

        if (!$order) {
            return response()->json(['found' => false, 'message' => 'Pesanan tidak ditemukan dengan kode tersebut.']);
        }

        // Get only this store's items
        $storeItems = $order->items->filter(fn($i) => in_array($i->menu_id, $storeMenuIds->toArray()));
        $storeStatus = $this->getStoreItemStatus($order, $storeMenuIds);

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
                'store_status' => $storeStatus,
                'store_status_label' => $statusLabels[$storeStatus] ?? $storeStatus,
                'already_picked_up' => $storeStatus === 'completed',
            ],
            'items' => $storeItems->map(fn($item) => [
                'name' => $item->menu->name ?? 'Menu dihapus',
                'image_url' => $item->menu && $item->menu->image ? $item->menu->image_url : null,
                'quantity' => $item->quantity,
                'price' => $item->price,
                'subtotal' => $item->subtotal,
                'status' => $item->status,
                'status_label' => $statusLabels[$item->status] ?? $item->status,
            ])->values(),
            'store_subtotal' => $storeItems->sum('subtotal'),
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

        $store = auth()->user()->store;
        $storeMenuIds = Menu::where('store_id', $store->id)->pluck('id');

        $hasStoreItems = $order->items()->whereIn('menu_id', $storeMenuIds)->exists();
        if (!$hasStoreItems) {
            return response()->json(['success' => false, 'message' => 'Pesanan tidak mengandung produk toko Anda.'], 403);
        }

        // Check that store's items are not already completed
        $storeStatus = $this->getStoreItemStatus($order, $storeMenuIds);
        if ($storeStatus === 'completed') {
            return response()->json(['success' => false, 'message' => 'Produk toko Anda sudah dikonfirmasi sebelumnya.'], 422);
        }

        if ($storeStatus === 'cancelled') {
            return response()->json(['success' => false, 'message' => 'Pesanan sudah dibatalkan.'], 422);
        }

        // Mark this store's items as completed
        $order->items()
            ->whereIn('menu_id', $storeMenuIds)
            ->where('status', '!=', 'cancelled')
            ->update(['status' => 'completed']);

        // Sync overall order status
        $order->syncStatusFromItems();

        return response()->json(['success' => true, 'message' => 'Pengambilan berhasil dikonfirmasi!']);
    }

    // ─── Sales Reports ───
    public function reports(Request $request)
    {
        $store = auth()->user()->store;
        $storeMenuIds = Menu::where('store_id', $store->id)->pluck('id');

        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        $orderItems = OrderItem::whereIn('menu_id', $storeMenuIds)
            ->whereHas('order', function ($q) use ($startDate, $endDate) {
                $q->where('payment_status', 'paid')
                    ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            })
            ->get();

        $totalRevenue = $orderItems->sum('subtotal');
        $totalItemsSold = $orderItems->sum('quantity');
        $totalOrders = Order::whereHas('items', fn($q) => $q->whereIn('menu_id', $storeMenuIds))
            ->where('payment_status', 'paid')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->count();

        $topMenus = DB::table('order_items')
            ->join('menus', 'order_items.menu_id', '=', 'menus.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.payment_status', 'paid')
            ->whereIn('order_items.menu_id', $storeMenuIds)
            ->whereBetween('orders.created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->select('menus.name', DB::raw('SUM(order_items.quantity) as total_qty'), DB::raw('SUM(order_items.subtotal) as total_sales'))
            ->groupBy('menus.id', 'menus.name')
            ->orderByDesc('total_qty')
            ->limit(10)
            ->get();

        return view('seller.reports', compact('store', 'startDate', 'endDate', 'totalRevenue', 'totalItemsSold', 'totalOrders', 'topMenus'));
    }

    // ─── Finance ───
    public function finance(Request $request)
    {
        $store = auth()->user()->store;
        $storeMenuIds = Menu::where('store_id', $store->id)->pluck('id');

        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        // Period revenue (for date-filtered stats)
        $periodRevenue = OrderItem::whereIn('menu_id', $storeMenuIds)
            ->whereHas('order', function ($q) use ($startDate, $endDate) {
                $q->where('payment_status', 'paid')
                    ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            })->sum('subtotal');

        $dailyRevenue = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereIn('order_items.menu_id', $storeMenuIds)
            ->where('orders.payment_status', 'paid')
            ->whereBetween('orders.created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->select(DB::raw('DATE(orders.created_at) as date'), DB::raw('SUM(order_items.subtotal) as revenue'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $totalPaidOrders = Order::whereHas('items', fn($q) => $q->whereIn('menu_id', $storeMenuIds))
            ->where('payment_status', 'paid')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->count();

        $totalUnpaidOrders = Order::whereHas('items', fn($q) => $q->whereIn('menu_id', $storeMenuIds))
            ->where('payment_status', 'unpaid')
            ->whereNotIn('status', ['cancelled'])
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->count();

        // ── Balance calculation from completed paid order items ──
        $taxPercent = (float) Setting::getValue('admin_tax_percent', 12);

        // Gross revenue = total from completed items on paid orders (all time)
        $grossRevenue = OrderItem::whereIn('menu_id', $storeMenuIds)
            ->where('status', 'completed')
            ->whereHas('order', fn($q) => $q->where('payment_status', 'paid'))
            ->sum('subtotal');

        $taxAmount = round($grossRevenue * $taxPercent / 100);
        $netRevenue = $grossRevenue - $taxAmount;

        // Withdrawals
        $totalApprovedWithdrawals = WithdrawalRequest::where('store_id', $store->id)->where('status', 'approved')->sum('amount');
        $totalPendingWithdrawals = WithdrawalRequest::where('store_id', $store->id)->where('status', 'pending')->sum('amount');
        $availableBalance = $netRevenue - $totalApprovedWithdrawals - $totalPendingWithdrawals;

        // Deposits (keep as audit trail)
        $deposits = StoreDeposit::where('store_id', $store->id)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        // Withdrawals history
        $withdrawals = WithdrawalRequest::where('store_id', $store->id)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        return view('seller.finance', compact(
            'store', 'startDate', 'endDate', 'periodRevenue',
            'dailyRevenue', 'totalPaidOrders', 'totalUnpaidOrders',
            'taxPercent', 'grossRevenue', 'taxAmount', 'netRevenue',
            'availableBalance', 'totalApprovedWithdrawals', 'totalPendingWithdrawals',
            'deposits', 'withdrawals'
        ));
    }

    public function requestWithdrawal(Request $request)
    {
        $store = auth()->user()->store;

        $validated = $request->validate([
            'amount' => 'required|numeric|min:1000',
            'method' => 'required|in:cash,transfer,qris',
            'account_name' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:100',
            'bank_name' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:500',
        ]);

        // Calculate available balance from completed paid items
        $storeMenuIds = Menu::where('store_id', $store->id)->pluck('id');
        $taxPercent = (float) Setting::getValue('admin_tax_percent', 12);

        $grossRevenue = OrderItem::whereIn('menu_id', $storeMenuIds)
            ->where('status', 'completed')
            ->whereHas('order', fn($q) => $q->where('payment_status', 'paid'))
            ->sum('subtotal');

        $netRevenue = $grossRevenue - round($grossRevenue * $taxPercent / 100);
        $totalApprovedWithdrawals = WithdrawalRequest::where('store_id', $store->id)->where('status', 'approved')->sum('amount');
        $totalPendingWithdrawals = WithdrawalRequest::where('store_id', $store->id)->where('status', 'pending')->sum('amount');
        $availableBalance = $netRevenue - $totalApprovedWithdrawals - $totalPendingWithdrawals;

        if ($validated['amount'] > $availableBalance) {
            return redirect()->back()->with('error', 'Saldo tidak mencukupi. Saldo tersedia: Rp ' . number_format($availableBalance, 0, ',', '.'));
        }

        WithdrawalRequest::create([
            'store_id' => $store->id,
            'user_id' => auth()->id(),
            'amount' => $validated['amount'],
            'method' => $validated['method'],
            'account_name' => $validated['account_name'],
            'account_number' => $validated['account_number'],
            'bank_name' => $validated['bank_name'],
            'notes' => $validated['notes'],
            'status' => 'pending',
        ]);

        return redirect()->route('seller.finance')->with('success', 'Permintaan penarikan Rp ' . number_format($validated['amount'], 0, ',', '.') . ' berhasil diajukan.');
    }

    // ─── Store Profile ───
    public function profile()
    {
        $store = auth()->user()->store;
        $totalProducts = Menu::where('store_id', $store->id)->count();
        $totalSellers = $store->sellers()->count();

        return view('seller.profile', compact('store', 'totalProducts', 'totalSellers'));
    }

    public function updateProfile(Request $request)
    {
        $store = auth()->user()->store;

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'location' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'image_url' => 'nullable|url|max:2000',
            'image_paste' => 'nullable|string',
            'image_source' => 'nullable|string|in:file,url,paste',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        unset($validated['image_url'], $validated['image_paste'], $validated['image_source']);

        $newImage = $this->resolveImage($request, 'stores');
        if ($newImage !== null) {
            $validated['image'] = $newImage;
        }

        $store->update($validated);

        return redirect()->route('seller.profile')->with('success', 'Profil toko berhasil diperbarui.');
    }

    private function resolveImage(Request $request, string $folder = 'menus'): ?string
    {
        $source = $request->input('image_source');

        if ($source === 'file' && $request->hasFile('image')) {
            return $request->file('image')->store($folder, 'public');
        }

        if ($source === 'url' && $request->filled('image_url')) {
            return $this->resolveImageUrl($request->image_url);
        }

        if ($source === 'paste' && $request->filled('image_paste')) {
            return $this->saveBase64Image($request->image_paste, $folder);
        }

        // Fallback for backwards compatibility
        if ($request->hasFile('image')) {
            return $request->file('image')->store($folder, 'public');
        }
        if ($request->filled('image_url')) {
            return $this->resolveImageUrl($request->image_url);
        }

        return null;
    }

    private function resolveImageUrl(string $url): string
    {
        $storageBase = asset('storage/');
        if (str_starts_with($url, $storageBase)) {
            return str_replace($storageBase, '', $url);
        }
        return $url;
    }

    private function saveBase64Image(string $data, string $folder = 'menus'): string
    {
        if (!preg_match('/^data:image\/(jpeg|png|gif|webp);base64,/', $data, $matches)) {
            throw new \InvalidArgumentException('Format gambar tidak valid.');
        }

        $extension = $matches[1] === 'jpeg' ? 'jpg' : $matches[1];
        $imageData = base64_decode(preg_replace('/^data:image\/\w+;base64,/', '', $data));

        if ($imageData === false || strlen($imageData) > 4 * 1024 * 1024) {
            throw new \InvalidArgumentException('Gambar terlalu besar atau tidak valid.');
        }

        $filename = $folder . '/' . Str::random(40) . '.' . $extension;
        \Illuminate\Support\Facades\Storage::disk('public')->put($filename, $imageData);

        return $filename;
    }
}
