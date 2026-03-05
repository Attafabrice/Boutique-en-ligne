<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id(); // id de la ligne de commande

            $table->foreignId('order_id') // référence à la commande
                  ->constrained('orders')
                  ->onDelete('cascade'); // si on supprime la commande, supprime les lignes

            $table->foreignId('product_id') // produit commandé
                  ->constrained('products')
                  ->onDelete('cascade');

            $table->integer('quantity')->default(1); // quantité du produit dans la commande
            $table->decimal('unit_price', 10, 2); // prix unitaire au moment de la commande

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};