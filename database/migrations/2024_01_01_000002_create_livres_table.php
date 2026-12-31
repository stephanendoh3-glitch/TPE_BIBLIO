<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('livres', function (Blueprint $table) {
            $table->id();
            $table->string('titre');                    // RF-01
            $table->string('auteur');
            $table->string('isbn')->nullable();         // code international
            $table->foreignId('categorie_id')->nullable()
                  ->constrained('categories')->nullOnDelete();
            $table->unsignedInteger('nombre_exemplaires')->default(1);
            $table->unsignedInteger('exemplaires_disponibles')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('livres');
    }
};
