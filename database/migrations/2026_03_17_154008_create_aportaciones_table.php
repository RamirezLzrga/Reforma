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
        Schema::create('aportaciones', function (Blueprint $table) {
            $table->id();
            $table->string('user_id');
            $table->string('user_name')->nullable();
            $table->string('sector')->nullable();
            $table->string('tipo_solicitud')->nullable();
            $table->string('articulo')->nullable();
            $table->string('eje_tematico')->nullable();
            $table->text('texto_original')->nullable();
            $table->text('propuesta');
            $table->text('justificacion')->nullable();
            $table->text('archivos')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aportaciones');
    }
};
