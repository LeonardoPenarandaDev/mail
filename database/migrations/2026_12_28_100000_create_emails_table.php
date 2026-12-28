<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Historial de los emails enviados desde el panel (EmailController).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emails', function (Blueprint $table) {
            $table->id();
            $table->text('para');                    // destinatarios, separados por comas
            $table->text('cc')->nullable();          // copia, separados por comas
            $table->string('asunto');
            $table->text('mensaje');
            $table->json('adjuntos')->nullable();    // [{"nombre": "...", "ruta": "..."}]
            $table->unsignedBigInteger('outgoingmail_id')->nullable(); // carta saliente enviada por email
            $table->unsignedBigInteger('enviado_por')->nullable();
            $table->enum('estado', ['enviado', 'error']);
            $table->text('error')->nullable();
            $table->timestamps();

            $table->foreign('outgoingmail_id')->references('id')->on('outgoingmails')->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('enviado_por')->references('id')->on('users')->nullOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emails');
    }
};
