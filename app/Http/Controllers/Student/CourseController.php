<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Registration;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    public function index()
    {
        // Lấy danh sách khóa học đã đăng ký
        $courses = Auth::user()->courses()
                       ->wherePivot('status', 'registered')
                       ->with('teacher')
                       ->get();
        
        // Tính tiến độ từng môn
        foreach ($courses as $course) {
            $course->progress = $this->calculateCourseProgress($course->id);
        }
        
        return view('student.courses', compact('courses'));
    }
    
    public function show($id)
    {
        $course = Course::with(['assignments', 'teacher'])->findOrFail($id);
        
        // Kiểm tra sinh viên có đăng ký môn này không
        $isRegistered = Registration::where('student_id', Auth::id())
                                    ->where('course_id', $id)
                                    ->where('status', 'registered')
                                    ->exists();
                                    
        if (!$isRegistered) {
            abort(403, 'Bạn chưa đăng ký môn học này');
        }
        
        // Lấy bài tập của môn học
        $assignments = $course->assignments()->orderBy('due_date')->get();
        
        // Kiểm tra bài đã nộp
        foreach ($assignments as $assignment) {
            $assignment->submitted = $assignment->submissions()
                                        ->where('student_id', Auth::id())
                                        ->exists();
        }
        
        return view('student.course_detail', compact('course', 'assignments'));
    }
    
    private function calculateCourseProgress($courseId)
    {
        $studentId = Auth::id();
        
        $totalAssignments = \DB::table('assignments')
                              ->where('course_id', $courseId)
                              ->count();
                              
        $submittedAssignments = \DB::table('submissions')
                                ->join('assignments', 'submissions.assignment_id', '=', 'assignments.id')
                                ->where('assignments.course_id', $courseId)
                                ->where('submissions.student_id', $studentId)
                                ->count();
                                
        if ($totalAssignments == 0) return 0;
        
        return round(($submittedAssignments / $totalAssignments) * 100);
    }
}