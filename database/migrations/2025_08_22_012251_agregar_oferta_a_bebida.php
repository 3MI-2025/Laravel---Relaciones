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
        Schema::table('bebidas', function (Blueprint $table) {
            $table->unsignedBigInteger('oferta_id');
            $table->foreign('oferta_id')
                ->references('id')
                ->on('ofertas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bebidas', function (Blueprint $table) {
            $table->dropForeign(['oferta_id']);
            $table->dropColumn('oferta_id');
        });
    }
};
