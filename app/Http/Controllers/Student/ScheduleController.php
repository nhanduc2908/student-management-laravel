<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Exam;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ScheduleController extends Controller
{
    public function index()
    {
        $studentId = Auth::id();
        
        // Lấy lịch học
        $studySchedule = Registration::where('student_id', $studentId)
                                     ->where('status', 'registered')
                                     ->with('course')
                                     ->get()
                                     ->map(function($reg) {
                                         return [
                                             'course_name' => $reg->course->course_name,
                                             'day' => $reg->course->schedule_day,
                                             'time_start' => $reg->course->time_start,
                                             'time_end' => $reg->course->time_end,
                                             'room' => $reg->course->room,
                                             'teacher' => $reg->course->teacher_name
                                         ];
                                     });
        
        // Lấy lịch thi
        $examSchedule = $this->getExamSchedule($studentId);
        
        // Nhóm lịch theo ngày
        $scheduleByDay = $this->groupScheduleByDay($studySchedule);
        
        // Tuần hiện tại
        $currentWeek = Carbon::now()->weekOfYear;
        
        return view('student.schedule', compact('scheduleByDay', 'examSchedule', 'currentWeek'));
    }
    
    private function getExamSchedule($studentId)
    {
        return \DB::table('exams')
            ->join('registrations', 'exams.course_id', '=', 'registrations.course_id')
            ->where('registrations.student_id', $studentId)
            ->where('registrations.status', 'registered')
            ->select('exams.*', 'registrations.course_id')
            ->get();
    }
    
    private function groupScheduleByDay($schedule)
    {
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $grouped = [];
        
        foreach ($days as $day) {
            $grouped[$day] = $schedule->where('day', $day)->values();
        }
        
        return $grouped;
    }
}