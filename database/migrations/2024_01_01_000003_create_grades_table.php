<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained('registrations')->onDelete('cascade');
            $table->float('assignment_score')->default(0);
            $table->float('midterm_score')->default(0);
            $table->float('final_score')->default(0);
            $table->float('total_grade')->default(0);
            $table->string('letter_grade', 2)->nullable();
            $table->enum('status', ['pending', 'published'])->default('pending');
            $table->timestamps();
            
            // Indexes
            $table->index('registration_id');
            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('grades');
    }
};