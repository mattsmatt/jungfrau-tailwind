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
        Schema::create('pricings', function (Blueprint $table) {
            $table->unsignedInteger('seasonId');
            $table->unsignedInteger('routeId');
            $table->float('normalFitPrice');
            $table->float('b2bPrice');

            $table->foreign('seasonId')->references('id')->on('seasons')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('routeId')->references('id')->on('routes')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pricings');
    }
};
