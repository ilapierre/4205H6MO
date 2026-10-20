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
        Schema::create('commentaires', function (Blueprint $table) {
            $table->id();
            $table->foreignId('membre_id')
                ->constrained('membres')
                ->cascadeOnDelete();
            $table->foreignId('livre_id')
                ->constrained('livres')
                ->cascadeOnDelete();
            $table->text('contenu');
            $table->boolean('est_divulgation')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commentaires');
    }
};
