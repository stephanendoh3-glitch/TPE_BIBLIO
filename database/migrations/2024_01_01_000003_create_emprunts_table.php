<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emprunts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('livre_id')->nullable()
                  ->constrained('livres')->nullOnDelete();
            $table->date('date_emprunt');
            $table->date('date_retour_prevue');     // date_emprunt + 14 jours (RG-01)
            $table->date('date_retour_reelle')->nullable(); // rempli au retour
            $table->string('statut')->default('en_cours');  // en_cours / retourne / en_retard
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emprunts');
    }
};
