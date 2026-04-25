<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\StudentResource;
use App\Models\User;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentApiController extends Controller
{
    public function profile()
    {
        return response()->json([
            'success' => true,
            'data' => new StudentResource(Auth::user())
        ]);
    }
    
    public function courses()
    {
        $courses = Auth::user()->courses()->with('teacher')->get();
        
        return response()->json([
            'success' => true,
            'data' => $courses
        ]);
    }
    
    public function registerCourse(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id'
        ]);
        
        $course = Course::find($request->course_id);
        
        if (!auth()->user()->can('register', $course)) {
            return response()->json([
                'success' => false,
                'message' => 'Không thể đăng ký môn học này'
            ], 403);
        }
        
        $registration = Auth::user()->registrations()->create([
            'course_id' => $course->id,
            'semester' => 'HK1-2024',
            'status' => 'registered'
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Đăng ký thành công',
            'data' => $registration
        ]);
    }
    
    public function grades()
    {
        $grades = Auth::user()->grades()->with('course')->get();
        
        return response()->json([
            'success' => true,
            'data' => $grades
        ]);
    }
    
    public function assignments()
    {
        $assignments = Auth::user()->assignments()->with('course')->get();
        
        return response()->json([
            'success' => true,
            'data' => $assignments
        ]);
    }
}