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
        Schema::create('producen', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('fabrica_id');
            $table->foreign('fabrica_id')
                ->references('id')
                ->on('fabricas');

            $table->unsignedBigInteger('bebida_id');
            $table->foreign('bebida_id')
                ->references('id')
                ->on('bebidas');
            
            $table->unique(['fabrica_id', 'bebida_id']);

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('producen');
    }
};
