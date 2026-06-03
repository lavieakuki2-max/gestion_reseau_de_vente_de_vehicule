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
        Schema::table('rentals', function (Blueprint $table) {
            $table->string('statut')->default('en_attente')->after('tva');
            $table->decimal('prix_total', 10, 2)->nullable()->after('total_ht');
        });

        Schema::table('sales', function (Blueprint $table) {
            $table->string('statut')->default('en_attente')->after('mode_paiement');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->dropColumn(['statut', 'prix_total']);
        });

        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn('statut');
        });
    }
};
