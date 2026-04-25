<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Course;

class CoursePolicy
{
    public function view(User $user, Course $course)
    {
        // Sinh viên chỉ xem được khóa học mình đã đăng ký
        if ($user->isStudent()) {
            return $user->courses()->where('course_id', $course->id)->exists();
        }
        
        return $user->isAdmin();
    }
    
    public function register(User $user, Course $course)
    {
        if (!$user->isStudent()) return false;
        
        // Kiểm tra chưa đăng ký, còn chỗ, không trùng lịch
        $alreadyRegistered = $user->courses()->where('course_id', $course->id)->exists();
        $hasSlot = $course->current_students < $course->max_students;
        
        return !$alreadyRegistered && $hasSlot;
    }
}