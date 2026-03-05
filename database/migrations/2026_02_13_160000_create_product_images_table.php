<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Créer la table pour stocker plusieurs images par produit.
     */
    public function up(): void
    {
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')
                  ->constrained('products')
                  ->onDelete('cascade'); // Si on supprime un produit, supprime ses images

            $table->string('image_path'); // Chemin de l'image
            $table->integer('order')->default(0); // Ordre d'affichage (pour trier les images)
            $table->timestamps();
        });
    }

    /**
     * Supprimer la table si on annule la migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_images');
    }
};
