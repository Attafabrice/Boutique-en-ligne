<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécuter les migrations.
     * Cette méthode est appelée quand on lance "php artisan migrate".
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id(); // Clé primaire (id auto-incrémenté)
            $table->string('name'); // Nom de la catégorie (ex : "Téléphones")
            $table->text('description')->nullable(); // Description facultative
            $table->timestamps(); // Colonnes created_at et updated_at
        });
    }

    /**
     * Annuler les migrations.
     * Cette méthode est appelée quand on lance "php artisan migrate:rollback".
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};