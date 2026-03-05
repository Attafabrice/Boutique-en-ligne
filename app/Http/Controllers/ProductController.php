<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Affiche la liste des produits avec recherche et filtre par catégorie.
     */
    public function index(Request $request)
    {
        // Récupérer tous les produits actifs (visibles côté client)
        $query = Product::where('is_active', true)->with('category');

        // Recherche par nom ou mot-clé (dans le nom ou la description)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filtre par catégorie
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Trier par date de création (plus récents en premier)
        $products = $query->orderBy('created_at', 'desc')->paginate(12);

        // Récupérer toutes les catégories pour le filtre
        $categories = Category::orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    /**
     * Affiche le détail d'un produit.
     */
    public function show(Product $product)
    {
        // Vérifier que le produit est actif
        if (!$product->is_active) {
            abort(404);
        }

        // Charger la catégorie et les images du produit
        $product->load('category', 'images');

        return view('products.show', compact('product'));
    }
}
