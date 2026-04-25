<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::where('user_id', Auth::id())
                                     ->orderBy('created_at', 'desc')
                                     ->paginate(15);
                                     
        $unreadCount = Notification::where('user_id', Auth::id())
                                   ->where('is_read', false)
                                   ->count();
                                   
        return view('student.notifications', compact('notifications', 'unreadCount'));
    }
    
    public function show($id)
    {
        $notification = Notification::where('user_id', Auth::id())
                                    ->findOrFail($id);
                                    
        if (!$notification->is_read) {
            $notification->update(['is_read' => true]);
        }
        
        return view('student.notification_detail', compact('notification'));
    }
    
    public function markAsRead($id)
    {
        $notification = Notification::where('user_id', Auth::id())
                                    ->findOrFail($id);
                                    
        $notification->update(['is_read' => true]);
        
        return response()->json(['success' => true]);
    }
    
    public function markAllAsRead()
    {
        Notification::where('user_id', Auth::id())
                    ->where('is_read', false)
                    ->update(['is_read' => true]);
                    
        return redirect()->route('student.notifications')
                         ->with('success', 'Đã đánh dấu tất cả là đã đọc');
    }
}