<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForumPost extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'title',
        'content'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function comments()
    {
        return $this->hasMany(ForumComment::class)->orderBy('created_at', 'asc');
    }

    // Accessors
    public function getExcerptAttribute()
    {
        return str_limit(strip_tags($this->content), 150);
    }

    public function getCommentsCountAttribute()
    {
        return $this->comments()->count();
    }
}