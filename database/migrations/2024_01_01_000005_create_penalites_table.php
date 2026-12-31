<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penalites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('emprunt_id')->constrained('emprunts')->cascadeOnDelete();
            $table->unsignedInteger('jours_retard');
            $table->decimal('montant', 8, 2);          // jours_retard × 0,25 (RG-03)
            $table->string('statut_paiement')->default('en_attente'); // en_attente / reglee
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penalites');
    }
};
