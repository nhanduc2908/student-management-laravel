<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'title',
        'description',
        'due_date',
        'max_score',
        'file_url'
    ];

    protected $casts = [
        'due_date' => 'date'
    ];

    // Relationships
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    // Scopes
    public function scopeUpcoming($query)
    {
        return $query->where('due_date', '>=', now());
    }

    public function scopeOverdue($query)
    {
        return $query->where('due_date', '<', now());
    }

    // Accessors
    public function getIsOverdueAttribute()
    {
        return now() > $this->due_date;
    }

    public function getDaysRemainingAttribute()
    {
        if ($this->is_overdue) {
            return 0;
        }
        return now()->diffInDays($this->due_date);
    }

    // Helper methods
    public function isSubmittedBy($studentId)
    {
        return $this->submissions()
                    ->where('student_id', $studentId)
                    ->exists();
    }

    public function getSubmissionByStudent($studentId)
    {
        return $this->submissions()
                    ->where('student_id', $studentId)
                    ->first();
    }
}