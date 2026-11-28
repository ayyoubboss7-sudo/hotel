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
        Schema::create('chambres', function (Blueprint $table) {
    $table->id('id_chambre');
    $table->string('numero', 10);

    $table->foreignId('id_type')
          ->constrained('type_chambre', 'id_type')
          ->cascadeOnDelete();

    $table->integer('etage')->nullable();
    $table->decimal('prix', 10, 2)->nullable();

    $table->enum('statut', [
        'libre',
        'occupée',
        'en nettoyage',
        'maintenance'
    ])->default('libre');

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chambres');
    }
};
