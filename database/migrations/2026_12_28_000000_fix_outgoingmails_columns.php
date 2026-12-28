<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Ajusta la tabla outgoingmails a lo que usa el código (OutgoingMailController y el modelo Outgoingmail):
 * - status admite 'belum' (pendiente), 'disetujui' (aprobada) y 'ditolak' (rechazada).
 * - keterangan guarda el motivo del rechazo como texto.
 * - kepada (destinatario interno) y kepada_external (destinatario externo).
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE outgoingmails MODIFY status ENUM('belum','disetujui','ditolak') NOT NULL DEFAULT 'belum'");
        DB::statement("ALTER TABLE outgoingmails MODIFY keterangan VARCHAR(255) NULL DEFAULT NULL");

        Schema::table('outgoingmails', function (Blueprint $table) {
            $table->unsignedBigInteger('kepada')->nullable()->after('keterangan');
            $table->string('kepada_external')->nullable()->after('kepada');

            $table->foreign('kepada')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('outgoingmails', function (Blueprint $table) {
            $table->dropForeign(['kepada']);
            $table->dropColumn(['kepada', 'kepada_external']);
        });

        DB::statement("UPDATE outgoingmails SET status = 'belum' WHERE status <> 'belum'");
        DB::statement("UPDATE outgoingmails SET keterangan = NULL");
        DB::statement("ALTER TABLE outgoingmails MODIFY status ENUM('belum','sudah') NOT NULL DEFAULT 'belum'");
        DB::statement("ALTER TABLE outgoingmails MODIFY keterangan ENUM('0','1') NULL DEFAULT NULL");
    }
};
