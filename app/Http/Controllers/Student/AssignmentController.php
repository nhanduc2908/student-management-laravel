<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller
{
    public function index()
    {
        $studentId = Auth::id();
        
        // Lấy danh sách bài tập của các môn đã đăng ký
        $assignments = Assignment::whereHas('course.registrations', function($query) use ($studentId) {
                                $query->where('student_id', $studentId)
                                      ->where('status', 'registered');
                            })
                            ->with('course')
                            ->orderBy('due_date', 'asc')
                            ->get();
                            
        // Kiểm tra trạng thái nộp bài
        foreach ($assignments as $assignment) {
            $submission = Submission::where('assignment_id', $assignment->id)
                                    ->where('student_id', $studentId)
                                    ->first();
                                    
            $assignment->submitted = !is_null($submission);
            $assignment->submission = $submission;
            $assignment->is_late = $submission && $submission->created_at > $assignment->due_date;
        }
        
        // Thống kê
        $stats = [
            'total' => $assignments->count(),
            'submitted' => $assignments->where('submitted', true)->count(),
            'pending' => $assignments->where('submitted', false)->count(),
            'late' => $assignments->where('is_late', true)->count()
        ];
        
        return view('student.assignments', compact('assignments', 'stats'));
    }
    
    public function show($id)
    {
        $assignment = Assignment::with('course')->findOrFail($id);
        
        // Kiểm tra quyền truy cập
        $isRegistered = $assignment->course->registrations()
                                    ->where('student_id', Auth::id())
                                    ->exists();
                                    
        if (!$isRegistered) {
            abort(403);
        }
        
        $submission = Submission::where('assignment_id', $id)
                                ->where('student_id', Auth::id())
                                ->first();
                                
        return view('student.assignment_detail', compact('assignment', 'submission'));
    }
    
    public function upload(Request $request, $id)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,doc,docx,zip,rar|max:10240',
            'comment' => 'nullable|string|max:500'
        ]);
        
        $assignment = Assignment::findOrFail($id);
        
        // Kiểm tra hạn nộp
        if (now() > $assignment->due_date) {
            return back()->with('warning', 'Đã quá hạn nộp bài! Bạn vẫn có thể nộp nhưng sẽ bị trừ điểm.');
        }
        
        // Upload file
        $file = $request->file('file');
        $fileName = time() . '_' . Auth::id() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('submissions/' . $assignment->course_id, $fileName, 'public');
        
        // Tạo hoặc cập nhật submission
        $submission = Submission::updateOrCreate(
            [
                'assignment_id' => $id,
                'student_id' => Auth::id()
            ],
            [
                'file_url' => $filePath,
                'comment' => $request->comment,
                'submitted_at' => now()
            ]
        );
        
        return redirect()->route('student.assignments.show', $id)
                         ->with('success', 'Nộp bài thành công!');
    }
    
    public function download($id)
    {
        $submission = Submission::findOrFail($id);
        
        if ($submission->student_id != Auth::id()) {
            abort(403);
        }
        
        return Storage::disk('public')->download($submission->file_url);
    }
}