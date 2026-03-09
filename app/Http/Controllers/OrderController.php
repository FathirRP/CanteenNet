<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with(['items.menu', 'payment'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $order->load(['items.menu.store', 'payment', 'user']);

        return view('orders.show', compact('order'));
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong!');
        }

        $cartItems = [];
        $total = 0;

        foreach ($cart as $id => $item) {
            $menu = Menu::find($id);
            if ($menu && $menu->is_available) {
                $subtotal = $menu->price * $item['quantity'];
                $cartItems[] = [
                    'menu' => $menu,
                    'quantity' => $item['quantity'],
                    'subtotal' => $subtotal,
                ];
                $total += $subtotal;
            }
        }

        $userBalance = auth()->user()->balance;

        return view('orders.checkout', compact('cartItems', 'total', 'userBalance'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'notes' => 'nullable|string|max:500',
            'payment_method' => 'required|in:cash,saldo',
            'class_name' => 'required|string|max:50',
            'pickup_time' => 'required|in:istirahat_1,istirahat_2',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong!');
        }

        // Calculate total first to validate saldo
        $totalAmount = 0;
        foreach ($cart as $id => $item) {
            $menu = Menu::find($id);
            if ($menu && $menu->is_available) {
                $totalAmount += $menu->price * $item['quantity'];
            }
        }

        // If paying with saldo, check balance
        if ($request->payment_method === 'saldo') {
            if (!auth()->user()->hasBalance($totalAmount)) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Saldo tidak mencukupi! Saldo Anda: Rp ' . number_format(auth()->user()->balance, 0, ',', '.') . ', Total: Rp ' . number_format($totalAmount, 0, ',', '.'));
            }
        }

        $pickupLabel = $request->pickup_time === 'istirahat_1' ? 'Istirahat 1' : 'Istirahat 2';

        DB::beginTransaction();
        try {
            $order = Order::create([
                'user_id' => auth()->id(),
                'order_number' => Order::generateOrderNumber(),
                'status' => 'pending',
                'payment_status' => $request->payment_method === 'saldo' ? 'paid' : 'unpaid',
                'notes' => $request->notes,
                'total_amount' => 0,
                'class_name' => $request->class_name,
                'pickup_time' => $pickupLabel,
                'pickup_token' => Order::generatePickupToken(),
            ]);

            $calculatedTotal = 0;

            foreach ($cart as $id => $item) {
                $menu = Menu::find($id);
                if ($menu && $menu->is_available) {
                    $subtotal = $menu->price * $item['quantity'];
                    OrderItem::create([
                        'order_id' => $order->id,
                        'menu_id' => $menu->id,
                        'quantity' => $item['quantity'],
                        'price' => $menu->price,
                        'subtotal' => $subtotal,
                    ]);
                    $calculatedTotal += $subtotal;
                }
            }

            $order->update(['total_amount' => $calculatedTotal]);

            // Create payment record
            $paymentStatus = $request->payment_method === 'saldo' ? 'confirmed' : 'pending';
            $order->payment()->create([
                'amount' => $calculatedTotal,
                'payment_method' => $request->payment_method,
                'status' => $paymentStatus,
            ]);

            // Deduct balance if paying with saldo
            if ($request->payment_method === 'saldo') {
                auth()->user()->deductBalance($calculatedTotal);
            }

            DB::commit();

            session()->forget('cart');

            return redirect()->route('orders.show', $order)
                ->with('success', 'Pesanan berhasil dibuat! Nomor pesanan: ' . $order->order_number);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat membuat pesanan. Silakan coba lagi.');
        }
    }

    public function cancel(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->status !== 'pending') {
            return redirect()->back()->with('error', 'Pesanan tidak dapat dibatalkan.');
        }

        DB::beginTransaction();
        try {
            $order->update(['status' => 'cancelled']);
            $order->items()->update(['status' => 'cancelled']);

            // Refund saldo if paid with saldo
            if ($order->payment && $order->payment->payment_method === 'saldo' && $order->payment_status === 'paid') {
                auth()->user()->addBalance($order->total_amount);
                $order->update(['payment_status' => 'unpaid']);
                $order->payment->update(['status' => 'failed']);
            }

            DB::commit();

            return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dibatalkan.' . ($order->payment && $order->payment->payment_method === 'saldo' ? ' Saldo telah dikembalikan.' : ''));
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal membatalkan pesanan.');
        }
    }
}
