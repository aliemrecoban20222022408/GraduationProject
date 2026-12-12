<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cartItems = Cart::query()
            ->with('product')
            ->where('user_id', Auth::id())
            ->orderBy('id')
            ->get();

        return view('home.cartshow', [
            'cartItems' => $cartItems,
        ]);
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $quantity = $validated['quantity'] ?? 1;

        if ($product->stock < $quantity) {
            return back()->with('error', 'Not enough stock available.');
        }

        $cart = Cart::query()
            ->where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($cart) {
            $newQuantity = $cart->quantity + $quantity;

            if ($product->stock < $newQuantity) {
                return back()->with('error', 'Not enough stock available.');
            }

            $cart->update([
                'quantity' => $newQuantity,
                'price' => $product->price,
            ]);
        } else {
            Cart::query()->create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price' => $product->price,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Product added to cart.');
    }

    public function update(Request $request, Cart $cart): RedirectResponse
    {
        abort_unless((int) $cart->user_id === (int) Auth::id(), 403);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart->loadMissing('product');

        if (! $cart->product || $cart->product->stock < $validated['quantity']) {
            return back()->with('error', 'Not enough stock available.');
        }

        $cart->update([
            'quantity' => $validated['quantity'],
        ]);

        return back()->with('success', 'Cart updated.');
    }

    public function remove(Cart $cart): RedirectResponse
    {
        abort_unless((int) $cart->user_id === (int) Auth::id(), 403);

        $cart->delete();

        return back()->with('success', 'Product removed from cart.');
    }
}
