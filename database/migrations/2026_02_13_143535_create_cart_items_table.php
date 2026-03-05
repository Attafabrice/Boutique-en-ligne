<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id(); // id de la ligne de panier

            $table->foreignId('cart_id') // référence au panier
                  ->constrained('carts')
                  ->onDelete('cascade'); // si le panier est supprimé, supprime les lignes

            $table->foreignId('product_id') // produit ajouté au panier
                  ->constrained('products')
                  ->onDelete('cascade'); // si le produit est supprimé, supprime cette ligne

            $table->integer('quantity')->default(1); // quantité du produit dans le panier

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};