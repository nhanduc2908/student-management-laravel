<?php

namespace App\Services;

use App\Models\Grade;

class GradeCalculatorService
{
    public function calculateGPA($studentId)
    {
        $grades = Grade::whereHas('registration', function($q) use ($studentId) {
            $q->where('student_id', $studentId);
        })->get();
        
        if ($grades->isEmpty()) return 0;
        
        $totalPoints = 0;
        $totalCredits = 0;
        
        foreach ($grades as $grade) {
            $credits = $grade->registration->course->credits;
            $totalPoints += $grade->total_grade * $credits;
            $totalCredits += $credits;
        }
        
        return $totalCredits > 0 ? round($totalPoints / $totalCredits, 2) : 0;
    }
    
    public function getLetterGrade($score)
    {
        if ($score >= 8.5) return 'A';
        if ($score >= 7.0) return 'B';
        if ($score >= 5.5) return 'C';
        if ($score >= 4.0) return 'D';
        return 'F';
    }
}