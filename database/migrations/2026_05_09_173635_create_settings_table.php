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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // Insertion des paramètres par défaut
        DB::table('settings')->insert([
            ['key' => 'site_name', 'value' => 'AutoDrive Manager'],
            ['key' => 'whatsapp_number', 'value' => '+243813621415'],
            ['key' => 'contact_email', 'value' => 'contact@autodrive.cd'],
            ['key' => 'agency_address', 'value' => 'Avenue de l\'Hôpital, Bunia, RDC'],
            ['key' => 'currency', 'value' => '$'],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
