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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('marque');
            $table->string('modele');
            $table->year('annee');
            $table->string('matricule')->unique();
            $table->decimal('prix_par_jour', 8, 2);
            $table->enum('carburant', ['essence', 'diesel', 'electrique'])->default('essence');
            $table->enum('transmission', ['automatique', 'manuelle'])->default('manuelle');
            $table->integer('places')->default(5);
            $table->text('description')->nullable();
            $table->enum('statut', ['disponible', 'louee', 'maintenance'])->default('disponible');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
