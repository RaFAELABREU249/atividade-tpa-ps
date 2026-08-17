<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('resumos_semanais', function (Blueprint $table) {
            $table->id();
            $table->dateTime('dataInicio');
            $table->dateTime('dataFim');
            $table->float('horasEstudadas');
            $table->integer('vezesDistraiu');
            $table->float('progressoPet');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resumo_semanals');
    }
};
