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
        Schema::table('federations', function (Blueprint $table) {
            $table->foreignId('sport_id')->nullable()->after('id')->constrained()->nullOnDelete();
        });

        Schema::table('clubs', function (Blueprint $table) {
            $table->foreignId('sport_id')->nullable()->after('id')->constrained()->nullOnDelete();
            // Make federation_id nullable in case a club is linked directly to a sport but not a federation
            $table->unsignedBigInteger('federation_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clubs', function (Blueprint $table) {
            $table->dropForeign(['sport_id']);
            $table->dropColumn('sport_id');
            // Revert federation_id to not nullable
            $table->unsignedBigInteger('federation_id')->nullable(false)->change();
        });

        Schema::table('federations', function (Blueprint $table) {
            $table->dropForeign(['sport_id']);
            $table->dropColumn('sport_id');
        });
    }
};
