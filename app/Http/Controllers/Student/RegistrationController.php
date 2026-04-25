<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    public function index()
    {
        $studentId = Auth::id();
        
        // Các môn đã đăng ký
        $registeredCourses = Auth::user()->courses()
                               ->wherePivot('status', 'registered')
                               ->get();
                               
        // Các môn có thể đăng ký (chưa đăng ký, còn chỗ)
        $availableCourses = Course::whereNotIn('id', $registeredCourses->pluck('id'))
                                  ->whereColumn('current_students', '<', 'max_students')
                                  ->get();
                                  
        // Thống kê tín chỉ
        $totalCredits = $registeredCourses->sum('credits');
        $maxCredits = 25; // Giới hạn tín chỉ mỗi kỳ
        
        return view('student.register', compact('registeredCourses', 'availableCourses', 'totalCredits', 'maxCredits'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id'
        ]);
        
        $studentId = Auth::id();
        $courseId = $request->course_id;
        
        // Kiểm tra đã đăng ký chưa
        $exists = Registration::where('student_id', $studentId)
                              ->where('course_id', $courseId)
                              ->exists();
                              
        if ($exists) {
            return back()->with('error', 'Bạn đã đăng ký môn học này rồi!');
        }
        
        // Kiểm tra tín chỉ
        $currentCredits = Auth::user()->courses()->sum('credits');
        $course = Course::find($courseId);
        
        if ($currentCredits + $course->credits > 25) {
            return back()->with('error', 'Vượt quá số tín chỉ cho phép (tối đa 25 tín chỉ)!');
        }
        
        // Kiểm tra còn chỗ
        if ($course->current_students >= $course->max_students) {
            return back()->with('error', 'Môn học đã hết chỗ!');
        }
        
        DB::beginTransaction();
        try {
            // Đăng ký môn học
            Registration::create([
                'student_id' => $studentId,
                'course_id' => $courseId,
                'semester' => 'HK1-2024',
                'status' => 'registered',
                'registered_date' => now()
            ]);
            
            // Cập nhật số lượng sinh viên
            $course->increment('current_students');
            
            // Tạo thông báo (tuỳ chọn)
            // ...
            
            DB::commit();
            return redirect()->route('student.register')->with('success', 'Đăng ký môn học thành công!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Đăng ký thất bại: ' . $e->getMessage());
        }
    }
    
    public function destroy($id)
    {
        $registration = Registration::where('student_id', Auth::id())
                                    ->where('course_id', $id)
                                    ->first();
                                    
        if (!$registration) {
            return back()->with('error', 'Không tìm thấy đăng ký!');
        }
        
        DB::beginTransaction();
        try {
            // Cập nhật số lượng sinh viên
            Course::find($id)->decrement('current_students');
            
            // Xóa đăng ký
            $registration->delete();
            
            DB::commit();
            return redirect()->route('student.register')->with('success', 'Hủy đăng ký thành công!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Hủy đăng ký thất bại!');
        }
    }
}