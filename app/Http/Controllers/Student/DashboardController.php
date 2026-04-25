<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Submission;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $studentId = Auth::id();
        
        // Thống kê số liệu
        $stats = [
            'totalCourses' => Registration::where('student_id', $studentId)
                                          ->where('status', 'registered')
                                          ->count(),
            'pendingAssignments' => Submission::where('student_id', $studentId)
                                              ->whereNull('grade')
                                              ->count(),
            'unreadNotifications' => Notification::where('user_id', $studentId)
                                                 ->where('is_read', false)
                                                 ->count(),
            'averageGrade' => $this->calculateAverageGrade($studentId),
            'unpaidFees' => $this->getUnpaidFees($studentId)
        ];
        
        // Hoạt động gần đây
        $recentActivities = $this->getRecentActivities($studentId);
        
        // Thông báo mới nhất
        $recentNotifications = Notification::where('user_id', $studentId)
                                           ->orderBy('created_at', 'desc')
                                           ->limit(5)
                                           ->get();
        
        return view('student.dashboard', compact('stats', 'recentActivities', 'recentNotifications'));
    }
    
    private function calculateAverageGrade($studentId)
    {
        $grades = \DB::table('grades')
            ->join('registrations', 'grades.registration_id', '=', 'registrations.id')
            ->where('registrations.student_id', $studentId)
            ->avg('total_grade');
            
        return round($grades, 2) ?? 0;
    }
    
    private function getUnpaidFees($studentId)
    {
        // Giả sử có bảng payments
        return \DB::table('payments')
            ->where('student_id', $studentId)
            ->where('status', 'unpaid')
            ->sum('amount');
    }
    
    private function getRecentActivities($studentId)
    {
        $activities = [];
        
        // Bài tập vừa nộp
        $recentSubmissions = Submission::where('student_id', $studentId)
                                       ->with('assignment')
                                       ->orderBy('created_at', 'desc')
                                       ->limit(3)
                                       ->get();
                                       
        foreach ($recentSubmissions as $sub) {
            $activities[] = [
                'icon' => '📎',
                'message' => 'Đã nộp bài tập "' . $sub->assignment->title . '" - ' . $sub->created_at->format('d/m/Y'),
                'time' => $sub->created_at->diffForHumans()
            ];
        }
        
        // Đăng ký môn mới
        $recentRegistrations = Registration::where('student_id', $studentId)
                                            ->with('course')
                                            ->orderBy('created_at', 'desc')
                                            ->limit(3)
                                            ->get();
                                            
        foreach ($recentRegistrations as $reg) {
            $activities[] = [
                'icon' => '📝',
                'message' => 'Đã đăng ký môn "' . $reg->course->course_name . '" - ' . $reg->created_at->format('d/m/Y'),
                'time' => $reg->created_at->diffForHumans()
            ];
        }
        
        return collect($activities)->sortByDesc('time')->take(5);
    }
}