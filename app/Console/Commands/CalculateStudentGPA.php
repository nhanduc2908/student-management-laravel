<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\GradeCalculatorService;
use Illuminate\Console\Command;

class CalculateStudentGPA extends Command
{
    protected $signature = 'calculate:gpa {--student= : Tính cho sinh viên cụ thể}';
    protected $description = 'Tính lại GPA cho sinh viên';
    
    public function handle(GradeCalculatorService $calculator)
    {
        if ($studentId = $this->option('student')) {
            $students = User::where('id', $studentId)->get();
        } else {
            $students = User::students()->get();
        }
        
        $bar = $this->output->createProgressBar($students->count());
        
        foreach ($students as $student) {
            $gpa = $calculator->calculateGPA($student->id);
            $student->update(['gpa' => $gpa]);
            $bar->advance();
        }
        
        $bar->finish();
        $this->newLine();
        $this->info("Đã tính GPA cho {$students->count()} sinh viên");
    }
}