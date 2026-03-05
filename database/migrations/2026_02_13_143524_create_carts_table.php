<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id(); // id du panier

            $table->foreignId('user_id') // utilisateur propriétaire du panier
                  ->constrained('users')
                  ->onDelete('cascade'); // si l'utilisateur est supprimé, supprime le panier

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};