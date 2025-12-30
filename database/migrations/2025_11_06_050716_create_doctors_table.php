<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->string('D_name', 50)->unique();
            $table->string('D_email', 50);
            $table->string('D_password', 255);
            $table->string('D_specialization', 50);
            $table->unsignedBigInteger('city_id'); // FK to cities
            $table->string('D_image', 500)->nullable();
            $table->boolean('status')->default(1);
            $table->timestamps();

            // Add foreign key
            $table->foreign('city_id')
                  ->references('city_id')
                  ->on('cities')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};
