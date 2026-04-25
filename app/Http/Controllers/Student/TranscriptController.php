<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Registration;
use Illuminate\Support\Facades\Auth;

class TranscriptController extends Controller
{
    public function index()
    {
        $studentId = Auth::id();
        
        // Lấy tất cả điểm của sinh viên
        $grades = Grade::whereHas('registration', function($query) use ($studentId) {
                        $query->where('student_id', $studentId);
                    })
                    ->with('registration.course')
                    ->get();
                    
        // Tính tổng kết
        $summary = $this->calculateSummary($grades);
        
        // Phân loại theo học kỳ
        $gradesBySemester = $grades->groupBy(function($grade) {
            return $grade->registration->semester;
        });
        
        return view('student.transcript', compact('gradesBySemester', 'summary'));
    }
    
    private function calculateSummary($grades)
    {
        $totalCredits = 0;
        $totalPoints = 0;
        
        foreach ($grades as $grade) {
            $credits = $grade->registration->course->credits;
            $totalCredits += $credits;
            $totalPoints += $grade->total_grade * $credits;
        }
        
        $gpa = $totalCredits > 0 ? round($totalPoints / $totalCredits, 2) : 0;
        
        // Xếp loại
        $ranking = $this->getRanking($gpa);
        
        return [
            'total_credits' => $totalCredits,
            'gpa' => $gpa,
            'ranking' => $ranking,
            'total_courses' => $grades->count()
        ];
    }
    
    private function getRanking($gpa)
    {
        if ($gpa >= 3.6) return 'Xuất sắc';
        if ($gpa >= 3.2) return 'Giỏi';
        if ($gpa >= 2.5) return 'Khá';
        if ($gpa >= 2.0) return 'Trung bình';
        return 'Yếu';
    }
}