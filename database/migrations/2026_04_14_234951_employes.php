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
    Schema::create('employes', function (Blueprint $table) {
        $table->id('id_employe');

        $table->foreignId('id_user')
              ->unique()
              ->constrained('utilisateurs', 'id_user')
              ->cascadeOnDelete();

        $table->string('nom')->nullable();
        $table->string('prenom')->nullable();

        $table->enum('poste', [
            'receptionniste',
            'femme_de_chambre',
            'serveur',
            'chef',
            'manager'
        ]);

        $table->string('telephone')->nullable();
        $table->string('email')->nullable();
        $table->date('date_embauche')->nullable();

        $table->timestamp('created_at')->useCurrent();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employes');
    }
};