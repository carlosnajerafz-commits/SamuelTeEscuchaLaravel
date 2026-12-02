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
        if (Schema::hasTable('codigos_postales')) {
            return;
        }

        Schema::create('codigos_postales', function (Blueprint $table) {
            $table->increments('id');
            $table->string('codigo_postal', 10)->index('idx_codigos_postales_cp');
            $table->string('colonia', 150);
            $table->string('municipio', 150)->nullable()->default('');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('codigos_postales');
    }
};
