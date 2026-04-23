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
        Schema::create('publications', function (Blueprint $table) {
            $table->id();

            // Polymorphic publisher: either a Club or a Federation
            $table->morphs('publisher'); // publisher_type + publisher_id

            $table->string('title');
            $table->text('description')->nullable();

            // Type: payment (paiement de licence/cotisation), event (événement), announcement (annonce)
            $table->enum('type', ['payment', 'event', 'announcement'])->default('announcement');

            // For type=payment
            $table->decimal('amount', 10, 2)->nullable();
            $table->string('currency', 10)->default('XOF');

            $table->date('due_date')->nullable();

            $table->boolean('is_active')->default(true);

            // Extra flexible data (e.g. location, links)
            $table->json('metadata')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publications');
    }
};
