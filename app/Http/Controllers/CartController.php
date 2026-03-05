<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        /** @var Cart $cart */
        $cart = $user->cart()->firstOrCreate();
        $cart->load(['items.product']);

        $total = $cart->items->sum(fn (CartItem $item) => $item->product ? ($item->product->price * $item->quantity) : 0);
        $hasIssues = $cart->items->contains(function (CartItem $item) {
            $product = $item->product;
            if (!$product || !$product->is_active) {
                return true;
            }

            return $item->quantity > $product->stock;
        });

        return view('cart.index', compact('cart', 'total', 'hasIssues'));
    }

    public function add(Request $request, Product $product)
    {
        if (!$product->is_active) {
            abort(404);
        }

        if ($product->stock <= 0) {
            return back()->with('error', 'Ce produit est en rupture de stock.');
        }

        $data = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $quantityToAdd = (int) ($data['quantity'] ?? 1);

        /** @var Cart $cart */
        $cart = auth()->user()->cart()->firstOrCreate();

        $item = $cart->items()->firstOrNew(['product_id' => $product->id]);
        $newQuantity = ($item->exists ? (int) $item->quantity : 0) + $quantityToAdd;

        if ($newQuantity > $product->stock) {
            return back()->with('error', "Stock insuffisant. Maximum disponible : {$product->stock}.");
        }

        $item->quantity = $newQuantity;
        $item->save();

        return redirect()->route('cart.index')->with('success', 'Produit ajouté au panier.');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        $this->ensureOwnsCartItem($cartItem);

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $product = $cartItem->product;
        if (!$product || !$product->is_active) {
            return back()->with('error', 'Ce produit n’est plus disponible.');
        }

        if ($data['quantity'] > $product->stock) {
            return back()->with('error', "Stock insuffisant. Maximum disponible : {$product->stock}.");
        }

        $cartItem->quantity = $data['quantity'];
        $cartItem->save();

        return back()->with('success', 'Quantité mise à jour.');
    }

    public function destroy(CartItem $cartItem)
    {
        $this->ensureOwnsCartItem($cartItem);

        $cartItem->delete();

        return back()->with('success', 'Article supprimé du panier.');
    }

    public function clear()
    {
        $cart = auth()->user()->cart;
        if ($cart) {
            $cart->items()->delete();
        }

        return back()->with('success', 'Panier vidé.');
    }

    private function ensureOwnsCartItem(CartItem $cartItem): void
    {
        $userCartId = auth()->user()?->cart?->id;

        if (!$userCartId || $cartItem->cart_id !== $userCartId) {
            abort(403);
        }
    }
}

