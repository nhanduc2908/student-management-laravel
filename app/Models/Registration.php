<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'course_id',
        'semester',
        'status',
        'registered_date'
    ];

    protected $casts = [
        'registered_date' => 'date'
    ];

    // Relationships
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function grade()
    {
        return $this->hasOne(Grade::class);
    }

    // Scopes
    public function scopeRegistered($query)
    {
        return $query->where('status', 'registered');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeBySemester($query, $semester)
    {
        return $query->where('semester', $semester);
    }

    // Accessors
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'registered' => '<span class="badge badge-success">Đã đăng ký</span>',
            'dropped' => '<span class="badge badge-danger">Đã hủy</span>',
            'completed' => '<span class="badge badge-info">Hoàn thành</span>'
        ];
        
        return $badges[$this->status] ?? '<span class="badge badge-secondary">Chưa rõ</span>';
    }
}