<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    use HasFactory;

    /**
     * Colonnes modifiables en masse.
     */
    protected $fillable = [
        'product_id',
        'image_path',
        'order',
    ];

    /**
     * Une image appartient à un produit.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
