<?php

namespace App\Traits;

use App\Models\Notification;
use App\Notifications\AssignmentDueNotification;

trait HasNotifications
{
    public function notify($title, $content, $type = 'system', $link = null)
    {
        return Notification::create([
            'user_id' => $this->id,
            'title' => $title,
            'content' => $content,
            'type' => $type,
            'link' => $link
        ]);
    }
    
    public function sendRealTimeNotification($notification)
    {
        // Gửi real-time qua WebSocket (Laravel Echo)
        event(new \App\Events\NewNotification($this->id, $notification));
    }
    
    public function getUnreadNotificationsCount()
    {
        return $this->notifications()->where('is_read', false)->count();
    }
}