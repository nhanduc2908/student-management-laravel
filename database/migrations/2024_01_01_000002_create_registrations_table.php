<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
            $table->string('semester');
            $table->enum('status', ['registered', 'dropped', 'completed'])->default('registered');
            $table->date('registered_date')->nullable();
            $table->timestamps();
            
            // Unique constraint
            $table->unique(['student_id', 'course_id', 'semester']);
            
            // Indexes
            $table->index('student_id');
            $table->index('course_id');
            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('registrations');
    }
};