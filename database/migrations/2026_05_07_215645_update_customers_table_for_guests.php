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
        Schema::table('customers', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->change();
            $table->string('nom')->nullable()->after('user_id');
            $table->string('prenom')->nullable()->after('nom');
            $table->string('email')->nullable()->after('prenom');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn(['nom', 'prenom', 'email']);
            // Changing back to non-nullable is omitted here to prevent data loss on down()
        });
    }
};
