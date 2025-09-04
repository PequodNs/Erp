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
    Schema::create('employees', function (Blueprint $table) {
    $table->id('id_employee');
    $table->string('rut')->unique();
    $table->string('first_name');
    $table->string('second_name');
    $table->date('admission_date');
    $table->unsignedBigInteger('id_position');
    $table->unsignedBigInteger('id_contract');
    $table->timestamps();

    $table->foreign('id_position')->references('id_position')->on('job_positions');
    $table->foreign('id_contract')->references('id_contract')->on('contracts');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
