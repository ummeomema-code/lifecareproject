<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id(); // appointment_id
            $table->string('P_name', 50);
            $table->string('P_email', 50);
            $table->string('P_phone', 20);
            $table->date('P_date');
            $table->string('P_department', 50);

            $table->unsignedBigInteger('doctor_id');
            $table->unsignedBigInteger('doctor_availability_id');

            $table->text('message')->nullable();
            $table->timestamps();

            $table->foreign('doctor_id')
                  ->references('id')
                  ->on('doctors')
                  ->onDelete('cascade');

            $table->foreign('doctor_availability_id')
                  ->references('id')
                  ->on('doctor_availabilities')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
