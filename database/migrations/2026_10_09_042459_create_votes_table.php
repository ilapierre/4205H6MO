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
        Schema::create('votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('membre_id')
                ->constrained('membres')
                ->cascadeOnDelete();
            $table->foreignId('livre_id')
                ->constrained('livres')
                ->cascadeOnDelete();
            $table->dateTime('date_vote')->useCurrent();
            $table->unique(['membre_id', 'livre_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('votes');
    }
};
