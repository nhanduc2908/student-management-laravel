<?php

namespace App\Console\Commands;

use App\Models\Assignment;
use App\Models\User;
use App\Notifications\AssignmentDueNotification;
use Illuminate\Console\Command;

class SendReminderNotifications extends Command
{
    protected $signature = 'notify:assignment-reminders';
    protected $description = 'Gửi nhắc nhở bài tập sắp đến hạn cho sinh viên';
    
    public function handle()
    {
        $daysBefore = [3, 1]; // Nhắc 3 ngày và 1 ngày trước hạn
        
        foreach ($daysBefore as $days) {
            $date = now()->addDays($days)->toDateString();
            $assignments = Assignment::where('due_date', $date)->get();
            
            foreach ($assignments as $assignment) {
                $students = $assignment->course->students;
                
                foreach ($students as $student) {
                    $student->notify(new AssignmentDueNotification($assignment, $days));
                }
                
                $this->info("Đã gửi nhắc nhở cho {$students->count()} sinh viên về bài tập '{$assignment->title}'");
            }
        }
        
        $this->info('Hoàn thành gửi nhắc nhở bài tập');
    }
}