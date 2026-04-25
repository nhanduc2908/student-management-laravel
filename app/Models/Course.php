<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_code',
        'course_name',
        'credits',
        'teacher_name',
        'schedule_day',
        'time_start',
        'time_end',
        'room',
        'max_students',
        'current_students',
        'semester',
        'academic_year',
        'description'
    ];

    // Relationships
    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'registrations', 'course_id', 'student_id')
                    ->withPivot('status', 'semester')
                    ->withTimestamps();
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }

    public function grades()
    {
        return $this->hasManyThrough(Grade::class, Registration::class);
    }

    public function forumPosts()
    {
        return $this->hasMany(ForumPost::class);
    }

    public function exams()
    {
        return $this->hasMany(Exam::class);
    }

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->whereColumn('current_students', '<', 'max_students');
    }

    public function scopeBySemester($query, $semester)
    {
        return $query->where('semester', $semester);
    }

    // Accessors
    public function getScheduleDisplayAttribute()
    {
        $days = [
            'Monday' => 'Thứ 2',
            'Tuesday' => 'Thứ 3',
            'Wednesday' => 'Thứ 4',
            'Thursday' => 'Thứ 5',
            'Friday' => 'Thứ 6',
            'Saturday' => 'Thứ 7',
            'Sunday' => 'Chủ nhật'
        ];
        
        $day = $days[$this->schedule_day] ?? $this->schedule_day;
        return "{$day} - {$this->time_start} đến {$this->time_end}";
    }

    public function getRemainingSlotsAttribute()
    {
        return $this->max_students - $this->current_students;
    }

    public function getIsFullAttribute()
    {
        return $this->current_students >= $this->max_students;
    }

    // Helper methods
    public function isRegisteredBy($studentId)
    {
        return $this->registrations()
                    ->where('student_id', $studentId)
                    ->where('status', 'registered')
                    ->exists();
    }
}