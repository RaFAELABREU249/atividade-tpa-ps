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
        Schema::create('sessoes_foco', function (Blueprint $table) {
            $table->id();
            $table->dateTime('inicio');
            $table->dateTime('fim')->nullable();
            $table->boolean('modoAtivo')->default(false);
            $table->json('sitesBloqueados')->nullable(); // Representa a List<String>
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessao_focos');
    }
};
