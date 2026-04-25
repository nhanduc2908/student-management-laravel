<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ForumPost;
use App\Models\ForumComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ForumController extends Controller
{
    public function index()
    {
        $posts = ForumPost::with(['user', 'course', 'comments'])
                          ->orderBy('created_at', 'desc')
                          ->paginate(20);
                          
        $popularPosts = ForumPost::withCount('comments')
                                 ->orderBy('comments_count', 'desc')
                                 ->limit(5)
                                 ->get();
                                 
        return view('student.forum', compact('posts', 'popularPosts'));
    }
    
    public function show($id)
    {
        $post = ForumPost::with(['user', 'course', 'comments.user'])
                         ->findOrFail($id);
                         
        return view('student.forum_detail', compact('post'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'nullable|exists:courses,id',
            'title' => 'required|string|max:200',
            'content' => 'required|string'
        ]);
        
        $post = ForumPost::create([
            'user_id' => Auth::id(),
            'course_id' => $request->course_id,
            'title' => $request->title,
            'content' => $request->content
        ]);
        
        return redirect()->route('student.forum.show', $post->id)
                         ->with('success', 'Đã đăng bài viết thành công');
    }
    
    public function comment(Request $request, $postId)
    {
        $request->validate([
            'content' => 'required|string'
        ]);
        
        ForumComment::create([
            'post_id' => $postId,
            'user_id' => Auth::id(),
            'content' => $request->content
        ]);
        
        return redirect()->back()->with('success', 'Đã thêm bình luận');
    }
}