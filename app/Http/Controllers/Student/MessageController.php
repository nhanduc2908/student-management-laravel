<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index()
    {
        // Lấy danh sách conversations
        $conversations = Message::where('sender_id', Auth::id())
                                ->orWhere('receiver_id', Auth::id())
                                ->with(['sender', 'receiver'])
                                ->orderBy('created_at', 'desc')
                                ->get()
                                ->groupBy(function($message) {
                                    return $message->sender_id == Auth::id() 
                                           ? $message->receiver_id 
                                           : $message->sender_id;
                                });
                                
        $unreadCount = Message::where('receiver_id', Auth::id())
                              ->where('is_read', false)
                              ->count();
                              
        return view('student.messages', compact('conversations', 'unreadCount'));
    }
    
    public function show($userId)
    {
        $otherUser = User::findOrFail($userId);
        
        $messages = Message::where(function($query) use ($userId) {
                                $query->where('sender_id', Auth::id())
                                      ->where('receiver_id', $userId);
                            })
                            ->orWhere(function($query) use ($userId) {
                                $query->where('sender_id', $userId)
                                      ->where('receiver_id', Auth::id());
                            })
                            ->orderBy('created_at', 'asc')
                            ->get();
                            
        // Đánh dấu đã đọc
        Message::where('sender_id', $userId)
               ->where('receiver_id', Auth::id())
               ->where('is_read', false)
               ->update(['is_read' => true]);
               
        return view('student.message_detail', compact('messages', 'otherUser'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'content' => 'required|string|max:1000'
        ]);
        
        $message = Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'content' => $request->content,
            'is_read' => false
        ]);
        
        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => $message]);
        }
        
        return redirect()->back()->with('success', 'Đã gửi tin nhắn');
    }
}