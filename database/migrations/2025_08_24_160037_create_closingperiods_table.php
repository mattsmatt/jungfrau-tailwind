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
        Schema::create('closingPeriods', function (Blueprint $table) {
            $table->unsignedInteger('dateRangeId');
            $table->unsignedInteger('routeId');

            $table->foreign('routeId')->references('id')->on('routes')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('dateRangeId')->references('id')->on('dateRanges')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('closingperiods');
    }
};
