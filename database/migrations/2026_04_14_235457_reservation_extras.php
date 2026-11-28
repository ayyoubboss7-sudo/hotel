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
    Schema::create('reservation_extras', function (Blueprint $table) {
        $table->id();

        $table->foreignId('id_reservation')
              ->constrained('reservations', 'id_reservation')
              ->onDelete('cascade');

        $table->foreignId('id_service')
              ->constrained('services_extras', 'id_service')
              ->onDelete('cascade');

        $table->integer('quantite')->default(1);

        $table->dateTime('date_demande')->useCurrent();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservation_extras');
    }
};
