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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('marque');
            $table->string('modele');
            $table->year('annee');
            $table->string('immatriculation')->unique();
            $table->decimal('prix_vente', 10, 2)->nullable();
            $table->decimal('prix_location', 10, 2)->nullable();
            $table->enum('statut', ['disponible', 'loue', 'vendu', 'maintenance'])->default('disponible');
            $table->boolean('est_neuf')->default(false);
            $table->string('image_principale')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
