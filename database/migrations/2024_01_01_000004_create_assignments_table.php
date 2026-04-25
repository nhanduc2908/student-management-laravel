<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->date('due_date');
            $table->integer('max_score')->default(100);
            $table->string('file_url')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('course_id');
            $table->index('due_date');
        });
    }

    public function down()
    {
        Schema::dropIfExists('assignments');
    }
};