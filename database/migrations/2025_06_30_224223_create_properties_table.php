<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('description');
            $table->string('type');
            $table->string('transaction');
            $table->enum('status', ['for_sale', 'for_rent', 'sold', 'rented'])->default('for_sale');
            $table->decimal('prix', 12, 2);
            $table->string('adresse')->nullable(); // en français
            $table->string('address')->nullable(); // en anglais si tu veux aussi
            $table->string('ville')->nullable();
            $table->string('image')->nullable();
            $table->integer('chambres')->nullable();
            $table->integer('etages')->nullable();
            $table->integer('surface')->nullable();
            $table->string('paiement')->nullable();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
