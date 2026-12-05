<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * V252 — Tareas: cuándo la vio el asignado (aviso "Te asignaron" en la campana).
 *
 * Traducción de la migración Flyway V252__tarea_vista.sql (aura-back-old).
 * Cada sentencia en su propio DB::statement. Idempotente.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE tarea ADD COLUMN IF NOT EXISTS vista_at TIMESTAMP');
        DB::statement(<<<'MIG_SQL'
UPDATE tarea SET vista_at = COALESCE(iniciada_at, created_at)
WHERE vista_at IS NULL AND (estado <> 'PENDIENTE' OR asignado_a = asignado_por)
MIG_SQL);
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE tarea DROP COLUMN IF EXISTS vista_at');
    }
};
