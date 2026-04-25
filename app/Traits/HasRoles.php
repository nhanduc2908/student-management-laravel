<?php

namespace App\Traits;

trait HasRoles
{
    public function isAdmin()
    {
        return $this->role === 'admin';
    }
    
    public function isStudent()
    {
        return $this->role === 'student';
    }
    
    public function hasPermission($permission)
    {
        // Kiểm tra quyền động
        $permissions = [
            'admin' => ['*'],
            'student' => ['view_courses', 'register_courses', 'view_grades', 'submit_assignments']
        ];
        
        return in_array($permission, $permissions[$this->role] ?? []) || $permissions[$this->role] === ['*'];
    }
}