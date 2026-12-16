<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * lessons.type nació como enum de 4 valores, pero las lecciones interactivas usan más tipos
 * (interactive, glossary, memory, pptx…). Se pasa a texto libre; en MySQL es un cambio inocuo si ya lo estaba.
 */
return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();
        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE lessons MODIFY type VARCHAR(30) NOT NULL DEFAULT 'video'");
        } elseif ($driver === 'pgsql') {
            DB::statement('ALTER TABLE lessons DROP CONSTRAINT IF EXISTS lessons_type_check');
            DB::statement('ALTER TABLE lessons ALTER COLUMN type TYPE VARCHAR(30)');
        }
    }

    public function down(): void
    {
        // Sin reversa: volver a limitar los valores rompería lecciones existentes.
    }
};
