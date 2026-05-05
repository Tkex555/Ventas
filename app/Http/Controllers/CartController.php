<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $cart = auth()->user()->getOrCreateCart();
        $cart->load('items.product');
        return view('cart.index', compact('cart'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);
        $cart = auth()->user()->getOrCreateCart();

        $cartItem = CartItem::firstOrCreate(
            [
                'cart_id' => $cart->id,
                'product_id' => $request->product_id,
            ],
            [
                'unit_price' => $product->price,
                'quantity' => 0,
            ]
        );

        $cartItem->quantity += $request->quantity;
        $cartItem->save();

        $cart->calculateTotal();

        return redirect()->route('cart.index')->with('success', 'Producto agregado al carrito');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        $request->validate([
            'quantity' => 'required|integer|min:0',
        ]);

        if ($request->quantity == 0) {
            $cartItem->delete();
        } else {
            $cartItem->update(['quantity' => $request->quantity]);
        }

        $cartItem->cart->calculateTotal();

        return redirect()->route('cart.index')->with('success', 'Carrito actualizado');
    }

    public function remove(CartItem $cartItem)
    {
        $cart = $cartItem->cart;
        $cartItem->delete();
        $cart->calculateTotal();

        return redirect()->route('cart.index')->with('success', 'Producto eliminado del carrito');
    }

    public function clear()
    {
        $cart = auth()->user()->getOrCreateCart();
        $cart->items()->delete();
        $cart->total_price = 0;
        $cart->save();

        return redirect()->route('cart.index')->with('success', 'Carrito vaciado');
    }
}
