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
        if (Schema::hasTable('apoyos')) {
            return;
        }

        Schema::create('apoyos', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nombre', 150);
            $table->text('descripcion')->nullable()->default('');
            $table->boolean('activo')->nullable()->default(true);
            $table->timestamp('created_at')->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apoyos');
    }
};
