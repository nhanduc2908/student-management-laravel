<?php

namespace App\Listeners;

use App\Events\CourseRegistered;

class UpdateCourseQuota
{
    public function handle(CourseRegistered $event)
    {
        $course = $event->registration->course;
        $course->increment('current_students');
    }
}