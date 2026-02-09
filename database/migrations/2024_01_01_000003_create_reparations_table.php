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
        Schema::create('reparations', function (Blueprint $table) {
            $table->id();
            
            // Clé étrangère vers vehicles avec CASCADE DELETE
            $table->foreignId('vehicule_id')
                  ->constrained('vehicles')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');
            
            // Clé étrangère vers techniciens avec SET NULL DELETE
            $table->foreignId('technicien_id')
                  ->nullable()
                  ->constrained('techniciens')
                  ->onUpdate('cascade')
                  ->onDelete('set null');
            
            $table->date('date');
            $table->integer('duree_main_oeuvre')->nullable()->comment('Durée en minutes');
            $table->text('objet_reparation');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reparations');
    }
};
