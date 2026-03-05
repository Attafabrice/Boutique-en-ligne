<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Affiche le tableau de bord administrateur.
     */
    public function index()
    {
        // Quelques statistiques simples pour commencer
        $totalUsers = User::count();
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'en_attente')->count();

        $topProducts = Product::query()
            ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
            ->select([
                'products.*',
                DB::raw('COALESCE(SUM(order_items.quantity), 0) as sold_qty'),
                DB::raw('COALESCE(SUM(order_items.quantity * order_items.unit_price), 0) as revenue'),
            ])
            ->groupBy('products.id')
            ->orderByDesc('sold_qty')
            ->limit(6)
            ->get();

        $recentOrders = Order::query()
            ->with('user')
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalProducts',
            'totalOrders',
            'pendingOrders',
            'topProducts',
            'recentOrders'
        ));
    }
}

