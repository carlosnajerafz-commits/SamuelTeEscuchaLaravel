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
        if (Schema::hasTable('eventos_comedor')) {
            return;
        }

        Schema::create('eventos_comedor', function (Blueprint $table) {
            $table->increments('id');
            $table->date('fecha')->index('idx_eventos_comedor_fecha');
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->string('lugar', 255)->nullable()->default('');
            $table->text('descripcion')->nullable()->default('');
            $table->integer('cupo_maximo')->nullable()->default(0);
            $table->string('tipo_comedor', 100)->nullable()->default('');
            $table->string('grupo_dirigido', 150)->nullable()->default('');
            $table->text('menu')->nullable()->default('');
            $table->boolean('activo')->nullable()->default(true);
            $table->timestamp('created_at')->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eventos_comedor');
    }
};
