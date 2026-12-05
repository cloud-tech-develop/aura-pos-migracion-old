<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * V251 — Tareas asignadas a usuarios (T1).
 *
 * Traducción de la migración Flyway V251__tareas.sql (aura-back-old).
 * Cada sentencia en su propio DB::statement. Idempotente.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'MIG_SQL'
CREATE TABLE IF NOT EXISTS tarea (
    id                  BIGSERIAL     PRIMARY KEY,
    empresa_id          INT           NOT NULL REFERENCES empresa(id),
    sucursal_id         BIGINT,
    titulo              VARCHAR(150)  NOT NULL,
    descripcion         TEXT,
    prioridad           VARCHAR(10)   NOT NULL DEFAULT 'NORMAL',
    estado              VARCHAR(15)   NOT NULL DEFAULT 'PENDIENTE',
    requiere_revision   BOOLEAN       NOT NULL DEFAULT false,
    asignado_a          BIGINT        NOT NULL REFERENCES usuario(id),
    asignado_por        BIGINT        NOT NULL REFERENCES usuario(id),
    fecha_limite        DATE,
    iniciada_at         TIMESTAMP,
    entregada_at        TIMESTAMP,
    cerrada_at          TIMESTAMP,
    created_at          TIMESTAMP     NOT NULL DEFAULT now(),
    updated_at          TIMESTAMP,
    CONSTRAINT uq_tarea_id_empresa UNIQUE (id, empresa_id),
    CONSTRAINT ck_tarea_estado CHECK (estado IN ('PENDIENTE', 'EN_PROCESO', 'EN_REVISION',
        'DEVUELTA', 'HECHA', 'CANCELADA')),
    CONSTRAINT ck_tarea_prioridad CHECK (prioridad IN ('BAJA', 'NORMAL', 'ALTA'))
)
MIG_SQL);
        DB::statement('CREATE INDEX IF NOT EXISTS idx_tarea_asignado ON tarea (empresa_id, asignado_a, estado)');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_tarea_asignador ON tarea (empresa_id, asignado_por, estado)');
        DB::statement(<<<'MIG_SQL'
CREATE TABLE IF NOT EXISTS tarea_historial (
    id                BIGSERIAL     PRIMARY KEY,
    empresa_id        INT           NOT NULL,
    tarea_id          BIGINT        NOT NULL,
    tipo              VARCHAR(12)   NOT NULL CHECK (tipo IN ('CREADA', 'ESTADO', 'NOTA', 'REASIGNADA', 'EDITADA')),
    estado_anterior   VARCHAR(15),
    estado_nuevo      VARCHAR(15),
    nota              VARCHAR(1000),
    usuario_id        BIGINT,
    created_at        TIMESTAMP     NOT NULL DEFAULT now(),
    CONSTRAINT fk_tarea_historial_tarea FOREIGN KEY (tarea_id, empresa_id)
        REFERENCES tarea (id, empresa_id) ON DELETE CASCADE
)
MIG_SQL);
        DB::statement('CREATE INDEX IF NOT EXISTS idx_tarea_historial_tarea ON tarea_historial (tarea_id, created_at)');
    }

    public function down(): void
    {
        DB::statement('DROP TABLE IF EXISTS tarea_historial');
        DB::statement('DROP TABLE IF EXISTS tarea');
    }
};
