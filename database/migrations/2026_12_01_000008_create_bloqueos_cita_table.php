<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * The table already exists in databases created by the original system,
     * so it is only created when missing.
     */
    public function up(): void
    {
        if (Schema::hasTable('bloqueos_cita')) {
            return;
        }

        Schema::create('bloqueos_cita', function (Blueprint $table) {
            $table->increments('id');
            $table->date('fecha')->index('idx_bloqueos_fecha');
            $table->time('hora')->nullable();
            $table->boolean('dia_completo')->nullable()->default(false);
            $table->string('motivo', 255)->nullable()->default('');
            $table->unsignedInteger('empleado_id')->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();

            $table->index(['fecha', 'hora'], 'idx_bloqueos_fecha_hora');
            $table->foreign('empleado_id')->references('id')->on('empleados')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bloqueos_cita');
    }
};
