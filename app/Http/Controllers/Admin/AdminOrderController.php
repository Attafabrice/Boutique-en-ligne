<?php
// app/Http/Controllers/Admin/AdminOrderController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user');
        
        // Filtre par statut
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filtre par paiement
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }
        
        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('id', 'LIKE', "%{$search}%")
                  ->orWhere('order_number', 'LIKE', "%{$search}%")
                  ->orWhereHas('user', function($user) use ($search) {
                      $user->where('name', 'LIKE', "%{$search}%");
                  });
            });
        }
        
        $orders = $query->orderBy('created_at', 'desc')->paginate(15);
        
        return view('admin.orders.index', compact('orders'));
    }
    
    public function show(Order $order)
    {
        $order->load('items.product', 'user');
        return view('admin.orders.show', compact('order'));
    }
    
    public function confirm(Order $order)
    {
        $order->update([
            'status' => 'validee',
            'confirmed_at' => now(),
        ]);
        
        return redirect()->back()->with('success', 'Commande confirmée avec succès !');
    }
    
    public function cancel(Order $order)
    {
        $order->update([
            'status' => 'annulee',
            'cancelled_at' => now(),
        ]);
        
        return redirect()->back()->with('success', 'Commande annulée avec succès !');
    }
    
    public function ship(Order $order)
    {
        $order->update([
            'status' => 'expediee',
            'shipped_at' => now(),
        ]);
        
        return redirect()->back()->with('success', 'Commande marquée comme expédiée !');
    }
    
    public function deliver(Order $order)
    {
        $order->update([
            'status' => 'livree',
            'delivered_at' => now(),
        ]);
        
        return redirect()->back()->with('success', 'Commande marquée comme livrée !');
    }
    
    public function markPaid(Order $order)
    {
        $order->update([
            'payment_status' => 'payee',
            'payment_date' => now(),
        ]);
        
        return redirect()->back()->with('success', 'Paiement confirmé !');
    }
    
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:en_attente,validee,expediee,livree,annulee',
        ]);
        
        $order->update([
            'status' => $request->status,
        ]);
        
        return redirect()->back()->with('success', 'Statut mis à jour avec succès !');
    }
}