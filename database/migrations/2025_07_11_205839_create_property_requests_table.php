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
        Schema::create('property_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('property_id')->constrained()->onDelete('cascade');
            $table->enum('type_demande', ['achat', 'location', 'visite'])->default('location');
            $table->enum('mode_contact', ['email', 'whatsapp'])->default('email');
            $table->enum('mode_paiement_prefere', ['yas', 'flooz', 'especes', 'bancaire'])->default('especes');
            $table->text('message')->nullable();
            $table->enum('statut', ['nouveau', 'traite', 'en_cours', 'termine', 'annule'])->default('nouveau');
            $table->timestamp('date_demande')->useCurrent();
            $table->timestamp('date_traitement')->nullable();
            $table->text('notes_admin')->nullable();
            $table->boolean('email_envoye')->default(false);
            $table->boolean('whatsapp_envoye')->default(false);
            $table->string('telephone_client');
            $table->string('email_client');
            $table->string('nom_client');
            $table->decimal('budget_client', 15, 0)->nullable();
            $table->enum('urgence', ['faible', 'moyenne', 'elevee'])->default('moyenne');
            $table->enum('source_trafic', ['site_web', 'google', 'facebook', 'recommandation'])->default('site_web');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('property_requests');
    }
};
