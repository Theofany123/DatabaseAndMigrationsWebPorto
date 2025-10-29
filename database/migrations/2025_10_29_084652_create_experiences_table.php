<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('experiences', function (Blueprint $table) {
        $table->id();
        $table->string('title'); // ex: Student Academy
        $table->string('duration'); // ex: Sep 2024 - Juni 2025
        $table->string('organization'); // ex: Informatic Student Union
        $table->string('alignment')->default('left'); // left atau right
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('experiences');
    }
};
