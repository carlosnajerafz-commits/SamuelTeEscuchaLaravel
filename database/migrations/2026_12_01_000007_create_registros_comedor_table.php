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
        if (Schema::hasTable('registros_comedor')) {
            return;
        }

        Schema::create('registros_comedor', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('evento_id')->nullable();
            $table->string('nombre', 100);
            $table->string('apellido_paterno', 100);
            $table->string('apellido_materno', 100);
            $table->string('celular_1', 15);
            $table->string('celular_2', 15)->nullable()->default('');
            $table->string('correo', 150)->nullable()->default('');
            $table->string('seccion_electoral', 10)->nullable()->default('');
            $table->string('calle', 150)->nullable()->default('');
            $table->string('no_exterior', 20)->nullable()->default('');
            $table->string('no_interior', 20)->nullable()->default('');
            $table->string('colonia', 150)->nullable()->default('');
            $table->string('municipio', 150)->nullable()->default('');
            $table->string('codigo_postal', 10)->nullable()->default('');
            $table->integer('numero_personas')->nullable()->default(1);
            $table->string('categoria_vulnerable', 150)->nullable()->default('');
            $table->text('observaciones')->nullable()->default('');
            $table->string('estatus', 20)->default('pendiente');
            $table->timestamp('created_at')->nullable()->useCurrent();

            $table->foreign('evento_id')->references('id')->on('eventos_comedor')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registros_comedor');
    }
};
