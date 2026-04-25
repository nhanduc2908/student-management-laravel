<?php

namespace App\Events;

use App\Models\Submission;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AssignmentSubmitted implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    
    public $submission;
    
    public function __construct(Submission $submission)
    {
        $this->submission = $submission;
    }
    
    public function broadcastOn()
    {
        return new Channel('course.' . $this->submission->assignment->course_id);
    }
    
    public function broadcastAs()
    {
        return 'assignment.submitted';
    }
}