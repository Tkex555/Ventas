<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $orders = auth()->user()->orders()
            ->with('items.product')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load('items.product', 'payments', 'shippingAddress', 'billingAddress');
        return view('orders.show', compact('order'));
    }

    public function checkout()
    {
        $user = auth()->user();
        $cart = $user->getOrCreateCart();

        if ($cart->items()->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'El carrito está vacío');
        }

        $cart->load('items.product');
        $addresses = $user->addresses()->get();

        return view('orders.checkout', compact('cart', 'addresses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'shipping_address_id' => 'required|exists:addresses,id',
            'billing_address_id' => 'required|exists:addresses,id',
            'notes' => 'nullable|string|max:1000',
        ]);

        $user = auth()->user();
        $cart = $user->getOrCreateCart();

        if ($cart->items()->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'El carrito está vacío');
        }

        \DB::beginTransaction();

        try {
            // Crear la orden
            $order = Order::create([
                'user_id' => $user->id,
                'shipping_address_id' => $request->shipping_address_id,
                'billing_address_id' => $request->billing_address_id,
                'order_number' => 'ORD-' . date('Ymd') . '-' . time(),
                'subtotal' => 0,
                'tax' => 0,
                'shipping_cost' => 10, // Valor fijo para este ejemplo
                'discount' => 0,
                'total_amount' => 0,
                'notes' => $request->notes,
            ]);

            // Copiar items del carrito a la orden
            foreach ($cart->items as $item) {
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'subtotal' => $item->getSubtotal(),
                ]);
            }

            // Calcular totales
            $order->calculateTotals();

            // Crear pago pendiente
            Payment::create([
                'order_id' => $order->id,
                'amount' => $order->total_amount,
                'payment_method' => 'credit_card',
                'status' => 'pending',
            ]);

            // Vaciar carrito
            $cart->items()->delete();
            $cart->total_price = 0;
            $cart->save();

            \DB::commit();

            return redirect()->route('orders.show', $order)->with('success', 'Orden creada exitosamente');
        } catch (\Exception $e) {
            \DB::rollback();
            return redirect()->route('cart.index')->with('error', 'Error al crear la orden: ' . $e->getMessage());
        }
    }
}
