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
    Schema::create('annexes', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('contract_id');
    $table->text('description');
    $table->date('date');
    $table->timestamps();

    $table->foreign('contract_id')->references('id_contract')->on('contracts');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('annexes');
    }
};
