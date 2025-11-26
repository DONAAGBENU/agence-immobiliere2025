<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            // Liste des colonnes à ajouter avec leurs configurations
            $columns = [
                'location' => fn() => $table->string('location')->nullable()->after('surface'),
                'rooms' => fn() => $table->integer('rooms')->nullable()->after('location'),
                'etages' => fn() => $table->integer('etages')->nullable()->after('rooms'),
                'ville' => fn() => $table->string('ville')->nullable()->after('etages'),
                'adresse' => fn() => $table->string('adresse')->nullable()->after('ville')
            ];

            // Ajoute seulement les colonnes qui n'existent pas déjà
            foreach ($columns as $column => $callback) {
                if (!Schema::hasColumn('properties', $column)) {
                    $callback();
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            // Liste des colonnes qui pourraient exister
            $columns = ['location', 'rooms', 'etages', 'ville', 'adresse'];
            
            // Supprime seulement les colonnes qui existent
            foreach ($columns as $column) {
                if (Schema::hasColumn('properties', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};