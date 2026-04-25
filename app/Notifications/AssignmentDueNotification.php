<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class AssignmentDueNotification extends Notification implements ShouldQueue
{
    use Queueable;
    
    protected $assignment;
    protected $daysLeft;
    
    public function __construct($assignment, $daysLeft)
    {
        $this->assignment = $assignment;
        $this->daysLeft = $daysLeft;
    }
    
    public function via($notifiable)
    {
        return ['database', 'broadcast', 'mail'];
    }
    
    public function toDatabase($notifiable)
    {
        return [
            'title' => 'Bài tập sắp đến hạn',
            'content' => "Bài tập '{$this->assignment->title}' còn {$this->daysLeft} ngày để nộp",
            'type' => 'assignment',
            'link' => "/student/assignments/{$this->assignment->id}"
        ];
    }
    
    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'title' => 'Bài tập sắp đến hạn',
            'message' => "Bài tập '{$this->assignment->title}' còn {$this->daysLeft} ngày",
            'assignment_id' => $this->assignment->id
        ]);
    }
    
    public function toMail($notifiable)
    {
        return (new \App\Mail\AssignmentReminder($this->assignment, $this->daysLeft))
            ->subject('Nhắc nhở: Bài tập sắp đến hạn');
    }
}