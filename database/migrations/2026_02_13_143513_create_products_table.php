<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // id du produit
            $table->foreignId('category_id') // catégorie du produit
                  ->constrained('categories') // référence la table categories
                  ->onDelete('cascade'); // si on supprime une catégorie, supprime les produits

            $table->string('name'); // nom du produit
            $table->text('description')->nullable(); // description détaillée
            $table->decimal('price', 10, 2); // prix (ex : 9999.99)
            $table->integer('stock')->default(0); // stock disponible
            $table->string('image')->nullable(); // chemin de l'image du produit
            $table->boolean('is_active')->default(true); // produit visible ou non
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};