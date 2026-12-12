<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CreditCard;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class OrderController extends Controller
{
    public function checkout(): View|RedirectResponse
    {
        $cartItems = Cart::query()
            ->with('product')
            ->where('user_id', Auth::id())
            ->orderBy('id')
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        $subtotal = $cartItems->sum(fn (Cart $item): float => (float) $item->price * $item->quantity);

        return view('home.checkoutview', [
            'user' => Auth::user(),
            'cartItems' => $cartItems,
            'subtotal' => $subtotal,
            'shippingPrice' => 0,
            'total' => $subtotal,
        ]);
    }

    public function placeOrder(Request $request): RedirectResponse
    {
        $validated = $this->validateCheckout($request);

        $cartItems = $this->cartItemsForUser();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        if ($validated['payment_method'] === 'Bank Transfer') {
            $request->session()->put('pending_checkout', $validated);

            return redirect()->route('checkout.card');
        }

        try {
            DB::transaction(function () use ($validated, $cartItems): void {
                $this->createOrderFromCheckout($validated, $cartItems);
            });
        } catch (RuntimeException $exception) {
            return back()->with('error', $exception->getMessage())->withInput();
        }

        return redirect()->route('homepage')
            ->with('success', 'Your order has been placed successfully.');
    }

    public function cardForm(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has('pending_checkout')) {
            return redirect()->route('checkout.show')
                ->with('error', 'Please complete checkout and choose Bank Transfer first.');
        }

        $cartItems = $this->cartItemsForUser();

        if ($cartItems->isEmpty()) {
            $request->session()->forget('pending_checkout');

            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        return view('home.creditcard', [
            'checkout' => $request->session()->get('pending_checkout'),
        ]);
    }

    public function placeOrderWithCard(Request $request): RedirectResponse
    {
        $checkout = $request->session()->get('pending_checkout');

        if (! is_array($checkout) || ($checkout['payment_method'] ?? null) !== 'Bank Transfer') {
            return redirect()->route('checkout.show')
                ->with('error', 'Please complete checkout and choose Bank Transfer first.');
        }

        $request->merge([
            'card_number' => preg_replace('/\D+/', '', (string) $request->input('card_number')),
            'cvv' => preg_replace('/\D+/', '', (string) $request->input('cvv')),
            'expiration_date' => preg_replace('/\s+/', '', (string) $request->input('expiration_date')),
        ]);

        $card = $request->validate([
            'card_number' => ['required', 'string', 'regex:/^[0-9]{13,19}$/'],
            'card_holder_name' => ['required', 'string', 'max:255'],
            'expiration_date' => ['required', 'string', 'regex:/^(0[1-9]|1[0-2])\/\d{2}$/'],
            'cvv' => ['required', 'string', 'regex:/^[0-9]{3,4}$/'],
        ]);

        $cartItems = $this->cartItemsForUser();

        if ($cartItems->isEmpty()) {
            $request->session()->forget('pending_checkout');

            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        try {
            DB::transaction(function () use ($checkout, $card, $cartItems): void {
                $order = $this->createOrderFromCheckout($checkout, $cartItems);

                CreditCard::query()->create([
                    'user_id' => Auth::id(),
                    'order_id' => $order->id,
                    'card_number' => $card['card_number'],
                    'card_holder_name' => $card['card_holder_name'],
                    'expiration_date' => $card['expiration_date'],
                    'cvv' => $card['cvv'],
                ]);
            });
        } catch (RuntimeException $exception) {
            return back()->with('error', $exception->getMessage())->withInput();
        }

        $request->session()->forget('pending_checkout');

        return redirect()->route('homepage')
            ->with('success', 'Your order has been placed successfully.');
    }

    /**
     * @return array{name: string, email: string, phone: ?string, address: string, city: ?string, country: ?string, zip_code: ?string, shipping_method: string, payment_method: string}
     */
    private function validateCheckout(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['required', 'string'],
            'city' => ['nullable', 'string', 'max:255'],
            'country' => ['nullable', 'string', 'max:255'],
            'zip_code' => ['nullable', 'string', 'max:50'],
            'shipping_method' => ['required', 'string', 'in:Free Shipping,Standard Shipping'],
            'payment_method' => ['required', 'string', Rule::in(Order::PAYMENT_METHODS)],
        ]);
    }

    /**
     * @return Collection<int, Cart>
     */
    private function cartItemsForUser()
    {
        return Cart::query()
            ->with('product')
            ->where('user_id', Auth::id())
            ->orderBy('id')
            ->get();
    }

    /**
     * @param  array{name: string, email: string, phone: ?string, address: string, city: ?string, country: ?string, zip_code: ?string, shipping_method: string, payment_method: string}  $validated
     * @param  Collection<int, Cart>  $cartItems
     */
    private function createOrderFromCheckout(array $validated, $cartItems): Order
    {
        $subtotal = $cartItems->sum(fn (Cart $item): float => (float) $item->price * $item->quantity);
        $shippingPrice = $validated['shipping_method'] === 'Standard Shipping' ? 4 : 0;
        $total = $subtotal + $shippingPrice;

        $order = Order::query()->create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'],
            'city' => $validated['city'] ?? null,
            'country' => $validated['country'] ?? null,
            'zip_code' => $validated['zip_code'] ?? null,
            'subtotal' => $subtotal,
            'shipping_price' => $shippingPrice,
            'total' => $total,
            'shipping_method' => $validated['shipping_method'],
            'payment_method' => $validated['payment_method'],
            'status' => 'New',
        ]);

        foreach ($cartItems as $item) {
            $product = $item->product;

            if ($product === null || $product->stock < $item->quantity) {
                throw new RuntimeException(($product?->title ?? 'A product').' does not have enough stock.');
            }

            OrderItem::query()->create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'product_title' => $product->title,
                'price' => $item->price,
                'quantity' => $item->quantity,
                'total' => (float) $item->price * $item->quantity,
            ]);

            $product->decrement('stock', $item->quantity);
        }

        Cart::query()->where('user_id', Auth::id())->delete();

        return $order;
    }
}
