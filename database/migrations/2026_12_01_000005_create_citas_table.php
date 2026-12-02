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
        if (Schema::hasTable('citas')) {
            return;
        }

        Schema::create('citas', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nombre', 100);
            $table->string('apellido_paterno', 100);
            $table->string('apellido_materno', 100);
            $table->string('celular_1', 15);
            $table->string('celular_2', 15);
            $table->string('correo', 150);
            $table->string('calle', 150);
            $table->string('no_exterior', 20);
            $table->string('no_interior', 20)->nullable()->default('');
            $table->string('colonia', 150);
            $table->string('municipio', 150);
            $table->string('codigo_postal', 10);
            $table->date('fecha');
            $table->time('hora');
            $table->text('motivo')->nullable()->default('');
            $table->text('ine_path')->nullable();
            $table->string('estatus', 20)->default('solicitada');
            $table->timestamp('created_at')->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};
