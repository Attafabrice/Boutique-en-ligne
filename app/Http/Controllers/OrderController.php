<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Page checkout (récap + adresses).
     */
    public function create()
    {
        $user = auth()->user();

        /** @var Cart $cart */
        $cart = $user->cart()->firstOrCreate();
        $cart->load(['items.product']);

        if ($cart->items->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide.');
        }

        $hasIssues = $cart->items->contains(function (CartItem $item) {
            $product = $item->product;
            if (!$product || !$product->is_active) {
                return true;
            }

            return $item->quantity > $product->stock;
        });

        if ($hasIssues) {
            return redirect()->route('cart.index')->with('error', 'Votre panier contient des articles indisponibles ou des quantités supérieures au stock.');
        }

        $total = $cart->items->sum(fn (CartItem $item) => $item->product ? ($item->product->price * $item->quantity) : 0);

        return view('orders.checkout', compact('cart', 'total'));
    }

    /**
     * Crée la commande à partir du panier.
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        $cart = $user->cart;

        if (!$cart) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide.');
        }

        $cart->load(['items.product']);

        if ($cart->items->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide.');
        }

        $data = $request->validate([
            'shipping_address' => ['required', 'string', 'max:255'],
            'billing_address' => ['nullable', 'string', 'max:255'],
            'payment_method' => ['required', 'string', 'in:wave,mtn,orange,card'],
        ]);

        $order = null;

        try {
            DB::transaction(function () use ($user, $cart, $data, &$order) {
            $cart->load(['items']);

            $productIds = $cart->items->pluck('product_id')->unique()->values();

            // Lock des produits pour éviter les surventes.
            $products = Product::query()
                ->whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Vérifier disponibilité + stock
            foreach ($cart->items as $item) {
                $product = $products->get($item->product_id);

                if (!$product || !$product->is_active) {
                    throw new \RuntimeException('Un produit de votre panier n’est plus disponible.');
                }

                if ($item->quantity > $product->stock) {
                    throw new \RuntimeException("Stock insuffisant pour \"{$product->name}\".");
                }
            }

            // Calcul du total
            $total = $cart->items->sum(function (CartItem $item) use ($products) {
                $product = $products->get($item->product_id);
                return ($product?->price ?? 0) * $item->quantity;
            });

            // Création de la commande
            $order = Order::create([
                'user_id' => $user->id,
                'total_amount' => $total,
                'status' => Order::STATUS_EN_ATTENTE,
                'shipping_address' => $data['shipping_address'],
                'billing_address' => $data['billing_address'] ?: $data['shipping_address'],
                'payment_method' => $data['payment_method'],
                // Pour l’instant on simule un paiement réussi.
                'payment_status' => Order::PAYMENT_STATUS_PAID,
            ]);

            // Enregistrement des produits commandés + déduction stock
            foreach ($cart->items as $item) {
                $product = $products->get($item->product_id);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'unit_price' => $product->price,
                ]);

                $product->decrement('stock', $item->quantity);
            }

            // Vider le panier
            $cart->items()->delete();
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        if (!$order) {
            return redirect()->route('cart.index')->with('error', 'Impossible de créer la commande.');
        }

        return redirect()
            ->route('orders.success', $order)
            ->with('success', 'Commande créée avec succès.');
    }

    /**
     * Page de confirmation.
     */
    public function success(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        return view('orders.success', compact('order'));
    }

    /**
     * Annulation côté client (uniquement si en_attente) + restauration du stock.
     */
    public function cancel(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        try {
            DB::transaction(function () use ($order) {
                $order->refresh();

                /** @var Order $lockedOrder */
                $lockedOrder = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

                if ($lockedOrder->status !== Order::STATUS_EN_ATTENTE) {
                    throw new \RuntimeException('Cette commande ne peut plus être annulée.');
                }

                $lockedOrder->load('items');
                $productIds = $lockedOrder->items->pluck('product_id')->unique()->values();

                $products = Product::query()
                    ->whereIn('id', $productIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($lockedOrder->items as $item) {
                    $product = $products->get($item->product_id);
                    if ($product) {
                        $product->increment('stock', $item->quantity);
                    }
                }

                $lockedOrder->status = Order::STATUS_ANNULEE;
                $lockedOrder->save();
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Commande annulée. Le stock a été restauré.');
    }

    /**
     * Liste des commandes de l'utilisateur.
     */
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load('items.product');

        return view('orders.show', compact('order'));
    }

}
