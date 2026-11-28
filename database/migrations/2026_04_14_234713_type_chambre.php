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
        Schema::create('type_chambre', function (Blueprint $table) {
    $table->id('id_type');
    $table->string('libelle', 50);
    $table->text('description')->nullable();
    $table->integer('capacite');
    $table->decimal('prix_base', 10, 2);
    $table->string('image_url')->nullable();
    $table->timestamp('created_at')->useCurrent();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('type_chambre');
    }
};
