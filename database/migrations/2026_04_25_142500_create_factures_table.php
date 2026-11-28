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
    Schema::create('factures', function (Blueprint $table) {
        $table->id('id_facture');
        $table->unsignedBigInteger('id_reservation');
        $table->decimal('montant_total', 10, 2);
        $table->date('date_facture')->nullable();
        $table->string('mode_paiement', 30)->nullable();
        $table->string('statut_paiement', 20)->default('en attente');
        $table->string('pdf_url')->nullable();
        $table->timestamps();
        $table->foreign('id_reservation')->references('id_reservation')->on('reservations');
    });
}

public function down(): void
{
    Schema::dropIfExists('factures');
}
};
