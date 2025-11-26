<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contract_id')->constrained()->onDelete('cascade');
            $table->string('numero_paiement')->unique();
            $table->decimal('montant', 15, 0);
            $table->enum('mode_paiement', ['yas', 'flooz', 'especes', 'bancaire'])->default('especes');
            $table->timestamp('date_paiement')->nullable();
            $table->date('date_echeance');
            $table->enum('statut', ['en_attente', 'valide', 'refuse', 'annule'])->default('en_attente');
            $table->string('reference_transaction')->nullable();
            $table->text('notes')->nullable();
            $table->decimal('frais_transaction', 15, 0)->default(0);
            $table->string('devise')->default('FCFA');
            $table->decimal('taux_change', 10, 4)->default(1.0000);
            $table->string('preuve_paiement')->nullable();
            $table->foreignId('valide_par')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('date_validation')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
