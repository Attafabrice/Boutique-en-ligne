<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ajouter la colonne "role" à la table users.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // rôle de l'utilisateur : "admin" ou "client"
            $table->string('role')->default('client')->after('password');
        });
    }

    /**
     * Supprimer la colonne "role" si on annule la migration.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};

