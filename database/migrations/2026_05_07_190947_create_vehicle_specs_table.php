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
        Schema::create('vehicle_specs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->string('puissance')->nullable(); // ex: 150 ch
            $table->string('consommation')->nullable(); // ex: 5.5 L/100km
            $table->string('transmission')->nullable(); // automatique, manuelle
            $table->string('volume_coffre')->nullable();
            $table->string('motorisation')->nullable(); // essence, diesel, hybride, electrique
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_specs');
    }
};
