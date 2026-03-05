<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Liste des produits (avec pagination simple).
     */
    public function index()
    {
        $products = Product::with('category')->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.products.index', compact('products'));
    }

    /**
     * Formulaire de création d'un produit.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.products.create', compact('categories'));
    }

    /**
     * Enregistrer un nouveau produit.
     */
    public function store(Request $request)
    {
        // Validation simple des champs
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Max 2MB
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Plusieurs images
            'is_active' => 'sometimes|boolean',
        ]);

        // Par défaut, si la case n'est pas cochée, on met false
        $data['is_active'] = $request->has('is_active');

        // Gestion de l'upload de l'image principale (pour compatibilité)
        if ($request->hasFile('image')) {
            // Stocker l'image dans storage/app/public/products
            $imagePath = $request->file('image')->store('products', 'public');
            $data['image'] = $imagePath;
        }

        $product = Product::create($data);

        // Gestion de l'upload de plusieurs images supplémentaires
        if ($request->hasFile('images')) {
            $order = 0;
            foreach ($request->file('images') as $file) {
                $imagePath = $file->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $imagePath,
                    'order' => $order++,
                ]);
            }
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Produit créé avec succès.');
    }

    /**
     * Formulaire d'édition d'un produit.
     */
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        $product->load('images'); // Charger les images du produit

        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Mettre à jour un produit.
     */
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Max 2MB
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Plusieurs images
            'is_active' => 'sometimes|boolean',
        ]);

        $data['is_active'] = $request->has('is_active');

        // Gestion de l'upload de l'image principale (pour compatibilité)
        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image si elle existe
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            // Stocker la nouvelle image dans storage/app/public/products
            $imagePath = $request->file('image')->store('products', 'public');
            $data['image'] = $imagePath;
        }

        $product->update($data);

        // Gestion de l'upload de plusieurs images supplémentaires
        if ($request->hasFile('images')) {
            $maxOrder = $product->images()->max('order') ?? -1;
            $order = $maxOrder + 1;
            
            foreach ($request->file('images') as $file) {
                $imagePath = $file->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $imagePath,
                    'order' => $order++,
                ]);
            }
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Produit mis à jour avec succès.');
    }

    /**
     * Supprimer un produit.
     */
    public function destroy(Product $product)
    {
        // Supprimer l'image principale si elle existe
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        // Supprimer toutes les images supplémentaires
        foreach ($product->images as $image) {
            if (Storage::disk('public')->exists($image->image_path)) {
                Storage::disk('public')->delete($image->image_path);
            }
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produit supprimé avec succès.');
    }

    /**
     * Supprimer une image spécifique d'un produit.
     */
    public function deleteImage(Product $product, ProductImage $image)
    {
        // Vérifier que l'image appartient bien au produit
        if ($image->product_id !== $product->id) {
            abort(403);
        }

        // Supprimer le fichier physique
        if (Storage::disk('public')->exists($image->image_path)) {
            Storage::disk('public')->delete($image->image_path);
        }

        // Supprimer l'enregistrement en base
        $image->delete();

        return redirect()->route('admin.products.edit', $product)
            ->with('success', 'Image supprimée avec succès.');
    }

    /**
     * Activer / désactiver rapidement un produit.
     */
    public function toggleStatus(Product $product)
    {
        $product->is_active = ! $product->is_active;
        $product->save();

        return redirect()->route('admin.products.index')
            ->with('success', 'Statut du produit mis à jour.');
    }
}

