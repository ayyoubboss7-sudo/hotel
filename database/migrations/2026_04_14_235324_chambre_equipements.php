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
    Schema::create('chambre_equipements', function (Blueprint $table) {
        $table->foreignId('id_chambre')
              ->constrained('chambres', 'id_chambre')
              ->onDelete('cascade');

        $table->foreignId('id_equipement')
              ->constrained('equipements', 'id_equipement')
              ->onDelete('cascade');

        $table->primary(['id_chambre', 'id_equipement']);

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chambre_equipements');
    }
};
