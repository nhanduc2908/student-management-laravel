<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained('assignments')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            $table->string('file_url');
            $table->text('comment')->nullable();
            $table->float('score')->nullable();
            $table->text('feedback')->nullable();
            $table->timestamps();
            
            // Unique constraint: một sinh viên chỉ nộp 1 lần cho 1 bài tập
            $table->unique(['assignment_id', 'student_id']);
            
            // Indexes
            $table->index('assignment_id');
            $table->index('student_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('submissions');
    }
};