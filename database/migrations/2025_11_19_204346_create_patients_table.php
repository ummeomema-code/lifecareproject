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
        Schema::create('patients', function (Blueprint $table) {
    $table->id();
    $table->string('P_name', 50);
    $table->string('P_email', 50);
    $table->string('P_phone', 255);
    $table->string('P_date', 50);
    $table->string('P_department', 50);

    // foreign key column
    $table->string('P_doctor', 50);

    $table->timestamps();

    
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
