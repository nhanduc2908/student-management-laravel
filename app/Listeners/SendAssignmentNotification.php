<?php

namespace App\Listeners;

use App\Events\AssignmentSubmitted;
use App\Notifications\AssignmentSubmittedNotification;
use Illuminate\Support\Facades\Notification;

class SendAssignmentNotification
{
    public function handle(AssignmentSubmitted $event)
    {
        $course = $event->submission->assignment->course;
        $teacher = User::where('name', $course->teacher_name)->first();
        
        if ($teacher) {
            Notification::send($teacher, new AssignmentSubmittedNotification($event->submission));
        }
    }
}