
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('course_code')->unique();
            $table->string('course_name');
            $table->integer('credits');
            $table->string('teacher_name');
            $table->enum('schedule_day', ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday']);
            $table->string('time_start');
            $table->string('time_end');
            $table->string('room');
            $table->integer('max_students')->default(50);
            $table->integer('current_students')->default(0);
            $table->enum('semester', ['HK1', 'HK2', 'HK3'])->default('HK1');
            $table->year('academic_year');
            $table->text('description')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('course_code');
            $table->index(['semester', 'academic_year']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('courses');
    }
};