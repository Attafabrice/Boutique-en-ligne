<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    /**
     * Colonnes modifiables en masse.
     */
    protected $fillable = [
        'cart_id',
        'product_id',
        'quantity',
    ];

    /**
     * Une ligne de panier appartient à un panier.
     */
    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    /**
     * Une ligne de panier est liée à un produit.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}

