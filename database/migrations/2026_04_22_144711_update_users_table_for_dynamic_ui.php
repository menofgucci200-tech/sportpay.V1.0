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
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['sport', 'club', 'federation']);
            $table->foreignId('federation_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('club_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('sport_id')->nullable()->constrained()->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['federation_id']);
            $table->dropForeign(['club_id']);
            $table->dropForeign(['sport_id']);
            $table->dropColumn(['federation_id', 'club_id', 'sport_id']);
            $table->string('sport')->nullable();
            $table->string('club')->nullable();
            $table->string('federation')->nullable();
        });
    }
};
