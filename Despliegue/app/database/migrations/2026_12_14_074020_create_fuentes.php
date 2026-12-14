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
        Schema::create('fuentes', function (Blueprint $table) {
            $table->timestamps();
            $table->objectid();
            $table->string('calle', 300);
            $table->string('codigo', 20);
            $table->string('url_fuente', 30);
            $table->string('local_fuente', 50);
            $table->string('posicionX', 20);
            $table->string('posicionY', 20);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fuentes');
    }
};
