<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Assignment;

class AssignmentPolicy
{
    public function submit(User $user, Assignment $assignment)
    {
        if (!$user->isStudent()) return false;
        
        // Kiểm tra sinh viên có đăng ký khóa học không
        return $user->courses()->where('course_id', $assignment->course_id)->exists();
    }
}