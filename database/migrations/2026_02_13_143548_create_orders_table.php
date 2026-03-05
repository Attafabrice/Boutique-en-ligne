<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id(); // id de la commande

            $table->foreignId('user_id') // utilisateur qui a passé la commande
                  ->constrained('users')
                  ->onDelete('cascade');

            $table->decimal('total_amount', 10, 2); // montant total de la commande

            // Statut de la commande (texte simple pour commencer)
            // Valeurs possibles : "en_attente", "validee", "expediee", "livree", "annulee"
            $table->string('status')->default('en_attente');

            // Informations d'adresse simples pour démarrer
            $table->string('shipping_address')->nullable(); // adresse de livraison
            $table->string('billing_address')->nullable(); // adresse de facturation

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};