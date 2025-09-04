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
        Schema::create('employee_benefit', function (Blueprint $table) {
    $table->unsignedBigInteger('employee_id');
    $table->unsignedBigInteger('benefit_id');
    $table->timestamps();

    $table->primary(['employee_id', 'benefit_id']);
    $table->foreign('employee_id')->references('id_employee')->on('employees');
    $table->foreign('benefit_id')->references('id')->on('benefits');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_benefits');
    }
};
