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
    Schema::create('liquidations', function (Blueprint $table) {
    $table->id('id_settlement');
    $table->unsignedBigInteger('id_employee');
    $table->integer('month');
    $table->integer('year');
    $table->decimal('gross_salary', 10, 2);
    $table->decimal('discounts', 10, 2);
    $table->decimal('net_salary', 10, 2);
    $table->timestamps();

    $table->foreign('id_employee')->references('id_employee')->on('employees');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('liquidations');
    }
};
