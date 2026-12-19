<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('student_code')->unique();
            $table->string('full_name');
            $table->enum('gender', ['Male', 'Female']);
            $table->string('email')->unique();
            $table->string('phone');
            $table->foreignId('major_id')->constrained('majors')->onDelete('cascade');
            $table->unsignedTinyInteger('year_of_study')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};