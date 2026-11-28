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
    Schema::create('commandes_restaurant', function (Blueprint $table) {
    $table->id('id_commande');

    $table->unsignedBigInteger('id_client');
    $table->unsignedBigInteger('id_chambre');
    $table->unsignedBigInteger('id_repas');

    $table->foreign('id_client', 'fk_cmd_rest_client')
          ->references('id_client')
          ->on('clients')
          ->onDelete('cascade');

    $table->foreign('id_chambre', 'fk_cmd_rest_chambre')
          ->references('id_chambre')
          ->on('chambres')
          ->onDelete('cascade');

    $table->foreign('id_repas', 'fk_cmd_rest_repas')
          ->references('id_repas')
          ->on('restaurant')
          ->onDelete('cascade');

    $table->integer('quantite')->default(1);
    $table->decimal('montant_total', 10, 2);

    $table->enum('statut', [
        'en attente',
        'préparé',
        'livré',
        'annulé'
    ])->default('en attente');

    $table->dateTime('date_commande')->useCurrent();

    $table->timestamps();
});}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commandes_restaurant');
    }
};
