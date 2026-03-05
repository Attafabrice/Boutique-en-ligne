<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    /**
     * Colonnes modifiables en masse (par create(), update(), etc.).
     */
    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * Une catégorie possède plusieurs produits.
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}

